<script>
    window.routes = {
        product: {
            more_liked: "{{ route('products.more_liked') }}",
            featured: "{{ route('products.featured') }}",
            single_product: "{{ route('single_product', ':id') }}",
            all: "{{ route('products.all') }}"
        },
        addresses: {
            getAll: "{{ route('addresses.getAll') }}",
            store: "{{ route('addresses.store') }}",
            update: "{{ url('/addresses') }}",
            delete: "{{ url('/addresses') }}",
            show: "{{ url('/addresses') }}"
        },
        checkout: {

            getCartItems: "{{ route('checkout.getCartItems') }}",
            getData: "{{ route('checkout.getData') }}",
            sendOtp: "{{ route('client.send.otp') }}",
            verifyOtp: "{{ route('client.verify.otp') }}",
            placeOrder: "{{ route('checkout.place.order') }}",
            verifyPayment: "{{ route('razorpay.verify') }}",
        },
        payment: {
            paymentSuccess: "{{ route('payment.success') }}",
            paymentFail: "{{ route('payment.fail') }}",
        },
        orders: {
            all: "{{ route('user.orders.all') }}",
        },
        enquiry: {
            store: "{{ route('client.enquiry.store') }}",
        },
        rewards: {
            store: "{{ route('api.rewards.store') }}",
        }

    };

    window.csrf_token = "{{ csrf_token() }}";
    window.baseurl = "{{ asset('') }}/";
    window.baseurlnew = "{{ asset('') }}";
</script>
