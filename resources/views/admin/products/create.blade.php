@extends('layouts.app')

@section('title', 'Create Product')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-plus-circle-fill me-2" style="color:var(--success)"></i> Create Product</h1>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary" style="border-radius:10px">
        <i class="bi bi-arrow-left me-1"></i> Back to List
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-form-card">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" id="product-form">
                @csrf

                <div class="row g-4">

                    <div class="col-md-6">
                        <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                        <select id="category_id" name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Select Category --</option>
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

                    <div class="col-md-6">
                        <label for="subcategory_id" class="form-label">
                            Subcategory <span class="text-danger">*</span>
                            <span id="sub-loading" class="spinner-border spinner-border-sm text-info ms-1" style="display:none;"></span>
                        </label>
                        <select id="subcategory_id" name="subcategory_id"
                                class="form-select @error('subcategory_id') is-invalid @enderror"
                                disabled>
                            <option value="">-- Select Category First --</option>
                            @if(old('subcategory_id'))
                                <option value="{{ old('subcategory_id') }}" selected>Previously selected</option>
                            @endif
                        </select>
                        @error('subcategory_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text" id="sub-hint">Select a category to load subcategories.</div>
                    </div>

                    <div class="col-md-8">
                        <label for="name" class="form-label">Product Name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="e.g. iPhone 15 Pro Max"
                               autocomplete="off">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="slug" class="form-label">Slug <span class="text-muted">(Auto)</span></label>
                        <input type="text" id="slug" name="slug"
                               class="form-control @error('slug') is-invalid @enderror"
                               value="{{ old('slug') }}"
                               placeholder="iphone-15-pro-max">
                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea id="description" name="description" rows="5"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Enter detailed product description...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="image" class="form-label">Product Image <span class="text-danger">*</span></label>
                        <input type="file" id="image" name="image" accept="image/*"
                               class="form-control @error('image') is-invalid @enderror">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Accepted: JPEG, PNG, JPG, WEBP, GIF. Max: 2MB.</div>
                        <div id="imagePreviewContainer">
                            <p class="form-text mt-2">Preview:</p>
                            <img id="imagePreview" src="#" alt="Image Preview">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="old_price" class="form-label">Old Price <span class="text-muted">(Optional – for discount display)</span></label>
                        <div class="input-group">
                            <span class="input-group-text" style="background:#0f172a; border-color:var(--dark-border); color:var(--muted)">৳</span>
                            <input type="number" id="old_price" name="old_price" step="0.01" min="0"
                                   class="form-control @error('old_price') is-invalid @enderror"
                                   value="{{ old('old_price') }}"
                                   placeholder="0.00">
                            @error('old_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="new_price" class="form-label">New Price <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text" style="background:#0f172a; border-color:var(--dark-border); color:var(--muted)">৳</span>
                            <input type="number" id="new_price" name="new_price" step="0.01" min="0"
                                   class="form-control @error('new_price') is-invalid @enderror"
                                   value="{{ old('new_price') }}"
                                   placeholder="0.00">
                            @error('new_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                </div>

                <div class="d-flex gap-3 mt-5">
                    <button type="submit" class="btn btn-primary-custom" id="submit-btn"
                            style="background: linear-gradient(135deg,#d97706,#b45309)">
                        <i class="bi bi-check-lg me-1"></i> Create Product
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary" style="border-radius:10px">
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
    var ajaxUrl = '{{ route("ajax.subcategories") }}';
    var oldSubcategoryId = '{{ old("subcategory_id") }}';

    $('#name').on('input', function () {
        var slugVal = $(this).val()
            .toLowerCase().trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        $('#slug').val(slugVal);
    });

    $('#category_id').on('change', function () {
        var categoryId = $(this).val();
        var $subSelect = $('#subcategory_id');

        if (!categoryId) {
            $subSelect.html('<option value="">-- Select Category First --</option>').prop('disabled', true);
            $('#sub-hint').text('Select a category to load subcategories.');
            return;
        }

        $('#sub-loading').show();
        $subSelect.prop('disabled', true).html('<option value="">Loading...</option>');

        $.ajax({
            url: ajaxUrl,
            type: 'GET',
            data: { category_id: categoryId },
            success: function (data) {
                $('#sub-loading').hide();

                if (data.length === 0) {
                    $subSelect.html('<option value="">No subcategories found</option>').prop('disabled', true);
                    $('#sub-hint').text('This category has no subcategories yet.');
                } else {
                    var options = '<option value="">-- Select Subcategory --</option>';
                    $.each(data, function (i, sub) {
                        var selected = (sub.id == oldSubcategoryId) ? 'selected' : '';
                        options += '<option value="' + sub.id + '" ' + selected + '>' + sub.name + '</option>';
                    });
                    $subSelect.html(options).prop('disabled', false);
                    $('#sub-hint').text(data.length + ' subcategory/ies available.');
                }
            },
            error: function () {
                $('#sub-loading').hide();
                $subSelect.html('<option value="">Error loading. Try again.</option>').prop('disabled', false);
            }
        });
    });

    $('#image').on('change', function () {
        var file = this.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#imagePreview').attr('src', e.target.result);
                $('#imagePreviewContainer').show();
            };
            reader.readAsDataURL(file);
        } else {
            $('#imagePreviewContainer').hide();
        }
    });

    $('#product-form').on('submit', function () {
        $('#submit-btn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');
    });

    if ($('#category_id').val()) {
        $('#category_id').trigger('change');
    }
});
</script>
@endpush
