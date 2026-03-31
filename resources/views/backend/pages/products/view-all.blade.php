@extends('backend.layout.main')

@section('title', 'Add / Edit Product')

@section('content')




    <div class="page-wrapper">
        <div class="content">

            <!-- Page Header -->
            <div class="page-header">
                <div class="row">
                    <div class="col">
                        <h3 class="page-title">Products</h3>
                    </div>
                </div>
            </div>
            <!-- /Page Header -->

            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title">All Products</h4>
                            <a href="{{ route('api.product.create') }}" class="btn btn-primary">+ Add Product</a>
                        </div>
                        <div class="card-body">

                            <div class="table-responsive">
                                <table class="table datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Slug</th>
                                            <th>Price</th>
                                            <th>Discount Price</th>
                                            <th>Category</th>
                                            <th>Stock</th>
                                            <th>Image</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="fetchProducts">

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
                url: '{{ route('api.product.get') }}',
                method: 'GET',
                success: function(res) {

                    console.log('res' + res);

                    if (res.success) {
                        let rows = '';


                        $.each(res.data, function(index, data) {
                            rows += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${data.name}</td>
                                <td>${data.slug}</td>
                                <td>${data.price} Per Kg/L</td>
                                <td>${data.discount_price} Per Kg/L </td>
                                <td>${data.category.name}  </td>
                                <td>${data.stock_quantity} Units / Kg </td>
                                <td>
                                    <img src="${data.image}" 
                                    style="width:60px; height:auto;" />
                                    </td>
                                    
                                    <td>
                                        <span id="status-${data.id}" class="btn btn-sm ${data.is_active ? 'bg-success' : 'bg-danger'}">
                                            ${data.is_active ? 'Active' : 'Inactive'}
                                            </span>
                                                  <button onclick="updateStatus(${data.id})" class="btn btn-sm btn-warning">
                                        <i class="fas fa-sync"></i>
                                    </button>
                                            </td>
                                 
                                <td class="text-center">
                        
                                       <a href="/api/product/create?token=${encodeURIComponent(data.encrypted_id)}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <button onclick="deleteProduct(${data.id})" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                        });

                        $('#fetchProducts').html(rows);
                    } else {
                        $('#fetchProducts').html(`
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
        function deleteProduct(id) {


            $.ajax({
                url: `/api/product/destroy`,
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                },
                success: function(res) {
                    if (res.success) {
                        fetchProducts();
                    }

                    toast(res.message);
                },
                error: function(xhr, status, error) {
                    console.error("Error deleting category:", error);
                    toast(error);
                }
            });
        }


        //     function editproduct(id) {
        //     $.ajax({
        //         url: '/set-product-session',
        //         method: 'POST',
        //         data: {
        //             _token: '{{ csrf_token() }}',
        //             product_id: id
        //         },
        //         success: function(res) {
        //             if (res.success) {
        //                 window.location.href = "{{ route('api.product.create') }}"; 
        //             }
        //         }
        //     });
        // }
    </script>
@endpush
