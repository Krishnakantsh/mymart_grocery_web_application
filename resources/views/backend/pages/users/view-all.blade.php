@extends('backend.layout.main')

@section('title', 'Add / Edit Product')

@section('content')




    <div class="page-wrapper">
        <div class="content">

            <!-- Page Header -->
            <div class="page-header">
                <div class="row">
                    <div class="col">
                        <h3 class="page-title">Users</h3>
                    </div>
                </div>
            </div>
            <!-- /Page Header -->

            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title">All Users</h4>
                            {{-- <a href="{{ route('api.product.create') }}" class="btn btn-primary">+ Add Product</a> --}}
                        </div>
                        <div class="card-body">

                            <div class="table-responsive">
                                <table class="table datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Status</th>
                                            <th class="text-center"  >View Profile</th>
                                            <th class="text-center"  > Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="fetchUsers">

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
            fetchProducts();
        });

        // ========== FETCH ALL CATEGORIES ==========
        function fetchProducts() {
            $.ajax({
                url: '{{ route('admin.users.getall') }}',
                method: 'GET',
                success: function(res) {
                    if (res.success) {
                        let rows = '';
                        $.each(res.data, function(index, data) {
                            rows += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${data.name}</td>
                                <td>${data.email}</td>
                           
                                    
                                    <td>
                                        <span id="status-${data.id}" class="btn btn-sm ${data.status == 1 ? 'bg-success' : 'bg-danger'}">
                                            ${data.status == 1 ? 'Active' : 'Block'}
                                            </span>
                                       
                                            </td>

                                        <td class="text-center">
                                
                                           

                                            <a href="{{ url('admin/user/${data.id}/profile') }}" class="btn btn-sm btn-info">
                                                View
                                            </a>

                                        </td>
                                 
                                <td class="text-center">
                        
                                    <button onclick="updateUserStatus(${data.id})" class="btn btn-sm btn-warning">
                                        <i class="fas fa-sync"></i>
                                    </button>

                                </td>
                            </tr>
                        `;
                        });

                        $('#fetchUsers').html(rows);
                    } else {
                        $('#fetchUsers').html(`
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
        function updateUserStatus(id) {
            $.ajax({
                url: `/admin/users/${id}`,
                method: 'PUT',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(res) {
                    if (res.success) {
                        // Status span update karo
                        let statusEl = $(`#status-${id}`);
                        if (res.data.status) {
                            statusEl.removeClass('bg-danger').addClass('bg-success').text('Active');
                        } else {
                            statusEl.removeClass('bg-success').addClass('bg-danger').text('Block');
                        }
                      
                    }


                    fetchProducts();
                    toast(res.message);

                },
                error: function(xhr, status, error) {
                    console.error("Error updating status:", error);
                    toast(error.message);
                }
            });
        }




    </script>
@endpush
