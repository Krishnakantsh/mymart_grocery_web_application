@extends('backend.layout.main')

@section('title', 'Add Category')

@section('content')
    <!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content">

            <!-- Breadcrumb -->
            <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                <div class="my-auto mb-2">
                    <h2 class="mb-1">Add Category</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.dashboard') }}"><i class="ti ti-smart-home"></i></a>
                            </li>
                            <li class="breadcrumb-item">Categories</li>
                            <li class="breadcrumb-item active" aria-current="page">Add</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!-- /Breadcrumb -->

            <div class="card">
                <div class="card-body">
                    <form id="categoryForm">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">Parent Category (Optional)</label>
                            <select name="parent_id" class="form-control">
                                <option value="">-- None --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Slug</label>
                            <input type="text" name="slug" class="form-control" required>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('api.category.index') }}" class="btn btn-outline-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">Add Category</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
    <!-- /Page Wrapper -->
@endsection

@push('scripts')

<script>
$(document).ready(function () {
    $('#categoryForm').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
            url: "{{ route('api.category.store') }}",
            method: "POST",
            data: $(this).serialize(),
            success: function (response) {
                toast(response.message || 'Category created successfully!', 'success');
                window.location.href = "{{ route('api.category.index') }}"; // redirect to category list
            },
            error: function (xhr) {
                let errors = xhr.responseJSON?.errors;
                let errorMessages = "";
                if(errors){
                    $.each(errors, function (key, value) {
                        errorMessages += value[0] + "\n";
                    });
                  
                } else {
                    alert("Something went wrong!");
                }
                  toast(errorMessages, 'error');
            }
        });
    });
});
</script>
@endpush
