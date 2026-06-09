@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="row g-4">

    <div class="col-lg-5">
        <div class="product-detail-img">
            <img src="{{ asset('storage/' . $product->image) }}"
                 alt="{{ $product->name }}"
                 onerror="this.src='https://placehold.co/600x420/1e293b/64748b?text=No+Image'">
        </div>
    </div>

    <div class="col-lg-7">
        <div style="background: var(--dark-card); border: 1px solid var(--dark-border); border-radius: 20px; padding: 32px; height: 100%;">

            <div class="d-flex gap-2 mb-3">
                <a href="{{ route('category.show', $product->category->slug) }}" class="badge-cat" style="text-decoration:none">
                    <i class="bi bi-tag-fill me-1"></i>{{ $product->category->name }}
                </a>
                <a href="{{ route('subcategory.show', $product->subcategory->slug) }}" class="badge-sub" style="text-decoration:none">
                    <i class="bi bi-collection-fill me-1"></i>{{ $product->subcategory->name }}
                </a>
            </div>

            <h1 style="font-size: 1.9rem; font-weight: 800; color: #f1f5f9; line-height: 1.3; margin-bottom: 16px">
                {{ $product->name }}
            </h1>

            <div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
                <span class="price-new" style="font-size: 2rem">৳{{ number_format($product->new_price, 2) }}</span>
                @if($product->old_price)
                <span class="price-old" style="font-size: 1.1rem">৳{{ number_format($product->old_price, 2) }}</span>
                @if($product->old_price > $product->new_price)
                <span class="badge bg-success px-3 py-2" style="font-size:.85rem">
                    {{ round((($product->old_price - $product->new_price) / $product->old_price) * 100) }}% OFF
                </span>
                @endif
                @endif
            </div>

            <div style="color: #94a3b8; line-height: 1.8; font-size: .95rem; margin-bottom: 24px; border-top: 1px solid var(--dark-border); padding-top: 20px;">
                {!! nl2br(e($product->description)) !!}
            </div>

            <div style="border-top: 1px solid var(--dark-border); padding-top: 16px; color: var(--muted); font-size: .8rem;">
                <span><i class="bi bi-clock me-1"></i> Added: {{ $product->created_at->diffForHumans() }}</span>
            </div>
        </div>
    </div>
</div>

@if($relatedProducts->count())
<div class="section-divider mt-5">
    <h2>Related Products</h2>
    <div class="divider-line"></div>
</div>
<div class="row g-4">
    @foreach($relatedProducts as $rel)
    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
        <a href="{{ route('product.show', $rel->slug) }}" style="text-decoration: none;">
            <div class="product-card">
                <img src="{{ asset('storage/' . $rel->image) }}"
                     alt="{{ $rel->name }}"
                     class="card-img-top"
                     onerror="this.src='https://placehold.co/400x220/1e293b/64748b?text=No+Image'">
                <div class="card-body">
                    <p class="product-name">{{ $rel->name }}</p>
                    <div class="d-flex align-items-center gap-2">
                        <span class="price-new">৳{{ number_format($rel->new_price, 2) }}</span>
                        @if($rel->old_price)
                        <span class="price-old">৳{{ number_format($rel->old_price, 2) }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </a>
    </div>
    @endforeach
</div>
@endif

@endsection
