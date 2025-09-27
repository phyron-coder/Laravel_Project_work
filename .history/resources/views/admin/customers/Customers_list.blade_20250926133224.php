@extends('admin.layout.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/customers/list.css') }}">
    <div class="main-content">
        <div class="customer-list-header">
            <h1>Customer List</h1>
            <div class="header-actions">
                <div class="search-box">
                    <input type="text" placeholder="Search customers...">
                    <i class="fas fa-search"></i>
                </div>

                <div class="filter-dropdown">
                    <select>
                        <option>Filter by status</option>
                        <option>Active</option>
                        <option>Suspended</option>
                    </select>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <style>
                    .filter-date {
                        margin-left: 20px;
                    }

                    .filter-date input {
                        padding: 10px 15px 10px 40px;
                        /* Space for the icon */
                        border: 1px solid #ccc;
                        border-radius: 8px;
                        width: 300px;
                        font-size: 14px;
                        background-color: white;
                    }
                </style>
                <div class="filter-date">
                    <label for="startDate">Created Date:</label>
                    <input type="date" id="startDate" placeholder="ជ្រើសរើសកាលបរិច្ឆេទចាប់ផ្តើម">
                </div>
            </div>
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