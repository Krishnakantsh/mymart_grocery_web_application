@extends('backend.layout.main')

@section('title', 'View All Offers')

@section('content')

    <div class="page-wrapper">
        <div class="content">

            <!-- Page Header -->
            <div class="page-header">
                <div class="row">
                    <div class="col">
                        <h3 class="page-title">Offers</h3>
                    </div>
                </div>
            </div>
            <!-- /Page Header -->

            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title">All Offers</h4>
                            <a href="{{ route('api.offers.create') }}" class="btn btn-primary">+ Add Offer</a>
                        </div>
                        <div class="card-body">

                            <div class="table-responsive">
                                <table class="table datatable">
                                    <thead>
                                        <tr>
                                            <th>S.No.</th>
                                            <th>Title</th>
                                            <th>Type</th>
                                            <th>Value</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Status</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="offerData">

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
            fetchOffers();
        });

        // ========== FETCH ALL OFFERS ==========
        function fetchOffers() {
            $.ajax({
                url: '{{ route('api.offers.getAll') }}',
                method: 'GET',
                success: function(res) {
                    console.log(res.data);
                    if (res.success) {
                        let rows = '';

                        $.each(res.data, function(index, offer) {
                            rows += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${offer.title}</td>
                            <td>${offer.offer_type}</td>
                            <td>${offer.offer_value}</td>
                            <td>${offer.start_date}</td>
                            <td>${offer.end_date}</td>
                            <td>
                                <span id="status-${offer.id}" class="badge ${offer.is_active ? 'bg-success' : 'bg-danger'}">
                                    ${offer.is_active ? 'Active' : 'Inactive'}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ url('api/offers') }}/${offer.id}/edit" class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="updateOfferStatus(${offer.id})" class="btn btn-sm btn-warning">
                                    <i class="fas fa-sync"></i>
                                </button>
                                <button onclick="deleteOffer(${offer.id})" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                        });

                        $('#offerData').html(rows);
                    } else {
                        $('#offerData').html(`
                    <tr>
                        <td colspan="8" class="text-center text-muted">No Offers Found</td>
                    </tr>
                `);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching offers:", error);
                }
            });
        }

        // ========== UPDATE STATUS ==========
        function updateOfferStatus(id) {
            $.ajax({
                url: `/api/offers/${id}/status`,
                method: 'PUT',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(res) {
                    if (res.success) {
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
                    console.error("Error updating offer status:", error);
                    toast(error.message);
                }
            });
        }

        // ========== DELETE OFFER ==========
        function deleteOffer(id) {



            $.ajax({
                url: `/api/offers/${id}`,
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(res) {
                    if (res.success) {
                        fetchOffers();
                    }
                    toast(res.message);
                },
                error: function(xhr, status, error) {
                    console.error("Error deleting offer:", error);
                    toast(error);
                }
            });
        }
    </script>
@endpush
