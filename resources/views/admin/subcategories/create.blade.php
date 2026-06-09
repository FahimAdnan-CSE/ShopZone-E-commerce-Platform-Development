@extends('layouts.app')

@section('title', 'Create Subcategory')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-plus-circle-fill me-2" style="color:var(--success)"></i> Create Subcategory</h1>
    <a href="{{ route('admin.subcategories.index') }}" class="btn btn-outline-secondary" style="border-radius:10px">
        <i class="bi bi-arrow-left me-1"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="admin-form-card">
            <form action="{{ route('admin.subcategories.store') }}" method="POST" id="subcategory-form">
                @csrf

                <div class="mb-4">
                    <label for="category_id" class="form-label">Parent Category <span class="text-danger">*</span></label>
                    <select id="category_id" name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror">
                        <option value="">-- Select a Category --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="name" class="form-label">Subcategory Name <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           placeholder="e.g. Smartphones"
                           autocomplete="off">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="slug" class="form-label">Slug <span class="text-muted">(Optional – auto-generated)</span></label>
                    <div class="input-group">
                        <span class="input-group-text" style="background:#0f172a; border-color:var(--dark-border); color:var(--muted)">/subcategory/</span>
                        <input type="text" id="slug" name="slug"
                               class="form-control @error('slug') is-invalid @enderror"
                               value="{{ old('slug') }}"
                               placeholder="smartphones">
                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-text">Leave empty to auto-generate from name.</div>
                </div>

                <div class="d-flex gap-3 mt-4">
                    <button type="submit" class="btn btn-primary-custom"
                            style="background: linear-gradient(135deg,#0891b2,#0e7490)" id="submit-btn">
                        <i class="bi bi-check-lg me-1"></i> Create Subcategory
                    </button>
                    <a href="{{ route('admin.subcategories.index') }}" class="btn btn-outline-secondary" style="border-radius:10px">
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
    $('#name').on('input', function () {
        var nameVal = $(this).val();
        var slugVal = nameVal
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        $('#slug').val(slugVal);
    });

    $('#subcategory-form').on('submit', function () {
        $('#submit-btn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');
    });
});
</script>
@endpush
