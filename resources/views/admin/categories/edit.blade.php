@extends('layouts.app')

@section('title', 'Edit Category: ' . $category->name)

@section('content')
<div class="page-header">
    <h1><i class="bi bi-pencil-square me-2" style="color:var(--accent)"></i> Edit Category</h1>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary" style="border-radius:10px">
        <i class="bi bi-arrow-left me-1"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="admin-form-card">
            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" id="category-edit-form">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="form-label">Category Name <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $category->name) }}"
                           placeholder="e.g. Electronics"
                           autocomplete="off">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="slug" class="form-label">Slug</label>
                    <div class="input-group">
                        <span class="input-group-text" style="background:#0f172a; border-color:var(--dark-border); color:var(--muted)">/category/</span>
                        <input type="text" id="slug" name="slug"
                               class="form-control @error('slug') is-invalid @enderror"
                               value="{{ old('slug', $category->slug) }}"
                               placeholder="electronics">
                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-text">Changing the slug will break existing links to this category.</div>
                </div>

                <div class="d-flex gap-3 mt-4">
                    <button type="submit" class="btn btn-primary-custom" id="submit-btn"
                            style="background: linear-gradient(135deg,#d97706,#b45309)">
                        <i class="bi bi-save me-1"></i> Update Category
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary" style="border-radius:10px">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#category-edit-form').on('submit', function () {
        $('#submit-btn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Updating...');
    });
});
</script>
@endpush
