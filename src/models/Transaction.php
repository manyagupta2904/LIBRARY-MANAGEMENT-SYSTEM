<?php
/**
 * Transaction Model
 * Handles book issue and return operations.
 * Library Management System - BCS-651
 */

class Transaction {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // ── ISSUE ─────────────────────────────────────────────────

    /**
     * Issue a book to a member.
     * Validates:
     *   - Book is available (FR-17)
     *   - Member has not exceeded max books (FR-19)
     *   - Member has no outstanding fines (FR-20)
     *
     * Returns the new transaction ID or an error string.
     */
    public function issueBook(int $memberId, int $bookId, int $librarianId): int|string {
        // Check book availability
        $book = $this->db->prepare('SELECT available_copies FROM books WHERE id = ? AND is_active = 1');
        $book->execute([$bookId]);
        $bookData = $book->fetch();

        if (!$bookData || $bookData['available_copies'] < 1) {
            return 'Book is not available for issue.';
        }

        // Check active issues count for member (FR-19)
        $activeCount = $this->db->prepare(
            "SELECT COUNT(*) FROM transactions WHERE member_id = ? AND status IN ('issued','overdue')"
        );
        $activeCount->execute([$memberId]);
        if ((int)$activeCount->fetchColumn() >= MAX_BOOKS_PER_MEMBER) {
            return "Member already has " . MAX_BOOKS_PER_MEMBER . " books issued (maximum allowed).";
        }

        // Check for outstanding unpaid fines (FR-20)
        $fines = $this->db->prepare(
            "SELECT SUM(total_fine - amount_paid) AS due FROM fines
             WHERE member_id = ? AND payment_status IN ('pending','partial')"
        );
        $fines->execute([$memberId]);
        $due = (float)($fines->fetch()['due'] ?? 0);
        if ($due > 0) {
            return "Member has outstanding fines of ₹{$due}. Clear dues before issuing books.";
        }

        // All checks passed — issue in a transaction
        $this->db->beginTransaction();
        try {
            $issueDate = date('Y-m-d');
            $dueDate   = date('Y-m-d', strtotime("+{$_ENV['LOAN_PERIOD_DAYS']} days" ?? '+' . LOAN_PERIOD_DAYS . ' days'));

            $stmt = $this->db->prepare(
                'INSERT INTO transactions (member_id, book_id, issued_by, issue_date, due_date, status)
                 VALUES (?, ?, ?, ?, ?, "issued")'
            );
            $stmt->execute([$memberId, $bookId, $librarianId, $issueDate, $dueDate]);
            $transactionId = (int)$this->db->lastInsertId();

            // Decrement available copies
            $this->db->prepare(
                'UPDATE books SET available_copies = available_copies - 1 WHERE id = ? AND available_copies > 0'
            )->execute([$bookId]);

            $this->db->commit();
            return $transactionId;
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log('Issue book failed: ' . $e->getMessage());
            return 'An error occurred while issuing the book. Please try again.';
        }
    }

    /**
     * Process a book return. (FR-21, FR-22)
     * Returns ['success' => true, 'fine' => float] or ['success' => false, 'error' => string].
     */
    public function returnBook(int $transactionId, int $librarianId): array {
        $stmt = $this->db->prepare(
            "SELECT t.*, b.id AS book_id FROM transactions t
             JOIN books b ON t.book_id = b.id
             WHERE t.id = ? AND t.status IN ('issued','overdue')"
        );
        $stmt->execute([$transactionId]);
        $transaction = $stmt->fetch();

        if (!$transaction) {
            return ['success' => false, 'error' => 'Transaction not found or already returned.'];
        }

        $today       = new DateTime();
        $dueDate     = new DateTime($transaction['due_date']);
        $overdueDays = max(0, (int)$today->diff($dueDate)->days * ($today > $dueDate ? 1 : -1));
        $fine        = round($overdueDays * FINE_PER_DAY, 2);

        $this->db->beginTransaction();
        try {
            // Update transaction
            $this->db->prepare(
                'UPDATE transactions SET status = "returned", return_date = CURDATE(), returned_to = ? WHERE id = ?'
            )->execute([$librarianId, $transactionId]);

            // Restore book availability
            $this->db->prepare(
                'UPDATE books SET available_copies = LEAST(available_copies + 1, total_copies) WHERE id = ?'
            )->execute([$transaction['book_id']]);

            // Create fine record if overdue
            if ($fine > 0) {
                $this->db->prepare(
                    'INSERT INTO fines (transaction_id, member_id, overdue_days, fine_per_day, total_fine)
                     VALUES (?, ?, ?, ?, ?)'
                )->execute([$transactionId, $transaction['member_id'], $overdueDays, FINE_PER_DAY, $fine]);
            }

            $this->db->commit();
            return ['success' => true, 'fine' => $fine, 'overdue_days' => $overdueDays];
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log('Return book failed: ' . $e->getMessage());
            return ['success' => false, 'error' => 'Return processing failed. Please try again.'];
        }
    }

    // ── READ ──────────────────────────────────────────────────

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare(
            'SELECT t.*, b.title, b.isbn, m.full_name AS member_name, m.membership_id
             FROM transactions t
             JOIN books b ON t.book_id = b.id
             JOIN members m ON t.member_id = m.id
             WHERE t.id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /** Get all active issues (for librarian view). */
    public function getActiveIssues(): array {
        return $this->db->query(
            "SELECT t.*, b.title, b.isbn, m.full_name, m.membership_id,
                    DATEDIFF(CURDATE(), t.due_date) AS days_overdue
             FROM transactions t
             JOIN books b  ON t.book_id   = b.id
             JOIN members m ON t.member_id = m.id
             WHERE t.status IN ('issued','overdue')
             ORDER BY t.due_date ASC"
        )->fetchAll();
    }

    /** Get a member's borrowing history. (FR-16) */
    public function getMemberHistory(int $memberId): array {
        $stmt = $this->db->prepare(
            'SELECT t.*, b.title, b.isbn, b.author
             FROM transactions t
             JOIN books b ON t.book_id = b.id
             WHERE t.member_id = ?
             ORDER BY t.issue_date DESC'
        );
        $stmt->execute([$memberId]);
        return $stmt->fetchAll();
    }

    /** Mark overdue transactions (cron-callable). */
    public function markOverdue(): int {
        $stmt = $this->db->prepare(
            "UPDATE transactions SET status = 'overdue'
             WHERE status = 'issued' AND due_date < CURDATE()"
        );
        $stmt->execute();
        return $stmt->rowCount();
    }
}
