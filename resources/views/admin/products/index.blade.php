@extends('layouts.app')

@section('title', 'Manage Products')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-box-seam-fill me-2" style="color:var(--accent)"></i> Products</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary-custom"
       style="background: linear-gradient(135deg,#d97706,#b45309)">
        <i class="bi bi-plus-lg me-1"></i> Add Product
    </a>
</div>

<div class="admin-table">
    @if($products->count())
    <table class="table" id="products-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Subcategory</th>
                <th>New Price</th>
                <th>Old Price</th>
                <th>Created</th>
                <th style="width:160px">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <img src="{{ asset('storage/' . $product->image) }}"
                         style="width:44px; height:44px; object-fit:cover; border-radius:8px; border:1px solid var(--dark-border)"
                         onerror="this.src='https://placehold.co/44x44/1e293b/64748b?text=?'"
                         alt="{{ $product->name }}">
                </td>
                <td style="font-weight:600; color:#f1f5f9; max-width:200px">{{ $product->name }}</td>
                <td><span class="badge-cat">{{ $product->category->name }}</span></td>
                <td><span class="badge-sub">{{ $product->subcategory->name }}</span></td>
                <td style="color:var(--success); font-weight:700">৳{{ number_format($product->new_price, 2) }}</td>
                <td style="color:var(--muted); text-decoration:line-through; font-size:.85rem">
                    {{ $product->old_price ? '৳'.number_format($product->old_price, 2) : '-' }}
                </td>
                <td style="color:var(--muted); font-size:.8rem">{{ $product->created_at->format('d M Y') }}</td>
                <td>
                    <div class="d-flex gap-1 flex-wrap">
                        <a href="{{ route('product.show', $product->slug) }}" target="_blank"
                           class="btn btn-sm btn-outline-info btn-sm-action" title="View on storefront">
                            <i class="bi bi-eye-fill"></i>
                        </a>
                        <a href="{{ route('admin.products.edit', $product->id) }}"
                           class="btn btn-sm btn-outline-warning btn-sm-action" title="Edit">
                            <i class="bi bi-pencil-fill"></i>
                        </a>
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                              class="delete-form" data-name="{{ $product->name }}">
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
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
    @else
    <div class="text-center py-5">
        <i class="bi bi-inbox" style="font-size:3rem; color:var(--muted)"></i>
        <p class="mt-3" style="color:var(--muted)">No products found.</p>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary-custom mt-2">Add First Product</a>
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
        if (confirm('Delete product "' + name + '"?\nThis action cannot be undone and will delete the product image.')) {
            $(this).off('submit').submit();
        }
    });
});
</script>
@endpush
