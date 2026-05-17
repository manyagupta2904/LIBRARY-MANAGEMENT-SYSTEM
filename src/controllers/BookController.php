<?php
/**
 * BookController
 * CRUD for book catalog. (FR-07 to FR-12, FR-23 to FR-25)
 * Library Management System - BCS-651
 */

class BookController {
    private Book $bookModel;
    private User $userModel;

    public function __construct() {
        $this->bookModel = new Book();
        $this->userModel = new User();
    }

    /** GET /books — catalog list (all roles) */
    public function index(?int $id = null): void {
        Auth::requireLogin();
        $search  = trim($_GET['q'] ?? '');
        $filters = [
            'category'       => $_GET['category'] ?? '',
            'year'           => $_GET['year']      ?? '',
            'available_only' => !empty($_GET['available_only']),
        ];
        $books      = $search || array_filter($filters)
                    ? $this->bookModel->search($search, $filters)
                    : $this->bookModel->getAll();
        $categories = $this->bookModel->getCategories();
        require VIEWS_PATH . '/shared/books_list.php';
    }

    /** GET /books/view/ID */
    public function view(?int $id): void {
        Auth::requireLogin();
        if (!$id || !($book = $this->bookModel->getById($id))) {
            $this->notFound();
        }
        require VIEWS_PATH . '/shared/book_detail.php';
    }

    /** GET /books/add | POST /books/add */
    public function add(?int $id = null): void {
        Auth::requireRole(ROLE_ADMIN, ROLE_LIBRARIAN);
        $error   = null;
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->sanitizeBookInput($_POST);
            $data['cover_image'] = $this->handleCoverUpload();

            // Validate required fields
            $validation = $this->validateBook($data);
            if ($validation !== true) {
                $error = $validation;
            } elseif ($this->bookModel->getByIsbn($data['isbn'])) {
                $error = 'A book with this ISBN already exists.';
            } else {
                $newId = $this->bookModel->create($data);
                $this->userModel->auditLog(
                    Auth::currentUserId(), 'BOOK_ADD', 'book', $newId,
                    "Added book '{$data['title']}' (ISBN: {$data['isbn']})"
                );
                Auth::redirect('/books/view/' . $newId);
            }
        }

        require VIEWS_PATH . '/librarian/book_form.php';
    }

    /** GET /books/edit/ID | POST /books/edit/ID */
    public function edit(?int $id): void {
        Auth::requireRole(ROLE_ADMIN, ROLE_LIBRARIAN);
        if (!$id || !($book = $this->bookModel->getById($id))) {
            $this->notFound();
        }
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->sanitizeBookInput($_POST);
            $data['cover_image'] = $this->handleCoverUpload() ?: null;

            $validation = $this->validateBook($data);
            if ($validation !== true) {
                $error = $validation;
            } else {
                $this->bookModel->update($id, $data);
                $this->userModel->auditLog(
                    Auth::currentUserId(), 'BOOK_EDIT', 'book', $id,
                    "Updated book '{$data['title']}'"
                );
                Auth::redirect('/books/view/' . $id);
            }
        }

        require VIEWS_PATH . '/librarian/book_form.php';
    }

    /** POST /books/delete/ID */
    public function delete(?int $id): void {
        Auth::requireRole(ROLE_ADMIN, ROLE_LIBRARIAN);
        if (!$id) { $this->notFound(); }

        $result = $this->bookModel->delete($id);
        if ($result === true) {
            $this->userModel->auditLog(
                Auth::currentUserId(), 'BOOK_DELETE', 'book', $id, "Deleted book ID $id"
            );
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Book deleted successfully.'];
        } else {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => $result];
        }
        Auth::redirect('/books');
    }

    // ── Helpers ───────────────────────────────────────────────

    private function sanitizeBookInput(array $post): array {
        return [
            'isbn'             => trim($post['isbn'] ?? ''),
            'title'            => trim($post['title'] ?? ''),
            'author'           => trim($post['author'] ?? ''),
            'publisher'        => trim($post['publisher'] ?? ''),
            'publication_year' => !empty($post['publication_year']) ? (int)$post['publication_year'] : null,
            'category'         => trim($post['category'] ?? ''),
            'subject'          => trim($post['subject'] ?? ''),
            'edition'          => trim($post['edition'] ?? ''),
            'total_copies'     => max(1, (int)($post['total_copies'] ?? 1)),
            'location'         => trim($post['location'] ?? ''),
            'description'      => trim($post['description'] ?? ''),
        ];
    }

    private function validateBook(array $data): bool|string {
        if (empty($data['isbn']))   return 'ISBN is required.';
        if (empty($data['title']))  return 'Title is required.';
        if (empty($data['author'])) return 'Author is required.';
        return true;
    }

    private function handleCoverUpload(): ?string {
        if (empty($_FILES['cover_image']['name'])) return null;
        $file    = $_FILES['cover_image'];
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($file['type'], $allowed)) return null;
        if ($file['size'] > 2 * 1024 * 1024) return null; // 2 MB max
        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('cover_', true) . '.' . $ext;
        $dest     = UPLOADS_PATH . '/covers/' . $filename;
        move_uploaded_file($file['tmp_name'], $dest);
        return 'uploads/covers/' . $filename;
    }

    private function notFound(): never {
        http_response_code(404);
        require VIEWS_PATH . '/shared/404.php';
        exit;
    }
}
