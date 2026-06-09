@extends('layouts.app')

@section('title', 'Manage Subcategories')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-collection-fill me-2" style="color:var(--secondary)"></i> Subcategories</h1>
    <a href="{{ route('admin.subcategories.create') }}" class="btn btn-primary-custom"
       style="background: linear-gradient(135deg,#0891b2,#0e7490)">
        <i class="bi bi-plus-lg me-1"></i> Add Subcategory
    </a>
</div>

<div class="admin-table">
    @if($subcategories->count())
    <table class="table" id="subcategories-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Parent Category</th>
                <th>Products</th>
                <th>Created</th>
                <th style="width:150px">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subcategories as $sub)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td style="font-weight:600; color:#f1f5f9">{{ $sub->name }}</td>
                <td>
                    <code style="background:rgba(6,182,212,.1); color:#67e8f9; border-radius:6px; padding:3px 8px; font-size:.8rem">
                        {{ $sub->slug }}
                    </code>
                </td>
                <td>
                    <a href="{{ route('category.show', $sub->category->slug) }}" class="badge-cat" style="text-decoration:none">
                        {{ $sub->category->name }}
                    </a>
                </td>
                <td><span class="badge-cat">{{ $sub->products_count }}</span></td>
                <td style="color:var(--muted); font-size:.8rem">{{ $sub->created_at->format('d M Y') }}</td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('admin.subcategories.edit', $sub->id) }}"
                           class="btn btn-sm btn-outline-warning btn-sm-action" title="Edit">
                            <i class="bi bi-pencil-fill"></i> Edit
                        </a>
                        <form action="{{ route('admin.subcategories.destroy', $sub->id) }}" method="POST"
                              class="delete-form" data-name="{{ $sub->name }}">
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
        {{ $subcategories->links('pagination::bootstrap-5') }}
    </div>
    @else
    <div class="text-center py-5">
        <i class="bi bi-inbox" style="font-size:3rem; color:var(--muted)"></i>
        <p class="mt-3" style="color:var(--muted)">No subcategories found.</p>
        <a href="{{ route('admin.subcategories.create') }}" class="btn btn-primary-custom mt-2">Create First Subcategory</a>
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
        if (confirm('Delete subcategory "' + name + '"?\nThis will also delete all products within it!')) {
            $(this).off('submit').submit();
        }
    });
});
</script>
@endpush
