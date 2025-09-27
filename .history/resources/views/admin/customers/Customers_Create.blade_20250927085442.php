@extends('admin.layout.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/customers/create.css') }}">
    <style>
        .status-label {
            padding: 4px 8px;
            border-radius: 4px;
            color: #fff;
            font-weight: bold;
            font-size: 0.9rem;
        }


        .blocked {
            background-color: #dc3545;
            /* red */
        }

        .status.active {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status.suspended {
            background-color: #fee2e2;
            color: #991b1b;
        }
    </style>
    <div class="container-fluid">
        <div class="form-header">
            <h3><i class="fas fa-plus-circle me-2"></i>Create Customers</h3>
        </div>


        {{-- message when create successfully --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @elseif (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif


        <div class="card">
            <form id="createProductForm" action="{{ route('customers.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="full_name">Fullname :</label>
                            <input type="text" name="full_name"
                                class="form-control shadow-none @error('full_name') is-invalid @enderror" id="full_name"
                                value="{{ old('full_name') }}" placeholder="Enter fullname">
                            @error('full_name')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="productCode">Email :</label>
                            <div class="input-with-icon">
                                <input type="text" name="email"
                                    class="form-control shadow-none @error('email') is-invalid @enderror" id="productCode"
                                    placeholder="Enter product code" value="{{ old('email') }}">
                                <i class="fas fa-barcode input-icon" title="Scan Barcode"></i>
                                @error('email')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="status">Status :</label>
                            <select name="status" class="form-control shadow-none @error('status') is-invalid @enderror"
                                value="{{ old('status') }}" id="status">
                                <option value="active">Active</option>
                                <option value="suspended">Suspended</option>
                                <option value="blocked">Blocked</option>
                            </select>
                            @error('status')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="telephone">Phone Number :</label>
                            <input type="number" name="phone"
                                class="form-control shadow-none @error('phone') is-invalid @enderror"
                                value="{{ old('phone') }}" id="telephone" placeholder="Enter phone number" step="0.01">
                            @error('phone')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password">Password :</label>
                            <input type="number" name="password"
                                class="form-control @error('password') is-invalid @enderror shadow-none"
                                value="{{ old('password') }}" id="password" placeholder="Enter password">
                            @error('password')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="meta_plan">Plan :</label>
                                <input type="text" name="meta[plan]" id="meta_plan"
                                    class="form-control @error('meta.plan') is-invalid @enderror shadow-none"
                                    placeholder="Enter subscription plan" value="{{ old('meta.plan') }}">
                                @error('meta.plan')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="meta_expiry_date">Expiry Date :</label>
                                <input type="date" name="meta[expiry_date]" id="meta_expiry_date"
                                    class="form-control @error('meta.expiry_date') is-invalid @enderror shadow-none"
                                    value="{{ old('meta.expiry_date') }}">
                                @error('meta.expiry_date')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="notes">Notes :</label>
                                <textarea name="notes" class="form-control shadow-none" id="description" rows="3"
                                    placeholder="Notes..."></textarea>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>រក្សាទុកផលិតផល
                    </button>
            </form>
        </div>
        <div class="customer-table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Notes</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $index => $customer)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $customer->full_name }}</td>
                            <td>{{ $customer->email ?? '-' }}</td>
                            <td>{{ $customer->phone ?? '-' }}</td>
                            <td>
                                @if ($customer->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif ($customer->status === 'suspended')
                                    <span class="badge bg-warning">Suspended</span>
                                @else
                                    <span class="badge bg-danger">Blocked</span>
                                @endif
                            </td>
                            <td>{{ $customer->notes ?? '-' }}</td>
                            <td>{{ $customer->meta['plan'] ?? '-' }}</td>
                            <td>{{ $customer->meta['expiry'] ?? '-' }}</td>
                            <td>{{ $customer->created_at->format('Y-m-d') }}</td>
                            <td class="actions">
                                <i class="fa fa-eye"></i>
                                <i class="fas fa-pen"></i>
                                <i class="fas fa-trash-alt"></i>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


    </div>

@endsection