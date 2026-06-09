@extends('layouts.app')

@section('title', 'Manage Categories')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-tag-fill me-2" style="color:var(--primary)"></i> Categories</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-plus-lg me-1"></i> Add Category
    </a>
</div>

<div class="admin-table">
    @if($categories->count())
    <table class="table" id="categories-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Subcategories</th>
                <th>Products</th>
                <th>Created</th>
                <th style="width:150px">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td style="font-weight:600; color:#f1f5f9">{{ $category->name }}</td>
                <td>
                    <code style="background:rgba(79,70,229,.15); color:#a5b4fc; border-radius:6px; padding:3px 8px; font-size:.8rem">
                        {{ $category->slug }}
                    </code>
                </td>
                <td>
                    <span class="badge-sub">{{ $category->subcategories_count }}</span>
                </td>
                <td>
                    <span class="badge-cat">{{ $category->products_count }}</span>
                </td>
                <td style="color:var(--muted); font-size:.8rem">{{ $category->created_at->format('d M Y') }}</td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('admin.categories.edit', $category->id) }}"
                           class="btn btn-sm btn-outline-warning btn-sm-action" title="Edit">
                            <i class="bi bi-pencil-fill"></i> Edit
                        </a>
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                              class="delete-form" data-name="{{ $category->name }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-sm-action" title="Delete">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-3">
        {{ $categories->links('pagination::bootstrap-5') }}
    </div>
    @else
    <div class="text-center py-5">
        <i class="bi bi-inbox" style="font-size:3rem; color:var(--muted)"></i>
        <p class="mt-3" style="color:var(--muted)">No categories found.</p>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary-custom mt-2">Create First Category</a>
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('.delete-form').on('submit', function (e) {
        e.preventDefault();
        var name = $(this).data('name');
        if (confirm('Are you sure you want to delete "' + name + '"?\nThis will also delete all its subcategories and products!')) {
            $(this).off('submit').submit();
        }
    });
});
</script>
@endpush
