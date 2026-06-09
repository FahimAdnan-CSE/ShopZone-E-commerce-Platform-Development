@extends('layouts.app')

@section('title', 'ShopZone Bangla Puzzle Limited - All Products')

@section('content')

<div class="page-header">
    <div>
        <h1>
            @if(isset($subcategory))
                <i class="bi bi-collection-fill me-2" style="color: var(--secondary)"></i>{{ $subcategory->name }}
            @elseif(isset($category))
                <i class="bi bi-tag-fill me-2" style="color: var(--primary)"></i>{{ $category->name }}
            @else
                <i class="bi bi-shop me-2" style="color: var(--accent)"></i>All Products
            @endif
        </h1>
        <p class="text-muted mt-1" style="font-size:.85rem">
            Showing <strong>{{ $totalProducts }}</strong> product{{ $totalProducts != 1 ? 's' : '' }}
            @if(isset($subcategory)) in <strong>{{ $subcategory->name }}</strong>
            @elseif(isset($category)) in <strong>{{ $category->name }}</strong>
            @endif
        </p>
    </div>
</div>

@if($subcategories->isEmpty() || $subcategories->every(fn($s) => $s->products->isEmpty()))
<div class="text-center py-5">
    <i class="bi bi-inbox" style="font-size:4rem; color: var(--muted)"></i>
    <p class="mt-3" style="color: var(--muted); font-size: 1.1rem">No products found.</p>
    <a href="{{ route('home') }}" class="btn btn-outline-secondary mt-2">Browse All</a>
</div>
@endif

@foreach($subcategories as $sub)
    @if($sub->products->count())
    <div class="section-divider">
        <h2>
            <a href="{{ route('subcategory.show', $sub->slug) }}" style="color: inherit; text-decoration:none">
                {{ $sub->name }}
            </a>
        </h2>
        <div class="divider-line"></div>
        <span class="badge-sub">{{ $sub->products->count() }} items</span>
    </div>

    <div class="row g-4 mb-4">
        @foreach($sub->products as $product)
        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
            <a href="{{ route('product.show', $product->slug) }}" style="text-decoration: none;">
                <div class="product-card">
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         class="card-img-top"
                         onerror="this.src='https://placehold.co/400x220/1e293b/64748b?text=No+Image'">
                    <div class="card-body">
                        <div class="d-flex gap-1 mb-2">
                            <span class="badge-cat">{{ $product->category->name }}</span>
                            <span class="badge-sub">{{ $sub->name }}</span>
                        </div>
                        <p class="product-name">{{ $product->name }}</p>
                        <p class="text-muted" style="font-size:.8rem; line-height:1.4; margin-bottom:10px">
                            {{ Str::limit($product->description, 70) }}
                        </p>
                        <div class="d-flex align-items-center gap-2">
                            <span class="price-new">৳{{ number_format($product->new_price, 2) }}</span>
                            @if($product->old_price)
                            <span class="price-old">৳{{ number_format($product->old_price, 2) }}</span>
                            @if($product->old_price > $product->new_price)
                            <span class="badge bg-success ms-auto" style="font-size:.7rem">
                                {{ round((($product->old_price - $product->new_price) / $product->old_price) * 100) }}% OFF
                            </span>
                            @endif
                            @endif
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
    @endif
@endforeach

@endsection
