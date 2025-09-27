<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Customer Detail</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f0f2f5;
        }

        .customer-detail-page {
            margin-top: 20px;
        }

        .page-header {
            padding-bottom: 10px;
            border-bottom: 1px solid #e9ecef;
        }

        .form-header h3 {
            font-weight: 600;
            color: #333;
        }

        .detail-card {
            border: 1px solid #e9ecef;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .04);
        }

        .detail-card .card-header {
            background: #fafbfc;
            color: #4a5568;
            font-weight: 600;
            padding: 14px 18px;
            border-bottom: 1px solid #eef1f4;
        }

        .detail-group {
            margin-bottom: 16px;
        }

        .detail-group label {
            font-size: .8rem;
            color: #6b7280;
            margin-bottom: 4px;
            display: block;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .detail-value {
            font-size: 1rem;
            color: #222;
            padding: 8px 0;
            margin: 0;
            border-bottom: 1px solid #eef2f7;
        }

        .detail-notes-box {
            background: #f7f7f7;
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 12px;
            min-height: 110px;
            color: #333;
        }

        .customer-photo {
            width: 96px;
            height: 96px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #eee;
        }

        /* Status pill */
        .badge-status {
            padding: 6px 10px;
            border-radius: 999px;
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .badge-status.active {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-status.inactive {
            background: #e5e7eb;
            color: #374151;
        }

        .copy-btn {
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        /* Fallback subtle colors */
        .bg-primary-subtle {
            background: #e7f1ff;
        }

        .bg-success-subtle {
            background: #e9f7ef;
        }

        .bg-danger-subtle {
            background: #fdecea;
        }

        @media (max-width: 767.98px) {
            .detail-card .card-body {
                padding: 16px;
            }

            .detail-value {
                padding: 10px 0;
            }

            .page-header {
                gap: 8px;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid customer-detail-page">

        <!-- Header -->
        <div class="page-header d-flex flex-wrap gap-2 align-items-center justify-content-between">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">Customers</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail</li>
                </ol>
            </nav>

            <div class="d-flex gap-2">
                <a href="#" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </a>
                <a href="#" class="btn btn-primary btn-sm">
                    <i class="bi bi-pencil-square me-1"></i> Edit
                </a>
                <button class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash me-1"></i> Delete
                </button>
            </div>
        </div>

        <!-- Title -->
        <div class="form-header mt-3 mb-3">
            <h3 class="h5 mb-0"><i class="bi bi-person-circle me-2"></i> Customer Detail</h3>
            <span class="text-muted small">Created: 2024-01-15</span>
        </div>

        <!-- Info Card -->
        <div class="card detail-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Customer Information</span>
                <span class="small text-muted">ID: 1</span>
            </div>

            <div class="card-body">
                <div class="row g-4">
                    <!-- Left -->
                    <div class="col-md-6">
                        <div class="detail-group">
                            <label>Full Name</label>
                            <p class="detail-value">John Doe</p>
                        </div>
                        <div class="detail-group">
                            <label>Status</label>
                            <p class="detail-value"><span class="status badge-status active">Active</span></p>
                        </div>
                        <div class="detail-group">
                            <label>Password</label>
                            <p class="detail-value text-muted">************</p>
                        </div>
                        <div class="detail-group">
                            <label>Photo</label>
                            <p class="detail-value">
                                <img src="https://via.placeholder.com/96" alt="User Photo" class="customer-photo">
                            </p>
                        </div>
                    </div>

                    <!-- Right -->
                    <div class="col-md-6">
                        <div class="detail-group">
                            <label>Email</label>
                            <div class="d-flex align-items-center gap-2">
                                <p class="detail-value flex-grow-1 mb-0" id="emailValue">john@example.com</p>
                                <button type="button" class="btn btn-light btn-sm copy-btn" data-copy="#emailValue">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                            </div>
                        </div>

                        <div class="detail-group">
                            <label>Phone</label>
                            <div class="d-flex align-items-center gap-2">
                                <p class="detail-value flex-grow-1 mb-0" id="phoneValue">+1 (234) 567-890</p>
                                <button type="button" class="btn btn-light btn-sm copy-btn" data-copy="#phoneValue">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                            </div>
                        </div>

                        <div class="detail-group">
                            <label>Subscription</label>
                            <p class="detail-value mb-2">
                                <span class="badge bg-primary-subtle text-primary fw-semibold px-2 py-1">Premium
                                    Plan</span>
                                <span class="text-muted ms-2">Expiry: 2024-12-31</span>
                            </p>
                            <span class="badge bg-success-subtle text-success">Active</span>
                        </div>

                        <div class="detail-group large-note">
                            <label>Notes</label>
                            <div class="detail-notes-box">
                                This customer is part of the Premium Plan since 2024-01-15. No outstanding issues
                                reported.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script>
        // Copy to clipboard
        document.querySelectorAll('.copy-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const sel = btn.getAttribute('data-copy');
                const el = document.querySelector(sel);
                if (!el) return;
                const text = el.textContent.trim();
                navigator.clipboard.writeText(text).then(() => {
                    const prev = btn.innerHTML;
                    btn.innerHTML = '<i class="bi bi-check2"></i>';
                    setTimeout(() => btn.innerHTML = prev, 1000);
                });
            });
        });
    </script>

</body>

</html>