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
                        /* margin-left: 20px; */
                    }

                    .filter-date input {
                        padding: 10px 15px 10px 40px;
                        border: 1px solid #ccc;
                        border-radius: 8px;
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
                {{-- <tbody>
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
                            <a href="{{ route('customers.showDetail') }}"><i class="fa fa-eye"></i></a>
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
                </tbody> --}}
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>ឈ្មោះអតិថិជន</th>
                            <th>អ៊ីមែល</th>
                            <th>ទូរស័ព្ទ</th>
                            <th>ស្ថានភាព</th>
                            <th>គម្រោង/ផែនការ</th>
                            <th>ផុតកំណត់</th>
                            <th>បង្កើតនៅ</th>
                            <th>សកម្មភាព</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customers as $customer)
                            <tr>
                                {{-- លេខរៀងតាមទំព័រ --}}
                                <td>{{ $customers->firstItem() + $loop->index }}</td>

                                <td>{{ $customer->name }}</td>
                                <td>{{ $customer->email }}</td>
                                <td>{{ $customer->phone }}</td>

                                <td>
                                    @if ($customer->status === 'active')
                                        <span class="badge bg-success">សកម្ម</span>
                                    @else
                                        <span class="badge bg-secondary">អសកម្ម</span>
                                    @endif
                                </td>

                                <td>{{ $customer->plan ?? '—' }}</td>

                                {{-- ប្រសិនបើ expiry_date ជា Carbon instance --}}
                                <td>{{ optional($customer->expiry_date)->format('Y-m-d') ?? '—' }}</td>
                                <td>{{ $customer->created_at->format('Y-m-d') }}</td>

                                <td class="actions">
                                    <a href="{{ route('customers.showDetail', $customer->id) }}" class="text-info me-2"
                                        title="មើលព័ត៌មាន">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="{{ route('customers.edit', $customer->id) }}" class="text-warning me-2"
                                        title="កែប្រែ">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form action="{{ route('customers.destroy', $customer->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link text-danger p-0" title="លុប"
                                            onclick="return confirm('តើអ្នកបញ្ជាក់ថាចង់លុបអតិថិជននេះមែនទេ?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">មិនមានទិន្នន័យទេ</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- គ្រាន់តែបង្ហាញ pagination links (រក្សា query string ប្រសិនបើមាន) --}}
                <div class="d-flex justify-content-end">
                    {{ $customers->withQueryString()->onEachSide(1)->links() }}
                </div>


            </table>
        </div>
    </div>
@endsection