@extends('backend.layout.main')

@section('title', isset($product) ? 'Edit Product' : 'Add Product')

@section('content')
<div class="page-wrapper">
    <div class="content">

        <!-- Breadcrumb -->
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">{{ isset($product) ? 'Edit Product' : 'Add Product' }}</h2>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}"><i class="ti ti-smart-home"></i></a>
                        </li>
                        <li class="breadcrumb-item">Products</li>
                        <li class="breadcrumb-item active" aria-current="page">
                            {{ isset($product) ? 'Edit' : 'Add' }}
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- /Breadcrumb -->

        <div class="card">
            <div class="card-body">
                <form id="productaddform">


                    
                    @csrf
                    @if(isset($product))
                        <input type="hidden" name="id" value="{{ $product->id }}">
                    @endif

                    <div class="border-bottom d-flex align-items-center justify-content-between mb-3 pb-3">
                        <h4>Product Information</h4>

                        <div class="d-flex align-items-center justify-content-end mt-3">
                            <a href="{{ route('api.product.index') }}"
                                class="btn btn-outline-light bg-muted border me-3">Discard</a>

                            <button type="submit" class="btn btn-primary">
                                {{ isset($product) ? 'Update Product' : 'Publish Product' }}
                            </button>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Category -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ isset($product) && $product->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Product Name -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control"
                                value="{{ $product->name ?? '' }}" placeholder="Enter Product Name">
                        </div>

                        <!-- Slug -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Slug</label>
                            <input type="text" name="slug" class="form-control"
                                value="{{ $product->slug ?? '' }}" placeholder="Unique slug">
                        </div>

                        <!-- Price -->
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Price</label>
                            <input type="number" step="0.01" name="price" class="form-control"
                                value="{{ $product->price ?? '' }}" placeholder="Price">
                        </div>

                        <!-- Discount Price -->
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Discount Price</label>
                            <input type="number" step="0.01" name="discount_price" class="form-control"
                                value="{{ $product->discount_price ?? '' }}" placeholder="Discount Price">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-9 mb-3">
                            <div class="row">
                                <!-- Stock Quantity -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Stock Quantity</label>
                                    <input type="number" name="stock_quantity" class="form-control"
                                        value="{{ $product->stock_quantity ?? '' }}" placeholder="Available Stock">
                                </div>

                                <!-- Active Status -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="is_active" class="form-select">
                                        <option value="1" {{ isset($product) && $product->is_active ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ isset($product) && !$product->is_active ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" rows="4" class="form-control editor" placeholder="Enter product details">{{ $product->description ?? '' }}</textarea>
                            </div>

                            <!-- Product Image -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Product Image</label>
                                <input type="file" name="image" id="image" class="form-control">
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <div class="card h-100 p-2 d-flex align-items-center justify-content-center" id="img-card">
                                <img src="{{ isset($product) && $product->image ? asset($product->image) : asset('backend/assets/myimages/upload-file.jpeg') }}"
                                     class="img-fluid w-75" id="dummy" alt="">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


@push('scripts')
<script>
$(document).ready(function() {

    // Image preview
    $('#image').on('change', function(e) {
        let reader = new FileReader();
        reader.onload = function(e) {
            $('#dummy').attr('src', e.target.result);
        }
        reader.readAsDataURL(this.files[0]);
    });

    // Form Submit (Add / Update)
    $('#productaddform').on('submit', function(e) {
        e.preventDefault();

        let formData = new FormData(this);
        let url = "{{route('api.product.store') }}";

        $.ajax({
            url: url,
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(res) {
                if (res.success) {
                    toast(res.message);
                    if(!"{{ isset($product) }}"){
                        $('#productaddform')[0].reset();
                        $('#dummy').attr('src', "{{ asset('backend/assets/myimages/upload-file.jpeg') }}");
                    }
                } else {
                    toast("Something went wrong!");
                }
            },
            error: function(xhr) {
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function(key, value) {
                        toast(value[0]);
                    });
                } else {
                    toast("Server Error");
                }
            }
        });
    });
});
</script>
@endpush
