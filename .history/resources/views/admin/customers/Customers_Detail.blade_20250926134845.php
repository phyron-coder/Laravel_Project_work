@extends('admin.layout.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/customers/detail.css') }}">

    <div class="container-fluid customer-detail-page">
        <div class="form-header">
            <h3><i class="fas fa-user-circle me-2"></i>Customer Detail: John Doe</h3>
            <a href="#" class="btn btn-primary btn-sm">
                <i class="fas fa-edit me-2"></i>Edit Customer
            </a>
        </div>

        <div class="card detail-card">
            <div class="card-header">
                Customer Information
            </div>

            <div class="card-body">
                <div class="row detail-row">
                    <div class="col-md-6">
                        <div class="detail-group">
                            <label>Fullname :</label>
                            <p class="detail-value">John Doe</p>
                        </div>
                        <div class="detail-group">
                            <label>Status :</label>
                            <p class="detail-value"><span class="status active">Active</span></p>
                        </div>
                        <div class="detail-group">
                            <label>Password :</label>
                            <p class="detail-value">************</p>
                        </div>
                        <div class="detail-group">
                            <label>Photo :</label>
                            <p class="detail-value">
                                <img src="/images/user_photo.jpg" alt="User Photo" class="customer-photo">
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-group">
                            <label>Email :</label>
                            <p class="detail-value">john@example.com</p>
                        </div>
                        <div class="detail-group">
                            <label>Phone Number :</label>
                            <p class="detail-value">+1 (234) 567-890</p>
                        </div>
                        <div class="detail-group">
                            <label>Meta :</label>
                            <p class="detail-value">High Priority</p>
                        </div>
                        <div class="detail-group large-note">
                            <label>Notes :</label>
                            <div class="detail-notes-box">
                                This customer is part of the Premium Plan since 2024-01-15. No outstanding issues reported.
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <style>
        .status {
            padding: 4px 10px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            display: inline-block;
        }

        .status.active {
            background-color: #d1fae5;
            color: #065f46;
        }
    </style>
@endsection