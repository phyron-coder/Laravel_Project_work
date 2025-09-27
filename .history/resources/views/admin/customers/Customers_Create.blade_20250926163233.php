@extends('admin.layout.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/customers/create.css') }}">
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
                            <select class="form-control shadow-none @error('status') is-invalid @enderror"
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
                                class="form-control shadow-none @error('telephone') is-invalid @enderror"
                                value="{{ old('phone') }}" id="telephone" placeholder="Enter phone number" step="0.01">
                            @error('telephone')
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
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="Meta">Gender :</label>
                            <input type="text" name="meta[gender]"
                                class="form-control @error('meta') is-invalid @enderror shadow-none"
                                value="{{ old('meta.gender') }}" id="meta" placeholder="Enter gender">
                            @error('meta')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="meta">Age :</label>
                            <input type="text" name="meta[age]"
                                class="form-control @error('meta') is-invalid @enderror shadow-none" id="meta"
                                placeholder="Enter age" value="{{ old('meta.age') }}">
                        </div>
                        @error('meta')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="description">Notes :</label>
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
                        <th>Subscription</th>
                        <th>Expiry</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>John Doe</td>
                        <td>john@example.com</td>
                        <td>+1234567890</td>
                        <td><span class="status active">active</span></td>
                        <td>Premium Plan</td>
                        <td>2024-12-31</td>
                        <td>2024-01-15</td>
                        <td class="actions">
                            <i class="fa fa-eye"></i>
                            <i class="fas fa-pen"></i>
                            <i class="fas fa-trash-alt"></i>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Jane Smith</td>
                        <td>jane@example.com</td>
                        <td>+1234567891</td>
                        <td><span class="status suspended">suspended</span></td>
                        <td>Basic Plan</td>
                        <td>2024-11-30</td>
                        <td>2024-02-20</td>
                        <td class="actions">
                            <i class="fas fa-eye"></i>
                            <i class="fas fa-pen"></i>
                            <i class="fas fa-trash-alt"></i>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Bob Johnson</td>
                        <td>bob@example.com</td>
                        <td>+1234567892</td>
                        <td><span class="status active">active</span></td>
                        <td>Pro Plan</td>
                        <td>2025-01-15</td>
                        <td>2024-03-10</td>
                        <td class="actions">
                            <i class="fas fa-eye"></i>
                            <i class="fas fa-pen"></i>
                            <i class="fas fa-trash-alt"></i>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>


    </div>

@endsection