@extends('backend.layout.main')

@section('title', 'Manage Offers')

@section('content')

    <div class="page-wrapper">
        <div class="content">

            <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                <div class="my-auto mb-2">
                    <h2 class="mb-1" id="formTitle">Add Offer</h2>

                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="text-primary">Add New Offer</h3>
                </div>
                <div class="card-body">
                    <form id="offerForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="offer_id" value="{{ $offer->id ?? '' }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Offer Title</label>
                                    <input type="text" name="title" id="title" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Offer Slug</label>
                                    <input type="text" name="slug" id="slug" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Coupon Code</label>
                                    <input type="text" name="coupon_code" id="coupon_code" class="form-control"
                                        placeholder="Ex. - FLAT20">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Offer Image <span class="text-primary">( Size : 370px x 230px
                                            )</span>
                                    </label>
                                    <input type="file" name="image" class="form-control">
                                    <div id="oldImage" class="mt-2"></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Offer Type</label>
                                    <select name="offer_type" id="offer_type" class="form-control" required>

                                        <option value="">-- Select Type --</option>
                                        <option value="all">All</option>
                                        <option value="product">Product</option>
                                        <option value="category">Category</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">

                                <div class="mb-3">
                                    <label class="form-label">Offer Value <span class="text-primary">( Plat Money
                                            )</span></label>
                                    <input type="number" step="0.01" name="offer_value" id="offer_value"
                                        class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Offer Percentage <span class="text-primary">( In Percentage
                                            )</span></label>
                                    <input type="number" step="0.01" name="offer_percentage" id="offer_percentage"
                                        class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Start Date</label>
                                    <input type="date" name="start_date" id="start_date" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">End Date</label>
                                    <input type="date" name="end_date" id="end_date" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Maximum Number</label>
                                    <input type="number" name="max_count" id="max_count" class="form-control">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" id="description" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-check mb-3">
                                        <input type="checkbox" name="is_active" class="form-check-input" id="is_active"
                                            checked>
                                        <label class="form-check-label" for="is_active">Active</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex justify-content-end">
                                        <a href="{{ route('api.offers.index') }}"
                                            class="btn btn-outline-secondary me-2">Cancel</a>
                                        <button type="submit" class="btn btn-primary" id="submitBtn">Save Offer</button>
                                    </div>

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

            $('#offerForm').on('submit', function(e) {
                e.preventDefault();

                let formData = new FormData(this);
                let id = $('#offer_id').val();
                let url = id ? `/api/offers/${id}` : "{{ route('api.offers.store') }}";
                if (id) {
                    formData.append('_method', 'PUT');
                }

                $.ajax({
                    url: url,
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        toast(res.message, 'success');
                        window.location.href = "{{ route('api.offers.index') }}";
                    },
                    error: function(xhr) {

                        console.log('offer creation error : ', xhr.message);

                        toast("Something went wrong!", 'error');
                    }
                });
            });



            $(document).ready(function() {
                let id = $('#offer_id').val();
                if (id) {
                    $.get(`/api/offers/${id}/data`, function(res) {
                        $('#title').val(res.title);
                        $('#slug').val(res.slug);
                        $('#description').val(res.description);
                        $('#coupon_code').val(res.coupon_code);
                        $('#offer_type').val(res.offer_type);
                        $('#offer_value').val(res.offer_value);
                        $('#offer_percentage').val(res.offer_percentage);
                        $('#start_date').val(res.start_date);
                        $('#end_date').val(res.end_date);
                        $('#is_active').prop('checked', res.is_active);
                    });
                }
            });


        });
    </script>
@endpush
