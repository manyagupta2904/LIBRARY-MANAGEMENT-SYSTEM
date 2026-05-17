<?php
/**
 * Book Model
 * Handles all book-related database operations.
 * Library Management System - BCS-651
 */

class Book {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // ── READ ──────────────────────────────────────────────────

    /** Get all active books with optional pagination. */
    public function getAll(int $limit = 50, int $offset = 0): array {
        $stmt = $this->db->prepare(
            'SELECT * FROM books WHERE is_active = 1
             ORDER BY title ASC LIMIT :limit OFFSET :offset'
        );
        $stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Get a single book by ID. */
    public function getById(int $id): array|false {
        $stmt = $this->db->prepare('SELECT * FROM books WHERE id = ? AND is_active = 1');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /** Get a book by ISBN. */
    public function getByIsbn(string $isbn): array|false {
        $stmt = $this->db->prepare('SELECT * FROM books WHERE isbn = ? AND is_active = 1');
        $stmt->execute([$isbn]);
        return $stmt->fetch();
    }

    /**
     * Full-text search by title, author, or ISBN. (FR-23)
     * Falls back to LIKE search if FULLTEXT fails.
     */
    public function search(string $query, array $filters = []): array {
        $params = [];
        $where  = ['is_active = 1'];

        // Full-text search on title, author, isbn
        if (!empty($query)) {
            $where[] = '(MATCH(title, author, isbn) AGAINST(:query IN BOOLEAN MODE)
                         OR title LIKE :like OR author LIKE :like2 OR isbn LIKE :like3)';
            $params[':query'] = $query . '*';
            $params[':like']  = "%$query%";
            $params[':like2'] = "%$query%";
            $params[':like3'] = "%$query%";
        }

        // Advanced filters (FR-25)
        if (!empty($filters['category'])) {
            $where[] = 'category = :category';
            $params[':category'] = $filters['category'];
        }
        if (!empty($filters['year'])) {
            $where[] = 'publication_year = :year';
            $params[':year'] = $filters['year'];
        }
        if (!empty($filters['available_only'])) {
            $where[] = 'available_copies > 0';
        }

        $sql  = 'SELECT * FROM books WHERE ' . implode(' AND ', $where) . ' ORDER BY title ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Get books by category. */
    public function getByCategory(string $category): array {
        $stmt = $this->db->prepare(
            'SELECT * FROM books WHERE category = ? AND is_active = 1 ORDER BY title'
        );
        $stmt->execute([$category]);
        return $stmt->fetchAll();
    }

    /** Count total books in catalog. */
    public function count(): int {
        return (int)$this->db->query('SELECT COUNT(*) FROM books WHERE is_active = 1')->fetchColumn();
    }

    /** Get distinct categories for filter dropdowns. */
    public function getCategories(): array {
        return $this->db->query(
            'SELECT DISTINCT category FROM books WHERE category IS NOT NULL AND is_active = 1 ORDER BY category'
        )->fetchAll(PDO::FETCH_COLUMN);
    }

    // ── CREATE / UPDATE / DELETE ──────────────────────────────

    /** Add a new book to the catalog. (FR-07) */
    public function create(array $data): int {
        $stmt = $this->db->prepare(
            'INSERT INTO books
             (isbn, title, author, publisher, publication_year, category, subject,
              edition, total_copies, available_copies, location, cover_image, description, added_by)
             VALUES
             (:isbn, :title, :author, :publisher, :publication_year, :category, :subject,
              :edition, :total_copies, :available_copies, :location, :cover_image, :description, :added_by)'
        );
        $stmt->execute([
            ':isbn'             => $data['isbn'],
            ':title'            => $data['title'],
            ':author'           => $data['author'],
            ':publisher'        => $data['publisher'] ?? null,
            ':publication_year' => $data['publication_year'] ?? null,
            ':category'         => $data['category'] ?? null,
            ':subject'          => $data['subject'] ?? null,
            ':edition'          => $data['edition'] ?? null,
            ':total_copies'     => (int)($data['total_copies'] ?? 1),
            ':available_copies' => (int)($data['total_copies'] ?? 1),
            ':location'         => $data['location'] ?? null,
            ':cover_image'      => $data['cover_image'] ?? null,
            ':description'      => $data['description'] ?? null,
            ':added_by'         => Auth::currentUserId(),
        ]);
        return (int)$this->db->lastInsertId();
    }

    /** Update book information. (FR-08) */
    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare(
            'UPDATE books SET
             isbn = :isbn, title = :title, author = :author,
             publisher = :publisher, publication_year = :publication_year,
             category = :category, subject = :subject, edition = :edition,
             total_copies = :total_copies, location = :location,
             cover_image = COALESCE(:cover_image, cover_image),
             description = :description
             WHERE id = :id AND is_active = 1'
        );
        return $stmt->execute([
            ':isbn'             => $data['isbn'],
            ':title'            => $data['title'],
            ':author'           => $data['author'],
            ':publisher'        => $data['publisher'] ?? null,
            ':publication_year' => $data['publication_year'] ?? null,
            ':category'         => $data['category'] ?? null,
            ':subject'          => $data['subject'] ?? null,
            ':edition'          => $data['edition'] ?? null,
            ':total_copies'     => (int)$data['total_copies'],
            ':location'         => $data['location'] ?? null,
            ':cover_image'      => $data['cover_image'] ?? null,
            ':description'      => $data['description'] ?? null,
            ':id'               => $id,
        ]);
    }

    /** Soft-delete a book (only if no active issues). (FR-09) */
    public function delete(int $id): bool|string {
        // Check for active issues
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM transactions WHERE book_id = ? AND status IN ('issued','overdue')"
        );
        $stmt->execute([$id]);
        if ((int)$stmt->fetchColumn() > 0) {
            return 'Cannot delete: book has active issues.';
        }
        $stmt = $this->db->prepare('UPDATE books SET is_active = 0 WHERE id = ?');
        $stmt->execute([$id]);
        return true;
    }

    /** Decrement available copies when a book is issued. */
    public function decrementAvailable(int $id): void {
        $this->db->prepare(
            'UPDATE books SET available_copies = available_copies - 1 WHERE id = ? AND available_copies > 0'
        )->execute([$id]);
    }

    /** Increment available copies when a book is returned. */
    public function incrementAvailable(int $id): void {
        $this->db->prepare(
            'UPDATE books SET available_copies = LEAST(available_copies + 1, total_copies) WHERE id = ?'
        )->execute([$id]);
    }
}
