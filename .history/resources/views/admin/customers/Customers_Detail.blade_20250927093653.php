@extends('admin.layout.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/customers/detail.css') }}">

    <div class="container-fluid w-100 customer-detail-page d-flex">

        <!-- Left: Profile -->
        <aside class="profile-sidebar">
            <div class="profile-header text-center">
                <img src="{{ asset('defualtImage/logo.png') }}" alt="Customer Photo" class="profile-photo mb-3">
                <h4 class="mb-1">John Doe</h4>
                <p class="text-muted mb-2">Premium Plan</p>
                <span class="badge status active">Active</span>

                <div class="mt-4 d-flex justify-content-center gap-2">
                    <a href="#" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square me-1"></i>Edit</a>
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Delete</button>
                </div>
            </div>
        </aside>

        <!-- Right: Details -->
        <main class="profile-content">
            <div class="card detail-card">
                <div class="card-header">Customer Information</div>
                <div class="card-body">
                    <div class="detail-group">
                        <label>Email</label>
                        <p class="detail-value">john@example.com</p>
                    </div>
                    <div class="detail-group">
                        <label>Phone</label>
                        <p class="detail-value">+1 (234) 567-890</p>
                    </div>
                    <div class="detail-group">
                        <label>Subscription Expiry</label>
                        <p class="detail-value">2024-12-31</p>
                    </div>
                    <div class="detail-group">
                        <label>Password</label>
                        <p class="detail-value text-muted">************</p>
                    </div>
                    <div class="detail-group large-note">
                        <label>Notes</label>
                        <div class="detail-notes-box">
                            This customer is part of the Premium Plan since 2024-01-15.
                            No outstanding issues reported.
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection