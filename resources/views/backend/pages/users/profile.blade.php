@extends('backend.layout.main')

@section('title', 'User Details')

@section('content')

<div class="page-wrapper">
    <div class="content">

        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title">User Profile</h3>
                </div>
                <div class="col-auto">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back to Users
                    </a>
                </div>
            </div>
        </div>

        <!-- TOP USER CARD -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="me-4">
                    <img src="{{ $user->image ?? 'https://i.pinimg.com/1200x/18/3d/ec/183dec342cc50a956ce8e5194b9a4f90.jpg' }}" 
                         class="rounded-circle border" width="120" height="120" alt="User Image">
                </div>

                <div>
                    <h4 class="mb-1">{{ $user->name ?? '' }}</h4>
                    <p class="mb-1"><strong>Email:</strong> {{ $user->email ?? ''}}</p>
                    <p class="mb-1"><strong>Phone:</strong> {{ $user->phone ?? 'N/A' }}</p>
                    @if (isset($user))
                         <p class="mb-0"><strong>Status:</strong>
                        <span class="badge {{ $user->status ? 'bg-success' : 'bg-danger' }}">
                            {{ $user->status ? 'Active' : 'Blocked' }}
                        </span>
                    </p>
                        
                    @endif
               
                </div>
            </div>
        </div>

        <!-- WISHLIST + CART ROW -->
        <div class="row">
            <!-- Wishlist -->
            <div class="col-md-6">
                <div class="card shadow-sm mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Wishlist Items</h5>
                        <button class="btn btn-sm btn-primary" onclick="sendWishlistEmail({{ $user->id ?? '' }})">
                            <i class="fas fa-envelope"></i> Send Email
                        </button>
                    </div>
                    <div class="card-body">
                        @if( isset($user) &&    $user->wishlist->count() > 0)
                            <ul class="list-group">
                                @foreach($user->wishlist as $item)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span>{{ $item->product->name }}</span>
                                        <span>₹{{ $item->product->price }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted mb-0">No items in wishlist.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Cart -->
            <div class="col-md-6">
                <div class="card shadow-sm mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Current Cart</h5>
                        <button class="btn btn-sm btn-primary" onclick="sendCartEmail({{ $user->id }})">
                            <i class="fas fa-envelope"></i> Send Email
                        </button>
                    </div>
                    <div class="card-body">
                        @if($user->cartItems && $user->cartItems->count() > 0)
                            <ul class="list-group">
                                @foreach($user->cartItems as $item)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span>{{ $item->product->name }}</span>
                                        <span>₹{{ $item->product->price }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted mb-0">No items in cart.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- ORDER HISTORY -->
        <div class="card  shadow-sm mb-4">
            <div class="card-header">
                <h5 class="mb-0">Order History</h5>
            </div>
            <div class="card-body table-responsive">
                @if($user->orders->count() > 0)
                    @foreach($user->orders as $order)
                        <div class=" border border-primary rounded p-3 mb-3">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="mb-1">Order #{{ $order->order_number }}</h6>
                                    <p class="mb-1"><strong>Date:</strong> {{ $order->created_at->format('d M Y') }}</p>
                                    <p class="mb-1"><strong>Payment Method:</strong> {{ $order->payment_method }}</p>
                                    <p class="mb-1"><strong>Payment Status:</strong> {{ $order->payment_status }}</p>
                                    <p class="mb-0"><strong>Status:</strong> 
                                        <span class="badge bg-info">{{ $order->order_status }}</span>
                                    </p>
                                </div>
                                <div  >
                                    <h6 class="text-end mb-1">Total Amount:  ₹{{ $order->total_amount }}</h6>
                                    <h6 class="text-end mb-1">Delivery Charge: ₹{{ $order->delivery_charge }}.00</h6>
                                    <h6 class="text-end mb-1">Cod Charge: ₹{{ $order->cod_charge }}.00</h6>
                            
                                    <h6 class="text-end mb-0">Final Amount: ₹{{ $order->final_amount }}</h6>
                                </div>
                            </div>

                            <hr>
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Original Price</th>
                                        <th>Discount Price</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td>{{ $item->product->name }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>₹ {{ $item->price }}</td>
                                            <td>₹ {{ $item->discount_price }}</td>
                                            <td>₹{{ $item->discount_price * $item->quantity }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted mb-0">No orders found for this user.</p>
                @endif
            </div>
        </div>
    </div>
</div>

    




@endsection


@push('scripts')
<script>
    // Email sending for Wishlist
    function sendWishlistEmail(userId) {
        if(!confirm("Send wishlist details to user?")) return;
        $.ajax({
            url: `/admin/users/${userId}/send-wishlist-email`,
            type: "POST",
            data: { _token: '{{ csrf_token() }}' },
            success: function(res) {
                alert(res.message || 'Wishlist email sent successfully!');
            },
            error: function(err) {
                alert('Error sending email.');
            }
        });
    }

    // Email sending for Cart
    function sendCartEmail(userId) {
        if(!confirm("Send cart details to user?")) return;
        $.ajax({
            url: `/admin/users/${userId}/send-cart-email`,
            type: "POST",
            data: { _token: '{{ csrf_token() }}' },
            success: function(res) {
                alert(res.message || 'Cart email sent successfully!');
            },
            error: function(err) {
                alert('Error sending email.');
            }
        });
    }
</script>
@endpush
