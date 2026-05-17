<?php
/**
 * TransactionController
 * Book issue and return management. (FR-17 to FR-22)
 * Library Management System - BCS-651
 */

class TransactionController {
    private Transaction $txModel;
    private User        $userModel;

    public function __construct() {
        $this->txModel   = new Transaction();
        $this->userModel = new User();
    }

    /** GET /issues — active issues list */
    public function index(?int $id = null): void {
        Auth::requireRole(ROLE_ADMIN, ROLE_LIBRARIAN);
        $issues = $this->txModel->getActiveIssues();
        // Also flag overdue rows
        $this->txModel->markOverdue();
        require VIEWS_PATH . '/librarian/issues_list.php';
    }

    /** GET /issues/add | POST /issues/add — issue a book */
    public function add(?int $id = null): void {
        Auth::requireRole(ROLE_ADMIN, ROLE_LIBRARIAN);
        $error   = null;
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $memberId = (int)($_POST['member_id'] ?? 0);
            $bookId   = (int)($_POST['book_id']   ?? 0);

            if (!$memberId || !$bookId) {
                $error = 'Please select both a member and a book.';
            } else {
                $result = $this->txModel->issueBook($memberId, $bookId, Auth::currentUserId());

                if (is_int($result)) {
                    $this->userModel->auditLog(
                        Auth::currentUserId(), 'BOOK_ISSUED', 'transaction', $result,
                        "Book ID $bookId issued to member ID $memberId"
                    );
                    $success = "Book issued successfully. Transaction ID: $result. Due date: "
                             . date('d M Y', strtotime('+' . LOAN_PERIOD_DAYS . ' days'));
                } else {
                    $error = $result;
                }
            }
        }

        require VIEWS_PATH . '/librarian/issue_book.php';
    }

    /** GET /issues/view/ID */
    public function view(?int $id): void {
        Auth::requireRole(ROLE_ADMIN, ROLE_LIBRARIAN);
        if (!$id || !($transaction = $this->txModel->getById($id))) {
            http_response_code(404);
            require VIEWS_PATH . '/shared/404.php';
            return;
        }
        require VIEWS_PATH . '/librarian/transaction_detail.php';
    }

    /** GET /returns | POST /returns — process a return */
    public function processReturn(?int $id = null): void {
        Auth::requireRole(ROLE_ADMIN, ROLE_LIBRARIAN);
        $error   = null;
        $result  = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $transactionId = (int)($_POST['transaction_id'] ?? 0);
            if (!$transactionId) {
                $error = 'Please enter a valid Transaction ID.';
            } else {
                $result = $this->txModel->returnBook($transactionId, Auth::currentUserId());
                if ($result['success']) {
                    $this->userModel->auditLog(
                        Auth::currentUserId(), 'BOOK_RETURNED', 'transaction', $transactionId,
                        "Transaction $transactionId returned. Fine: ₹{$result['fine']}"
                    );
                } else {
                    $error = $result['error'];
                    $result = null;
                }
            }
        }

        require VIEWS_PATH . '/librarian/return_book.php';
    }

    /** GET /issues/member/ID — member's history (member self-view) */
    public function memberHistory(?int $id): void {
        Auth::requireLogin();
        // Members can only see their own history
        if (Auth::currentRole() === ROLE_MEMBER) {
            $db     = Database::getInstance();
            $stmt   = $db->prepare('SELECT id FROM members WHERE user_id = ?');
            $stmt->execute([Auth::currentUserId()]);
            $member = $stmt->fetch();
            $id     = $member ? (int)$member['id'] : 0;
        } else {
            Auth::requireRole(ROLE_ADMIN, ROLE_LIBRARIAN);
        }

        $history = $this->txModel->getMemberHistory($id);
        require VIEWS_PATH . '/member/borrowing_history.php';
    }
}
