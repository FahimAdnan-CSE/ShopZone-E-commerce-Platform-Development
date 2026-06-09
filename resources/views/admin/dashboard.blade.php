@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

<div class="page-header">
    <h1><i class="bi bi-speedometer2 me-2" style="color:var(--primary)"></i> Admin Dashboard</h1>
</div>

<div class="row g-4 mb-5">
    <div class="col-lg-4 col-md-6">
        <div class="stat-card">
            <div class="stat-icon indigo"><i class="bi bi-tag-fill"></i></div>
            <div>
                <div class="stat-value">{{ $stats['categories'] }}</div>
                <div class="stat-label">Total Categories</div>
            </div>
            <a href="{{ route('admin.categories.index') }}" class="ms-auto btn btn-sm btn-outline-secondary" style="border-radius:8px; font-size:.75rem">
                Manage <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-4 col-md-6">
        <div class="stat-card">
            <div class="stat-icon cyan"><i class="bi bi-collection-fill"></i></div>
            <div>
                <div class="stat-value">{{ $stats['subcategories'] }}</div>
                <div class="stat-label">Total Subcategories</div>
            </div>
            <a href="{{ route('admin.subcategories.index') }}" class="ms-auto btn btn-sm btn-outline-secondary" style="border-radius:8px; font-size:.75rem">
                Manage <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-4 col-md-6">
        <div class="stat-card">
            <div class="stat-icon amber"><i class="bi bi-box-seam-fill"></i></div>
            <div>
                <div class="stat-value">{{ $stats['products'] }}</div>
                <div class="stat-label">Total Products</div>
            </div>
            <a href="{{ route('admin.products.index') }}" class="ms-auto btn btn-sm btn-outline-secondary" style="border-radius:8px; font-size:.75rem">
                Manage <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="row g-3 mb-5">
    <div class="col-12">
        <h2 style="font-size:1.1rem; font-weight:700; color: var(--muted); margin-bottom:14px; text-transform:uppercase; letter-spacing:.8px">Quick Actions</h2>
    </div>
    <div class="col-auto">
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary-custom">
            <i class="bi bi-plus-lg me-1"></i> New Category
        </a>
    </div>
    <div class="col-auto">
        <a href="{{ route('admin.subcategories.create') }}" class="btn btn-primary-custom" style="background: linear-gradient(135deg,#0891b2,#0e7490)">
            <i class="bi bi-plus-lg me-1"></i> New Subcategory
        </a>
    </div>
    <div class="col-auto">
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary-custom" style="background: linear-gradient(135deg,#d97706,#b45309)">
            <i class="bi bi-plus-lg me-1"></i> New Product
        </a>
    </div>
    <div class="col-auto">
        <a href="{{ route('home') }}" class="btn btn-outline-secondary" style="border-radius:10px">
            <i class="bi bi-shop me-1"></i> View Storefront
        </a>
    </div>
</div>

@if($recentProducts->count())
<h2 style="font-size:1.1rem; font-weight:700; color: var(--muted); margin-bottom:14px; text-transform:uppercase; letter-spacing:.8px">
    Recent Products
</h2>
<div class="admin-table">
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Category</th>
                <th>Subcategory</th>
                <th>Price</th>
                <th>Added</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentProducts as $product)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ asset('storage/' . $product->image) }}"
                             style="width:38px; height:38px; object-fit:cover; border-radius:8px; border:1px solid var(--dark-border)"
                             onerror="this.src='https://placehold.co/38x38/1e293b/64748b?text=?'">
                        <span style="font-weight:600">{{ $product->name }}</span>
                    </div>
                </td>
                <td><span class="badge-cat">{{ $product->category->name }}</span></td>
                <td><span class="badge-sub">{{ $product->subcategory->name }}</span></td>
                <td><span style="color: var(--success); font-weight:700">৳{{ number_format($product->new_price, 2) }}</span></td>
                <td style="color:var(--muted); font-size:.8rem">{{ $product->created_at->diffForHumans() }}</td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-warning btn-sm-action">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="{{ route('product.show', $product->slug) }}" class="btn btn-sm btn-outline-info btn-sm-action" target="_blank">
                            <i class="bi bi-eye"></i>
                        </a>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

@endsection
