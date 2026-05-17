# Test Cases — Library Management System
**BCS-651 Software Engineering Lab | AKTU**

---

## TC-01: User Login (FR-01, FR-02)
| Field | Detail |
|-------|--------|
| **Objective** | Verify secure login for all user roles |
| **Precondition** | System is running; seed data loaded |
| **Test Steps** | 1. Navigate to `/login` 2. Enter valid credentials 3. Click Sign In |
| **Expected** | Redirected to dashboard with correct role-based menu |
| **Status** | — |

## TC-02: Account Lockout (FR-04)
| Field | Detail |
|-------|--------|
| **Objective** | Verify account locks after 5 failed attempts |
| **Test Steps** | 1. Enter wrong password 5 consecutive times |
| **Expected** | Account locked for 30 minutes; error message shown |
| **Status** | — |

## TC-03: Session Timeout (NFR-07)
| Field | Detail |
|-------|--------|
| **Objective** | Verify session expires after 30 min inactivity |
| **Test Steps** | 1. Log in 2. Wait 30+ minutes 3. Try to navigate |
| **Expected** | Redirected to login with "Session expired" message |
| **Status** | — |

## TC-04: Add Book (FR-07)
| Field | Detail |
|-------|--------|
| **Objective** | Librarian can add a new book |
| **Test Steps** | 1. Login as librarian 2. Go to Books → Add Book 3. Fill all fields 4. Submit |
| **Expected** | Book appears in catalog with correct details |
| **Status** | — |

## TC-05: Duplicate ISBN (FR-07)
| Field | Detail |
|-------|--------|
| **Objective** | System rejects duplicate ISBN |
| **Test Steps** | 1. Add a book 2. Add another book with same ISBN |
| **Expected** | Error: "A book with this ISBN already exists." |
| **Status** | — |

## TC-06: Delete Book with Active Issue (FR-09)
| Field | Detail |
|-------|--------|
| **Objective** | System prevents deleting a book that is currently issued |
| **Test Steps** | 1. Issue book to a member 2. Try to delete that book |
| **Expected** | Error: "Cannot delete: book has active issues." |
| **Status** | — |

## TC-07: Book Search (FR-23, FR-24, FR-25)
| Field | Detail |
|-------|--------|
| **Objective** | Full-text search with filters works correctly |
| **Test Steps** | 1. Search by title 2. Filter by category 3. Filter available only |
| **Expected** | Only matching books returned with availability status |
| **Status** | — |

## TC-08: Issue Book — Valid (FR-17, FR-18)
| Field | Detail |
|-------|--------|
| **Objective** | Librarian can issue an available book to a member |
| **Test Steps** | 1. Login as librarian 2. Go to Issue Book 3. Select member + book 4. Submit |
| **Expected** | Transaction created; due date = today + 14 days; available copies decremented |
| **Status** | — |

## TC-09: Issue Book — Max Limit (FR-19)
| Field | Detail |
|-------|--------|
| **Objective** | Member cannot have more than 3 books issued |
| **Test Steps** | 1. Issue 3 books to member 2. Try to issue a 4th book |
| **Expected** | Error: "Member already has 3 books issued (maximum allowed)." |
| **Status** | — |

## TC-10: Issue Book — Outstanding Fine (FR-20)
| Field | Detail |
|-------|--------|
| **Objective** | Member with unpaid fines cannot borrow books |
| **Test Steps** | 1. Create overdue return → fine generated 2. Try to issue another book |
| **Expected** | Error: "Member has outstanding fines of ₹X. Clear dues before issuing books." |
| **Status** | — |

## TC-11: Return Book — On Time (FR-21)
| Field | Detail |
|-------|--------|
| **Objective** | On-time return marks book available, no fine |
| **Test Steps** | 1. Issue a book 2. Return before due date |
| **Expected** | Transaction marked returned; fine = ₹0; available copies incremented |
| **Status** | — |

## TC-12: Return Book — Overdue Fine (FR-22)
| Field | Detail |
|-------|--------|
| **Objective** | Overdue return auto-calculates fine at ₹1/day |
| **Test Steps** | 1. Issue book with due date in past 2. Process return |
| **Expected** | Fine = overdue_days × 1.00 INR shown and saved |
| **Status** | — |

## TC-13: Role-Based Access Control (FR-03)
| Field | Detail |
|-------|--------|
| **Objective** | Member cannot access librarian/admin pages |
| **Test Steps** | 1. Login as member 2. Navigate to `/members`, `/reports` |
| **Expected** | 403 Forbidden page shown |
| **Status** | — |

## TC-14: XSS Protection (NFR-06)
| Field | Detail |
|-------|--------|
| **Objective** | Script injection in input fields is neutralised |
| **Test Steps** | 1. Add book with title `<script>alert('xss')</script>` 2. View catalog |
| **Expected** | Script rendered as escaped text, not executed |
| **Status** | — |

## TC-15: Report Generation (FR-26, FR-28)
| Field | Detail |
|-------|--------|
| **Objective** | Admin can generate and export daily/monthly reports |
| **Test Steps** | 1. Login as admin 2. Go to Reports 3. Select date range 4. Export PDF |
| **Expected** | Report downloaded in PDF format with correct data |
| **Status** | — |

---

*Prepared as part of BCS-651 Software Engineering Lab — AKTU, Lucknow*
