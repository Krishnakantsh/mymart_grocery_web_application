@extends('backend.layout.main')

@section('title', 'View All Categories')

@section('content')



    <div class="page-wrapper">
        <div class="content">

            <!-- Page Header -->
            <div class="page-header">
                <div class="row">
                    <div class="col">
                        <h3 class="page-title">Categories</h3>
                    </div>
                </div>
            </div>
            <!-- /Page Header -->

            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title">All Categories</h4>
                            <a href="{{ route('api.category.create') }}" class="btn btn-primary">+ Add Category</a>
                        </div>
                        <div class="card-body">

                            <div class="table-responsive">
                                <table class="table datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Slug</th>
                                            <th>Parent Category</th>
                                            <th>Status</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="categoryData">
                                       
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="footer d-sm-flex align-items-center justify-content-between border-top bg-white p-3">
            <p class="mb-0">2014 - 2025 &copy; SmartHR.</p>
            <p>Designed &amp; Developed By <a href="javascript:void(0);" class="text-primary">Dreams</a></p>
        </div>
    </div>


@endsection


@push('scripts')
    <script>
        $(document).ready(function() {
            fetchCategory();
        });

        // ========== FETCH ALL CATEGORIES ==========
        function fetchCategory() {
            $.ajax({
                url: '{{ route('api.category.get') }}',
                method: 'GET',
                success: function(res) {
                    if (res.success) {
                        let rows = '';

                        $.each(res.data, function(index, category) {
                            rows += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${category.name}</td>
                                <td>${category.slug}</td>
                                <td>${category.parent ? category.parent.name : '__'}</td>
                                <td>
                                    <span id="status-${category.id}" class="badge ${category.is_active ? 'bg-success' : 'bg-danger'}">
                                        ${category.is_active ? 'Active' : 'Inactive'}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button onclick="updateStatus(${category.id})" class="btn btn-sm btn-warning">
                                        <i class="fas fa-sync"></i>
                                    </button>
                                    <button onclick="deleteCategory(${category.id})" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                        });

                        $('#categoryData').html(rows);
                    } else {
                        $('#categoryData').html(`
                        <tr>
                            <td colspan="6" class="text-center text-muted">No Categories Found</td>
                        </tr>
                    `);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching categories:", error);
                }
            });
        }

        // ========== UPDATE STATUS ==========
        function updateStatus(id) {
            $.ajax({
                url: `/api/category/${id}`, // 👈 apne route ke hisaab se change karein
                method: 'PUT',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(res) {
                    if (res.success) {
                        // Status span update karo
                        let statusEl = $(`#status-${id}`);
                        if (res.data.is_active) {
                            statusEl.removeClass('bg-danger').addClass('bg-success').text('Active');
                        } else {
                            statusEl.removeClass('bg-success').addClass('bg-danger').text('Inactive');
                        }
                    }
                
                    toast(res.message);
                },
                error: function(xhr, status, error) {
                    console.error("Error updating status:", error);
                    toast(error.message);
                }
            });
        }

        // ========== DELETE CATEGORY ==========
        function deleteCategory(id) {
        

            $.ajax({
                url: `/api/category/${id}`, // 👈 apne route ke hisaab se change karein
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(res) {
                    if (res.success) {
                        fetchCategory(); 
                    }

                    toast(res.message);
                },
                error: function(xhr, status, error) {
                    console.error("Error deleting category:", error);
                    toast(error);
                }
            });
        }
    </script>
@endpush
