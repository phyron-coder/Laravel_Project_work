@extends('admin.layout.app')

@section('title', 'Design Templates - Laravel Admin')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/templates/list.css') }}">">
    <div class="space-y-6">
        Header
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-white">Design Templates</h2>
                <p class="text-gray-400 mt-1">Manage your design templates</p>
            </div>
            <a href="{{ route('admin.templates.create') }}" class="btn btn-primary">
                <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
                Add Template
            </a>
        </div>

        Statistics Cards
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-400">Total Templates</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($totalTemplates) }}</p>
                        <p class="text-xs text-green-400 mt-1">+5.2% from last month</p>
                    </div>
                    <div class="p-3 bg-blue-600 rounded-lg">
                        <i data-lucide="image" class="w-6 h-6 text-white"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-400">Active</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($activeTemplates) }}</p>
                        <p class="text-xs text-green-400 mt-1">+3.1% from last month</p>
                    </div>
                    <div class="p-3 bg-green-600 rounded-lg">
                        <i data-lucide="check-circle" class="w-6 h-6 text-white"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-400">Draft</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($draftTemplates) }}</p>
                        <p class="text-xs text-orange-400 mt-1">+2.1% from last month</p>
                    </div>
                    <div class="p-3 bg-orange-600 rounded-lg">
                        <i data-lucide="edit" class="w-6 h-6 text-white"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-400">Categories</p>
                        <p class="text-2xl font-bold text-white">{{ number_format($totalCategories) }}</p>
                        <p class="text-xs text-green-400 mt-1">+1 new category</p>
                    </div>
                    <div class="p-3 bg-purple-600 rounded-lg">
                        <i data-lucide="folder" class="w-6 h-6 text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        Filters
        <div class="filter-bar">
            <form method="GET" action="{{ route('admin.templates.index') }}" class="flex flex-wrap gap-4 w-full">
                <div class="flex-1 min-w-64">
                    <div class="relative">
                        <i data-lucide="search"
                            class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search templates..."
                            class="form-input pl-10">
                    </div>
                </div>

                <div class="min-w-48">
                    <select name="status" class="form-select">
                        <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>All Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>

                <div class="min-w-48">
                    <select name="category" class="form-select">
                        <option value="all" {{ request('category') === 'all' ? 'selected' : '' }}>All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('-', ' ', $category)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="filter" class="w-4 h-4 mr-2"></i>
                        Filter
                    </button>
                    <a href="{{ route('admin.templates.index') }}" class="btn btn-secondary">
                        <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                        Clear
                    </a>
                </div>
            </form>
        </div>

        Templates Grid
        <div class="bg-gray-800 rounded-lg border border-gray-700">
            <div class="p-6 border-b border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-white">Template Library</h3>
                    <div class="flex items-center space-x-2">
                        <button class="btn btn-sm btn-secondary" id="grid-view" onclick="toggleView('grid')">
                            <i data-lucide="grid-3x3" class="w-4 h-4"></i>
                        </button>
                        <button class="btn btn-sm btn-secondary" id="list-view" onclick="toggleView('list')">
                            <i data-lucide="list" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
            </div>

            Grid View
            <div id="templates-grid" class="p-6">
                @if($templates->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach($templates as $template)
                            <div
                                class="bg-gray-700 rounded-lg border border-gray-600 overflow-hidden hover:border-gray-500 transition-colors">
                                Template Preview
                                <div class="aspect-video bg-gray-600 flex items-center justify-center">
                                    @if($template->preview_image)
                                        <img src="{{ $template->preview_image }}" alt="{{ $template->name }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div class="text-center">
                                            <i data-lucide="image" class="w-12 h-12 text-gray-400 mx-auto mb-2"></i>
                                            <p class="text-sm text-gray-400">No Preview</p>
                                        </div>
                                    @endif
                                </div>

                                Template Info
                                <div class="p-4">
                                    <div class="flex items-start justify-between mb-2">
                                        <h4 class="font-medium text-white truncate">{{ $template->name }}</h4>
                                        <div class="ml-2">
                                            @if($template->status === 'active')
                                                <span class="badge badge-success">Active</span>
                                            @elseif($template->status === 'draft')
                                                <span class="badge badge-warning">Draft</span>
                                            @else
                                                <span class="badge badge-danger">Archived</span>
                                            @endif
                                        </div>
                                    </div>

                                    <p class="text-sm text-gray-400 mb-2">{{ ucfirst(str_replace('-', ' ', $template->category)) }}
                                    </p>
                                    <p class="text-xs text-gray-500 mb-3">{{ $template->dimensions }}</p>

                                    Actions
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('admin.templates.show', $template) }}"
                                                class="btn btn-sm btn-secondary" title="View">
                                                <i data-lucide="eye" class="w-4 h-4"></i>
                                            </a>
                                            <a href="{{ route('admin.templates.edit', $template) }}" class="btn btn-sm btn-primary"
                                                title="Edit">
                                                <i data-lucide="edit" class="w-4 h-4"></i>
                                            </a>
                                            <form method="POST" action="{{ route('admin.templates.duplicate', $template) }}"
                                                class="inline-block">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-secondary" title="Duplicate">
                                                    <i data-lucide="copy" class="w-4 h-4"></i>
                                                </button>
                                            </form>
                                        </div>
                                        <form method="POST" action="{{ route('admin.templates.destroy', $template) }}"
                                            class="inline-block"
                                            onsubmit="return confirm('Are you sure you want to delete this template?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12 text-gray-400">
                        <i data-lucide="image" class="w-16 h-16 mx-auto mb-4 text-gray-600"></i>
                        <h3 class="text-lg font-medium text-white mb-2">No templates found</h3>
                        <p class="mb-4">Get started by creating your first design template</p>
                        <a href="{{ route('admin.templates.create') }}" class="btn btn-primary">
                            <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
                            Create Template
                        </a>
                    </div>
                @endif
            </div>

            List View (Hidden by default)
            <div id="templates-list" class="hidden">
                <div class="overflow-x-auto">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Preview</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Dimensions</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($templates as $template)
                                <tr>
                                    <td>
                                        <div class="w-16 h-12 bg-gray-600 rounded flex items-center justify-center">
                                            @if($template->preview_image)
                                                <img src="{{ $template->preview_image }}" alt="{{ $template->name }}"
                                                    class="w-full h-full object-cover rounded">
                                            @else
                                                <i data-lucide="image" class="w-6 h-6 text-gray-400"></i>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="font-medium text-white">{{ $template->name }}</td>
                                    <td class="text-gray-300">{{ ucfirst(str_replace('-', ' ', $template->category)) }}</td>
                                    <td class="text-gray-300">{{ $template->dimensions }}</td>
                                    <td>
                                        @if($template->status === 'active')
                                            <span class="badge badge-success">Active</span>
                                        @elseif($template->status === 'draft')
                                            <span class="badge badge-warning">Draft</span>
                                        @else
                                            <span class="badge badge-danger">Archived</span>
                                        @endif
                                    </td>
                                    <td class="text-gray-300">{{ $template->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('admin.templates.show', $template) }}"
                                                class="btn btn-sm btn-secondary" title="View">
                                                <i data-lucide="eye" class="w-4 h-4"></i>
                                            </a>
                                            <a href="{{ route('admin.templates.edit', $template) }}"
                                                class="btn btn-sm btn-primary" title="Edit">
                                                <i data-lucide="edit" class="w-4 h-4"></i>
                                            </a>
                                            <form method="POST" action="{{ route('admin.templates.duplicate', $template) }}"
                                                class="inline-block">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-secondary" title="Duplicate">
                                                    <i data-lucide="copy" class="w-4 h-4"></i>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.templates.destroy', $template) }}"
                                                class="inline-block"
                                                onsubmit="return confirm('Are you sure you want to delete this template?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if($templates->hasPages())
                <div class="p-6 border-t border-gray-700">
                    {{ $templates->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Initialize Lucide icons after page load
        document.addEventListener('DOMContentLoaded', function () {
            lucide.createIcons();
        });

        // Toggle between grid and list view
        function toggleView(view) {
            const gridView = document.getElementById('templates-grid');
            const listView = document.getElementById('templates-list');
            const gridBtn = document.getElementById('grid-view');
            const listBtn = document.getElementById('list-view');

            if (view === 'grid') {
                gridView.classList.remove('hidden');
                listView.classList.add('hidden');
                gridBtn.classList.add('btn-primary');
                gridBtn.classList.remove('btn-secondary');
                listBtn.classList.add('btn-secondary');
                listBtn.classList.remove('btn-primary');
            } else {
                gridView.classList.add('hidden');
                listView.classList.remove('hidden');
                listBtn.classList.add('btn-primary');
                listBtn.classList.remove('btn-secondary');
                gridBtn.classList.add('btn-secondary');
                gridBtn.classList.remove('btn-primary');
            }

            // Store preference in localStorage
            localStorage.setItem('templatesView', view);
        }

        // Load saved view preference
        const savedView = localStorage.getItem('templatesView') || 'grid';
        toggleView(savedView);
    </script>
@endpush