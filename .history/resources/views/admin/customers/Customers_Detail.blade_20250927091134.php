@extends('admin.layout.app')

@section('title', 'Customer Detail')

@section('content')
    <div class="container-fluid customer-detail-page">

        {{-- Breadcrumb + Actions --}}
        <div class="page-header d-flex flex-wrap gap-2 align-items-center justify-content-between">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('customers.list') }}">Customers</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail</li>
                </ol>
            </nav>

            <div class="d-flex gap-2">
                <a href="{{ route('customers.list') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </a>

                @if($customer->deleted_at)
                    {{-- If soft deleted --}}
                    <form action="{{ route('customers.restore', $customer->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-success btn-sm">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                        </button>
                    </form>
                    <form action="{{ route('customers.forceDelete', $customer->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Delete permanently? This cannot be undone!')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">
                            <i class="bi bi-trash3 me-1"></i> Delete Forever
                        </button>
                    </form>
                @else
                    {{-- Normal actions --}}
                    <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-pencil-square me-1"></i> Edit
                    </a>
                    <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Soft delete this customer?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-trash me-1"></i> Delete
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Title Row --}}
        <div class="form-header mt-3 mb-3">
            <h3 class="h5 mb-0">
                <i class="bi bi-person-circle me-2"></i> Customer Detail
                @if($customer->deleted_at)
                    <span class="badge bg-secondary ms-2 align-middle">Trashed</span>
                @endif
            </h3>
            <span class="text-muted small">Created: {{ $customer->created_at->format('Y-m-d') }}</span>
        </div>

        {{-- Info Card --}}
        <div class="card detail-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Customer Information</span>
                <span class="small text-muted">ID: {{ $customer->id }}</span>
            </div>

            <div class="card-body">
                <div class="row g-4">
                    {{-- Left column --}}
                    <div class="col-md-6">
                        <div class="detail-group">
                            <label>Full Name</label>
                            <p class="detail-value">{{ $customer->full_name }}</p>
                        </div>

                        <div class="detail-group">
                            <label>Status</label>
                            <p class="detail-value">
                                @php
                                    $status = strtolower($customer->status ?? 'inactive');
                                @endphp
                                <span class="status badge-status {{ $status }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </p>
                        </div>

                        <div class="detail-group">
                            <label>Password</label>
                            <p class="detail-value text-muted">************</p>
                        </div>

                        <div class="detail-group">
                            <label>Photo</label>
                            <p class="detail-value">
                                <img src="{{ $customer->photo_url ?? asset('images/default-avatar.png') }}" alt="Photo"
                                    class="customer-photo">
                            </p>
                        </div>
                    </div>

                    {{-- Right column --}}
                    <div class="col-md-6">
                        {{-- Email --}}
                        <div class="detail-group">
                            <label>Email</label>
                            <div class="d-flex align-items-center gap-2">
                                <p class="detail-value flex-grow-1 mb-0" id="emailValue">{{ $customer->email }}</p>
                                <button type="button" class="btn btn-light btn-sm copy-btn" data-copy="#emailValue">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div class="detail-group">
                            <label>Phone</label>
                            <div class="d-flex align-items-center gap-2">
                                <p class="detail-value flex-grow-1 mb-0" id="phoneValue">{{ $customer->phone ?? '-' }}</p>
                                <button type="button" class="btn btn-light btn-sm copy-btn" data-copy="#phoneValue">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                            </div>
                        </div>

                        {{-- Subscription --}}
                        <div class="detail-group">
                            <label>Subscription</label>
                            @php
                                $plan = data_get($customer->meta, 'plan');
                                $expiry = data_get($customer->meta, 'expiry_date');
                                $expiry_fmt = $expiry ? \Carbon\Carbon::parse($expiry)->format('Y-m-d') : null;
                            @endphp
                            <p class="detail-value mb-2">
                                <span class="badge bg-primary-subtle text-primary fw-semibold px-2 py-1">
                                    {{ $plan ?? '—' }}
                                </span>
                                <span class="text-muted ms-2">
                                    Expiry: {{ $expiry_fmt ?? '—' }}
                                </span>
                            </p>
                            @if($expiry && \Carbon\Carbon::parse($expiry)->isPast())
                                <span class="badge bg-danger-subtle text-danger">Expired</span>
                            @elseif($expiry)
                                <span class="badge bg-success-subtle text-success">Active</span>
                            @endif
                        </div>

                        {{-- Notes --}}
                        <div class="detail-group large-note">
                            <label>Notes</label>
                            <div class="detail-notes-box">
                                {{ $customer->notes ?: '—' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Raw Meta Preview --}}
                @if(!empty($customer->meta))
                    <div class="mt-4">
                        <details>
                            <summary class="text-muted small">View raw meta</summary>
                            <pre class="mt-2 small bg-light p-2 rounded border">
                            {{ json_encode($customer->meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}
                                                    </pre>
                        </details>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Page CSS --}}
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

        /* Status pills */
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

        .badge-status.suspended {
            background: #fee2e2;
            color: #991b1b;
        }

        .copy-btn {
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        /* Subtle colors fallback */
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

    {{-- Copy to clipboard --}}
    <script>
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
@endsection