@extends('admin.layout.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/customers/detail.css') }}">

    <div class="container-fluid w-100 customer-detail-page d-flex">

        {{-- Profile Header --}}
        <div class="profile-header text-center">
            <img src="https://via.placeholder.com/120" alt="Customer Photo" class="profile-photo">
            <h3 class="mt-3 mb-1">John Doe</h3>
            <p class="text-muted mb-0">Premium Plan</p>
            <span class="badge status active mt-2">Active</span>
        </div>

        {{-- Info Card --}}
        <div class="card detail-card mt-4">
            <div class="card-header">
                Customer Information
            </div>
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
    </div>
@endsection