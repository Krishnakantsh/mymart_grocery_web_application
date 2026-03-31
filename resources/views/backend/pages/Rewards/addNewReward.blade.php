@extends('backend.layout.main')

@section('title', 'Manage Offers')

@section('content')

    <div class="page-wrapper">
        <div class="content">

            <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                <div class="my-auto mb-2">
                    <h2 class="mb-1" id="formTitle">Add Reward</h2>
                </div>
            </div>
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h3 class="text-primary">Add New Reward</h3>
                    <a href="#" class="btn btn-primary brn-sm">View All</a>
                </div>
                <div class="card-body">
                    <form id="rewardForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="reward_id" id="reward_id"/>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Reward Category</label>
                                    <select name="category" class="form-control" required>
                                        <option value="">-- Select Category --</option>
                                        <option value="cashback">Cashback</option>
                                        <option value="coupon">Coupon</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Coupon Code</label>
                                    <input type="text" name="coupon_code" class="form-control" placeholder="Ex. FLAT20">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Reward Title</label>
                                    <input type="text" name="title" class="form-control" placeholder="Ex. 10% Off on Orders">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Reward Value</label>
                                    <input type="number" step="0.01" name="value" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Reward Type</label>
                                    <select name="type" class="form-control">
                                        <option value="points">Points</option>
                                        <option value="flat">Flat</option>
                                        <option value="per">Percentage</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Min Order Amount</label>
                                    <input type="number" name="min_order_amount" class="form-control">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Max Discount</label>
                                    <input type="number" name="max_discount" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Reward Icon</label>
                                    <input type="file" name="image" class="form-control">
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Usage Limit</label>
                                    <input type="number" name="usage_limit" class="form-control">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Points Required</label>
                                    <input type="number" name="points_required" class="form-control">
                                </div>
                            </div>


                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Start Date</label>
                                    <input type="date" name="start_date" class="form-control">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Expiry Date</label>
                                    <input type="date" name="expiry_date" class="form-control">
                                </div>
                            </div>

                        </div>


                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Add Reward
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h4 class="text-primary">All Rewards</h4>
                </div>

                <div class="card-body">
                    <div class="row" id="rewardContainer"></div>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            fetchRewards();
        });

        function fetchRewards() {

            $.ajax({

                url: "{{ route('api.rewards.fetch') }}",
                method: "GET",

                success: function(res) {

                    if (res.status) {

                        let html = '';

                        res.rewards.forEach(function(item) {

                            let badge = item.category == 'coupon' ?
                                '<span class="badge bg-success">Coupon</span>' :
                                '<span class="badge bg-warning">Cashback</span>';

                            html += `
                                <div class="col-md-3 mb-3">

                                    <div class="card shadow-sm">

                                        <div class="card-body text-center">

                                            <img src="/${item.image}" width="60" class="mb-2">

                                            <h5>${item.coupon_code ?? 'No Code'}</h5>

                                            ${badge}

                                            <p class="mt-2">
                                                Value : ${item.value}
                                            </p>

                                            <div class="d-flex card-footer justify-content-between mt-3">

                                                <button class="btn btn-sm btn-info editReward"
                                                    data-id="${item.id}">
                                                    Edit
                                                </button>

                                                <button class="btn btn-sm btn-danger deleteReward"
                                                    data-id="${item.id}">
                                                    Delete
                                                </button>

                                                <button class="btn btn-sm  ${item.status == true ? 'btn-success' : "btn-danger" } toggleStatus"
                                                    data-id="${item.id}">
                                                    ${item.status == true ? 'Active' : "Hidden" }
                                                </button>

                                            </div>

                                        </div>

                                    </div>

                                </div>
                                `;

                        });

                        $('#rewardContainer').html(html);

                    }

                }

            });

        }

        $(document).on('click', '.editReward', function() {

            let id = $(this).data('id');

            $.ajax({

                url: "{{ route('api.rewards.edit') }}",
                method: "GET",
                data: {
                    id: id,
                    _token: "{{ csrf_token() }}"
                },

                success: function(res) {

                    if (res.status) {

                        let data = res.data;

                        $('#reward_id').val(data.id);
                        $('[name="category"]').val(data.category);
                        $('[name="coupon_code"]').val(data.coupon_code);
                        $('[name="title"]').val(data.title);
                        $('[name="value"]').val(data.value);
                        $('[name="type"]').val(data.type);
                        $('[name="min_order_amount"]').val(data.min_order_amount);
                        $('[name="max_discount"]').val(data.max_discount);
                        $('[name="usage_limit"]').val(data.usage_limit);
                        $('[name="points_required"]').val(data.points_required);
                        $('[name="start_date"]').val(data.start_date);
                        $('[name="expiry_date"]').val(data.expiry_date);

                        $('html, body').animate({
                            scrollTop: $("#rewardForm").offset().top
                        }, 500);

                    }

                }

            });

        });
        $(document).on('submit', '#rewardForm', function(e) {

            e.preventDefault();

            let currentForm = this;
            let formData = new FormData(currentForm);

            $.ajax({
                url: "{{ route('api.rewards.store') }}",
                method: "POST",
                data: formData,
                contentType: false,
                processData: false,

                success: function(res) {

                    if (res.status) {


                        $('#rewardForm')[0].reset();
                        $('#reward_id').val('');

                        fetchRewards();

                        alert(res.message);

                    } else {

                        alert(res.message);

                    }

                },

                error: function(xhr) {

                    console.log('Error Found:', xhr.responseText);

                }

            });

        });


        $(document).on('click', '.deleteReward', function() {

            let id = $(this).data('id');

            if (confirm("Delete this reward?")) {

                $.ajax({

                    url: "{{ route('api.rewards.delete') }}",
                    method: "POST",
                    data: {
                        id: id,
                        _token: "{{ csrf_token() }}",
                        _method:'DELETE'
                    },

                    success: function(res) {

                        alert(res.message);

                        fetchRewards();

                    }

                });

            }

        });

        $(document).on('click', '.toggleStatus', function() {

            let id = $(this).data('id');

            $.ajax({

                url: "{{ route('api.rewards.toggle') }}",
                method: "POST",
                data: {
                    id: id,
                    _token: "{{ csrf_token() }}",
                      _method:'PUT'
                },

                success: function() {

                    fetchRewards();

                }

            });

        });
    </script>
@endpush
