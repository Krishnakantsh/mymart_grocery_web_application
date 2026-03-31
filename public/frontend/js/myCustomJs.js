$(document).ready(function () {
    // Place this once in your JS (before any AJAX calls)
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
    //     fetch all cart items
    fetchCartItems();
    function fetchCartItems() {
        $.ajax({
            url: "/cart/items",
            method: "GET",
            success: function (res) {
                if (res.success) {
                    let items = res.items;
                    let itemCount = items.length;

                    // 🔹 Update header count
                    $("#cart-count").text(itemCount);
                    $("#cart-item-count").text(`(${itemCount} Items)`);

                    // 🔹 Render items
                    let html = "";
                    let total = 0;

                    items.forEach((item) => {
                        let price =
                            item.product.discount_price ?? item.product.price;
                        let oldPrice = item.product.discount_price
                            ? `<span>${item.product.price}</span>`
                            : "";
                        total += price * item.quantity;

                        html += `
                        <div class="cart-item">
                            <div class="cart-product-img">
                                <img src="/${item.product.image}" alt="">
                                ${
                                    item.product.discount_price
                                        ? `<div class="offer-badge">Offer</div>`
                                        : ""
                                }
                            </div>
                            <div class="cart-text">
                                <h4>${item.product.name}</h4>
                                <div class="qty-group">
                                    <div class="quantity buttons_added">
                                        <input type="button" value="-" class="minus minus-btn">
                                        <input type="number" step="1" name="quantity" value="${
                                            item.quantity
                                        }" class="input-text qty text">
                                        <input type="button" value="+" class="plus plus-btn">
                                    </div>
                                    <div class="cart-item-price">₹${price} ${oldPrice}</div>
                                </div>
                                <button type="button" class="cart-close-btn remove-item" data-id="${
                                    item.id
                                }">
                                    <i class="uil uil-multiply"></i>
                                </button>
                            </div>
                        </div>
                    `;
                    });

                    $("#cart-items").html(html);

                    // 🔹 Summary & Footer
                    $("#cart-summary").html(`
                    <div class="cart-total-dil">
                        <h4>Gambo Super Market</h4>
                        <span>₹${total}</span>
                    </div>
                    <div class="cart-total-dil pt-2">
                        <h4>Delivery Charges</h4>
                        <span>₹50</span>
                    </div>
                `);

                    $("#total-card-amount").text(`
                    ₹${total + 50}
                `);
                }
            },
        });
    }

    // Add to Cart

    $(document).on("click", ".add-to-cart", function () {
        let button = $(this);
        let productId = button.data("id");

        // let quantity = button
        //     .closest(".qty-cart")
        //     .find("input[name=quantity]")
        //     .val();

        $.ajax({
            url: "/cart/add",
            method: "POST",
            data: {
                product_id: productId,
                _token: $('meta[name="csrf-token"]').attr("content"),
            },

            success: function (res) {
                if (res.success) {
                    button.html('<i class="fa fa-check text-success"></i>');
                    setTimeout(() => {
                        button.html(
                            '<i class="uil uil-shopping-cart-alt"></i>'
                        );
                    }, 2000);

                    fetchCartItems();

                    fetchTotalCartItems();

                    removeFromWishlist(productId);
                }
            },
            error: function (xhr) {
                if (xhr.status === 401) {
                    let res = xhr.responseJSON;
                    if (res.redirect) {
                        window.location.href = res.redirect;
                    }
                }
            },
        });
    });

    //  remove item from cart

    $(document).on("click", ".remove-item", function () {
        let id = $(this).data("id");

        $.ajax({
            url: "/cart/remove/" + id,
            method: "DELETE",
            data: {
                _token: $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (res) {
                if (res.success) {
                    fetchCartItems();
                    fetchTotalCartItems();
                    fetchAllCartItems();
                }
            },
        });
    });

    //  fetch all categories

    function fetchCategories() {
        $.ajax({
            url: "/categories/all",
            method: "GET",
            success: function (res) {
                if (res.status) {
                    let categories = res.categories;
                    let container = document.querySelector(".home-categories");
                    let row = "";

                    categories.forEach((category) => {
                        row += `
                        <div class="item">
                            <a href="/shop/${category.id}" class="category-item">
                               
                                <h4>${category.name}</h4>
                            </a>
                        </div>
                    `;
                    });

                    container.innerHTML = row;

                    // पहले destroy करो अगर पहले से carousel बना हुआ है
                    let $slider = $(".cate-slider");
                    if ($slider.hasClass("owl-loaded")) {
                        $slider.trigger("destroy.owl.carousel");
                        $slider.html(row);
                    }

                    // अब दोबारा init करो
                    $slider.owlCarousel({
                        loop: true,
                        margin: 15,
                        nav: true,
                        dots: false,
                        navText: [
                            "<i class='uil uil-angle-left'></i>",
                            "<i class='uil uil-angle-right'></i>",
                        ],
                        responsive: {
                            0: { items: 2 },
                            600: { items: 2 },
                            1000: { items: 4 },
                            1200: { items: 6 },
                            1400: { items: 6 },
                        },
                    });
                }
            },
        });
    }

    fetchCategories();

    function fetchCategoriesSidebar() {
        $.ajax({
            url: "/categories/all",
            method: "GET",
            success: function (res) {
                if (res.status) {
                    let categories = res.categories;
                    let container = document.getElementById("category-list");
                    let filterContainer =
                        document.getElementById("filterCategory");

                    let html = "";
                    let filterCatgeories = "";

                    categories.forEach((category) => {
                        filterCatgeories += `
                        <li>
                            <input type="radio" 
                                   id="cat_${category.id}"
                                   class="filterCategoryInner"
                                   data-id="${category.id}"
                                   name="category_id"
                            >
                            <label for="cat_${category.id}">${category.name}</label>
                        </li>
                    `;

                        html += `
                        <li>
                            <a href="/shop/${category.id}" class="single-cat-item d-flex align-items-center justify-content-start w-auto p-2">
                                <i class="fa-brands fa-affiliatetheme me-3"></i>
                                <div class="text text-nowrap">${category.name}</div>
                            </a>
                        </li>
                    `;
                    });

                    container.innerHTML = html;
                    filterContainer.innerHTML = filterCatgeories;
                }
            },
        });
    }

    fetchCategoriesSidebar();

    // Quantity +/-
    $(document).on("click", ".plus-btn, .minus-btn", function () {
        let input = $(this).siblings("input[name=quantity]");
        let newQty = parseInt(input.val());

        if ($(this).hasClass("plus-btn")) {
            newQty++;
        } else {
            if (newQty > 1) newQty--;
        }

        input.val(newQty);

        let id = $(this).closest(".cart-item").find(".remove-item").data("id");

        $.ajax({
            url: "/cart/update/" + id,
            method: "POST",
            data: {
                quantity: newQty,
                _token: $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (res) {
                if (res.success) {
                    fetchCartItems();
                    fetchAllCartItems();
                }
            },
        });
    });

    //  total items fetch
    function fetchTotalCartItems() {
        $.ajax({
            url: "/cart/items/count",
            method: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (res) {
                if (res.success) {
                    let totalItems = res.count;
                    $(".total_cart_items").text(totalItems);
                }
            },
        });
    }
    fetchTotalCartItems();

    function removeFromWishlist(productId) {
        $.ajax({
            url: "/wishlist/remove",
            method: "DELETE",
            data: {
                product_id: productId,
                _token: $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (res) {
                if (res.success) {
                    // 🔹 UI update
                    $(`[data-id='${productId}'].like-icon`).html(
                        '<i class="fa fa-heart-o"></i>'
                    );
                    fetchWishlistItems(); // refresh list
                }
            },
            error: function (xhr) {
                if (xhr.status === 401) {
                    let res = xhr.responseJSON;
                    if (res.redirect) {
                        window.location.href = res.redirect;
                    }
                }
            },
        });
    }

    //  fetch withlist items
    function fetchWishlistItems() {
        $.ajax({
            url: "/wishlist/items",
            method: "GET",
            success: function (res) {
                if (res.success) {
                    let items = res.items;
                    let itemCount = items.length;

                    // 🔹 Update header count
                    $(".total_wishlist_items").text(itemCount);
                    // $("#wishlist-item-count").text(`(${itemCount} Items)`);

                    // 🔹 Render items
                    let html = "";

                    items.forEach((item) => {
                        html += `

                           <div class="cart-item">
                                                <div class="cart-product-img">
                                                    <img src="/${
                                                        item.product.image
                                                    }"
                                                        alt="">
                                                    <div class="offer-badge">${Math.round(
                                                        ((item.product.price -
                                                            item.product
                                                                .discount_price) *
                                                            100) /
                                                            item.product.price
                                                    )}% OFF</div>
                                                </div>
                                                <div class="cart-text">
                                                    <h4>${
                                                        item.product.name
                                                    }</h4>
                                                    <div class="cart-item-price">₹${
                                                        item.product
                                                            .discount_price
                                                    } <span>₹${
                            item.product.price
                        }</span></div>
                                                    <button type="button" class="cart-close-btn "   data-id="${
                                                        item.product.id
                                                    }"     ><i
                                                            class="uil uil-trash-alt"></i></button>

                                                    <button class="add-to-cart  border-0 bg-transparent wishlist-cart"  data-id="${
                                                        item.product.id
                                                    }"  >
                                                        <i class="uil uil-shopping-cart-alt"></i>
                                                    </button>
                                                    <button class="btn btn-sm rounded text-white  border-0 wish-list-buy" style="background: #8AA624;" >
                                                        <i class="uil uil-shopping-cart-alt">Buy Now</i>
                                                    </button>
                                                </div>
                                            </div>

                    `;
                    });

                    $("#wishlist-items-container").html(html);
                }
            },
        });
    }

    fetchWishlistItems();

    //  add to withlist
    $(document).on("click", ".like-icon", function (e) {
        e.preventDefault();
        e.stopPropagation();
        let productId = $(this).data("id");
        let span = $(this);
        $.ajax({
            url: "/wishlist/add",
            method: "POST",
            data: {
                product_id: productId,
                _token: $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (res) {
                if (res.success) {
                    span.html('<i class="fa fa-heart text-danger"></i>');
                    setTimeout(() => {
                        span.html('<i class="fa fa-heart"></i>');
                    }, 2000);
                    fetchWishlistItems();
                }
            },
            error: function (xhr) {
                if (xhr.status === 401) {
                    let res = xhr.responseJSON;
                    if (res.redirect) {
                        window.location.href = res.redirect;
                    }
                }
            },
        });
    });

    // remove from withlist
    $(document).on("click", ".cart-close-btn", function () {
        let productId = $(this).data("id");
        let button = $(this);
        $.ajax({
            url: "/wishlist/remove",
            method: "DELETE",
            data: {
                product_id: productId,
                _token: $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (res) {
                if (res.success) {
                    button.html('<i class="fa fa-heart-o text-danger"></i>');
                    setTimeout(() => {
                        button.html('<i class="fa fa-heart-o"></i>');
                    }, 2000);
                    fetchWishlistItems();
                }
            },
            error: function (xhr) {
                if (xhr.status === 401) {
                    let res = xhr.responseJSON;
                    if (res.redirect) {
                        window.location.href = res.redirect;
                    }
                }
            },
        });
    });

    //  checkout page items fetch

    fetchAllCartItems();

    function fetchAllCartItems() {
        $.ajax({
            url: window.routes.checkout.getCartItems,
            type: "GET",
            dataType: "json",
            success: function (response) {
                $(".right-cart-dt-body").html("");

                $.each(response.cartItems, function (index, item) {
                    let item_html = `

                        <div class="cart-item border_radius">
                                    <div class="cart-product-img">
                                        <img src="/${item.image}" alt="">
                                        <div class="offer-badge">${Math.floor(
                                            ((item.price -
                                                item.discount_price) *
                                                100) /
                                                item.price
                                        )}% OFF</div>
                                    </div>
                                    <div class="cart-text">
                                        <h4>${item.name || ""}</h4>
                                        <div class="cart-item-price">₹${
                                            item.discount_price
                                        } <span>₹${item.price}</span></div> <br>
                                        <div class="cart-item-price">Quantity : ${
                                            item.quantity
                                        } units</div>
                                        
                                        <button type="button" class="cart-close-btn remove-item" data-id="${
                                            item.id
                                        }">
                                              <i class="uil uil-multiply"></i>
                                         </button>
                                    </div>
                                </div>
                    
                        `;
                    $(".right-cart-dt-body").append(item_html);
                });

                // update totals
                $("#checkout_subtotal").text("₹" + response.subtotal);
                $("#checkout_total_saving").text(
                    "₹" + (response.price_total - response.subtotal)
                );
                $("#checkout_delivery_charge").text(
                    "₹" + response.delivery_charge
                );
                $("#checkout_total_price").text("₹" + response.total);
            },
            error: function (xhr, status, error) {
                console.error("Error fetching cartItems:", error);
            },
        });
    }

    // Send OTP
    $("#otpSendForm").on("submit", function (e) {
        e.preventDefault();

        let formData = $(this).serialize(); // pura form serialize ho jayega

        $.ajax({
            url: window.routes.checkout.sendOtp,
            method: "POST",
            data: formData,
            success: function (res) {
                console.log(res);
                alert(res.message);
                if (res.success) {
                    $("#otp-verifaction").collapse("show");
                }
            },
            error: function (xhr) {
                console.log(xhr.responseText);
            },
        });
    });

    // Verify OTP
    $("#otpVerifyForm").on("submit", function (e) {
        e.preventDefault();

        let otp = "";
        $("input[name='number']").each(function () {
            otp += $(this).val();
        });

        $.ajax({
            url: window.routes.checkout.verifyOtp,
            type: "POST",
            data: {
                _token: window.csrf_token,
                otp: otp,
            },
            success: function (res) {
                if (res.success) {
                    $("#isVerified").text(`✅`);
                } else {
                    $("#isVerified").text(`❌`);
                }
            },
        });
    });

    //    OTP input auto move

    $(".code-alrt-inputs input").on("input", function () {
        let $this = $(this);

        if ($this.val().length === 1) {
            $this.closest("li").next("li").find("input").focus();
        }
    });

    // focus back on previous input on backspace

    $(".code-alrt-inputs input").on("keydown", function (e) {
        if (e.key === "Backspace" && $(this).val() === "") {
            $(this).closest("li").prev("li").find("input").focus();
        }
    });

    // only number allow in otp input

    $(".code-alrt-inputs input").on("input", function () {
        this.value = this.value.replace(/[^0-9]/g, "");
    });

    //   concept for when user select cash on delivery
    // When COD selected
    $("#cashondelivery1").on("change", function () {
        if ($(this).is(":checked")) {
            $.get(
                window.routes.checkout.getData,
                { _token: window.csrf_token },
                function (res) {
                    let codCharge = 30;

                    // Show COD div and update charge
                    $(".cod_charge_div").show();
                    $("#checkout_cod_charge").text(codCharge);

                    // Calculate new total
                    let total = res.subtotal + res.delivery_charge + codCharge;
                    $("#checkout_total_price").text(total);
                }
            );
        }
    });

    // When Online/Card selected
    $("#card1").on("change", function () {
        if ($(this).is(":checked")) {
            $.get(
                window.routes.checkout.getData,
                { _token: window.csrf_token },
                function (res) {
                    // Calculate new total
                    $(".cod_charge_div").hide();
                    let total = res.subtotal + res.delivery_charge;
                    $("#checkout_total_price").text(total);
                }
            );
        }
    });

    // place order process

    $(document).on("click", ".place-order-btn", function (e) {
        e.preventDefault();

        $(".lace-order-btn").text("Processing ... ");

        if ($("#isVerified").text().trim() !== "✅") {
            $("#isVerified").text(
                "Please verify your account before placing order"
            );
            return;
        }

        let selectedAddressId = $("input[name='address']:checked").val();
        console.log("Selected Address ID:", selectedAddressId);

        let paymentMethod = $("input[name='paymentmethod']:checked").val();
        console.log("Selected Payment Method:", paymentMethod);

        $.ajax({
            url: window.routes.checkout.placeOrder,
            method: "POST",
            data: {
                _token: window.csrf_token,
                address_id: selectedAddressId,
                payment_method: paymentMethod,
            },
            success: function (res) {
                if (!res.success) {
                    alert("This is error message : ", res.message);
                    return;
                }

                if (paymentMethod === "cod" || paymentMethod === "wallet") {
                    window.location.href = "/user/orders";

                    return;
                }

                // Razorpay → Open Checkout
                if (paymentMethod === "razorpay" && res.razorpay_order_id) {
                    var options = {
                        key: res.razorpay_key,
                        amount: res.amount,
                        currency: res.currency,
                        name: "MyMart Pvt. Ltd.",
                        description: "Grocery Order Payment",
                        order_id: res.razorpay_order_id,
                        handler: function (response) {
                            if (!response.razorpay_payment_id) {
                                alert("Payment failed. Please try again.");
                                return;
                            }

                            $.ajax({
                                url: window.routes.checkout.verifyPayment,
                                type: "POST",
                                data: {
                                    _token: window.csrf_token,
                                    order_id: res.order_id,
                                    razorpay_payment_id:
                                        response.razorpay_payment_id,
                                    razorpay_order_id:
                                        response.razorpay_order_id,
                                    razorpay_signature:
                                        response.razorpay_signature,
                                },
                                success: function (verifyRes) {
                                    if (verifyRes.success) {
                                        toastr.success(
                                            "✅ Payment successful!"
                                        );
                                        window.location.href = "/user/orders";
                                    } else {
                                        toastr.error(
                                            "❌ Payment failed: " +
                                                verifyRes.message
                                        );
                                    }
                                },
                                error: function (xhr) {
                                    console.error(xhr.responseText);
                                    toastr.error(
                                        "❌ Something went wrong during verification.: "
                                    );
                                },
                            });
                        },
                        theme: {
                            color: "#3399cc",
                        },
                    };

                    var rzp1 = new Razorpay(options);
                    rzp1.open();
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);

                toastr.error("❌  Something went wrong while placing order.");
            },
        });
    });

    // Fetch all orders
    fetchAllOrders();

    function fetchAllOrders() {
        let orderData = "";

        $.ajax({
            url: window.routes.orders.all,
            method: "GET",
            data: {
                _token: window.csrf_token,
            },
            success: function (res) {
                if (res.success) {
                    $.each(res.orders, function (index, order) {
                        let itemsHtml = "";

                        // 🔹 Order tracker logic
                        let trackerLogic = () => {
                            const steps = [
                                "pending",
                                "confirmed",
                                "shipped",
                                "delivered",
                            ];
                            const currentIndex = steps.indexOf(
                                order.order_status?.toLowerCase().trim()
                            );

                            return steps
                                .map((step, index) => {
                                    let stepClass = "";

                                    if (index < currentIndex) {
                                        stepClass = "complete"; // ✅ Past steps
                                    } else if (index === currentIndex) {
                                        stepClass = "active"; // 🔵 Current step
                                    } else {
                                        stepClass = "disabled"; // 🚫 Future steps
                                    }

                                    const stepName =
                                        step.charAt(0).toUpperCase() +
                                        step.slice(1);

                                    return `
                                    <div class="bs-wizard-step ${stepClass}">
                                        <div class="text-center bs-wizard-stepnum">${stepName}</div>
                                        <div class="progress"><div class="progress-bar"></div></div>
                                        <a href="#" class="bs-wizard-dot"></a>
                                    </div>
                                `;
                                })
                                .join("");
                        };

                        //  delivery date
                        function formatDate(dateString) {
                            if (!dateString) return "N/A";

                            const date = new Date(dateString);
                            return date.toLocaleDateString("en-GB", {
                                day: "2-digit",
                                month: "long", // March, April, etc.
                                year: "numeric",
                                hour: "2-digit",
                                minute: "2-digit",
                                second: "2-digit",
                                hour12: true,
                            });
                        }

                        // 🔹 Loop through order items
                        $.each(order.items, function (i, item) {
                            itemsHtml += `
                            <div class="col-md-6 py-2">
                                <div class="card">
                                    <ul class="order-dtsll">
                                        <li>
                                            <div class="order-dt-img">
                                                <img src="/${
                                                    item.product.image
                                                }" alt="">
                                            </div>
                                        </li>
                                        <li>
                                            <div class="order-dt47">
                                                <h4>${
                                                    item.product.name ??
                                                    "Unknown Item"
                                                }</h4>
                                                <p>Qty: ${
                                                    item.quantity ?? 1
                                                }</p>
                                                <p>
                                                    Subtotal : ${
                                                        item.quantity
                                                    } Units × ₹${
                                item.product.discount_price
                            } 
                                                    = ₹${
                                                        item.quantity *
                                                        item.product
                                                            .discount_price
                                                    }
                                                </p>
                                                <div class="cart-item-price">
                                                    ₹${
                                                        item.product
                                                            .discount_price
                                                    } 
                                                    <span>₹${
                                                        item.product.price
                                                    }</span>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        `;
                        });

                        // 🔹 Single order block
                        orderData += `
                        <div class="pdpt-bg">
                            <div class="pdpt-title">
                            <h6>
                               Order #${
                                   order.id
                               } | Estimate Delivery: ${formatDate(
                            order.created_at
                        )}  
                            </h6>
                            </div>
                            <div class="order-body10">
                                <div class="row">
                                    ${itemsHtml}
                                </div>

                                <div class="total-dt">
                                    <div class="total-checkout-group">
                                        <div class="cart-total-dil pt-3">
                                            <h4>Payment Status </h4>
                                            <span>${
                                                order.payment_status === "paid"
                                                    ? "Already Paid"
                                                    : order.payment_status ===
                                                      "pending"
                                                    ? " Pending "
                                                    : "Failed" ?? 0
                                            }</span>
                                        </div>
                                        <div class="cart-total-dil pt-3">
                                            <h4>Payment Type </h4>
                                            <span>${
                                                order.payment_method == "cod"
                                                    ? "Cash On Delivery"
                                                    : "Online Transaction" ?? 0
                                            }</span>
                                        </div>
                                        <div class="cart-total-dil pt-3">
                                            <h4>Sub Total</h4>
                                            <span>₹${
                                                order.total_amount ?? 0
                                            }</span>
                                        </div>
                                        ${
                                            order.cod_charge > 0
                                                ? `
                                                <div class="cart-total-dil pt-3">
                                                    <h4>COD Charge </h4>
                                                    <span>
                                                        ₹${order.cod_charge}
                                                    </span>
                                                </div>`
                                                : ""
                                        }
                                        <div class="cart-total-dil pt-3">
                                            <h4>Delivery Charge</h4>
                                            <span>
                                                ${
                                                    order.delivery_charge == 0
                                                        ? "Free"
                                                        : "₹40.00"
                                                }
                                            </span>
                                        </div>
                                    </div>
                                  
                                    <div class="main-total-cart">
                                        <h2>Total</h2>
                                        <span>
                                            ₹${parseFloat(
                                                order.final_amount
                                            ).toFixed(2)}
                                        </span>
                                    </div>
                                </div>

                                <!-- ✅ Tracking -->
                                <div class="track-order">
                                    <h4>Track Order</h4>
                                    <div class="bs-wizard" style="border-bottom:0;">
                                        ${trackerLogic()}
                                    </div>
                                </div>

                                <!-- ✅ Other Info -->
                                <div class="call-bill">
                                    <div class="delivery-man">
                                        Delivery Boy - 
                                        <a href="#"><i class="uil uil-phone"></i> Call Us</a>
                                    </div>
                                    <div class="order-bill-slip">
                                        <a href="bill.html" class="bill-btn5 hover-btn">View Bill</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    });

                    $(".orderContainer").html(orderData);
                }
            },
        });
    }

    //  concept for customer enquiry form submission

    $("#enquiryForm").submit(function (e) {
        e.preventDefault();

        let formData = $(this).serialize();

        $.ajax({
            url: window.routes.enquiry.store,
            method: "POST",
            data: formData,
            success: function (response) {
                toastr.success("Your enquiry has been sent!");
            },
            error: function (xhr) {
                if (xhr.responseJSON?.errors) {
                    let messages = "";
                    $.each(xhr.responseJSON.errors, function (key, value) {
                        messages += value.join("<br>") + "<br>";
                    });
                    toastr.error(messages);
                } else {
                    toastr.error("Something went wrong.");
                }
            },
        });
    });

    //  new team member add
    $("#createteam").on("submit", function (e) {
        e.preventDefault();

        let formData = new formData(this);

        $.ajax({
            url: window.routes.team.create,
            method: postMessage,
            data: formData,
            success: function (res) {
                toastr.success(res.message);
            },
            error: function (xhr) {
                toastr.error;
            },
        });
    });

    //  product management start here get aal products

    fetchAllProducts();

    let filters = {
        search: "",
        category: "",
        sort: "",
        range: "",
        saving: "",
    };

    $("#productSearch").on("keyup", function () {
        filters.search = $(this).val().trim();
        applyFilters();
    });

    $(document).on("change", ".filterCategoryInner", function () {
        let id = $(this).data("id");
        filters.category = id;
        applyFilters();
    });

    $(document).on("change", ".filterPriceRange", function () {
        let value = $(this).val();
        console.log("range is ", value);
        filters.filterPriceRange = value;
        applyFilters();
    });
    
    $(document).on("change", ".filterPriceSaving", function () {
        let value = $(this).val();
        filters.filterPriceSaving = value;
        applyFilters();
    });

    // 🔹 Sort change
    $(".selectpicker").on("change", function () {
        filters.sort = $(this).val();
        applyFilters();
    });

    // 🔹 Common function
    function applyFilters() {
        fetchAllProducts(filters);
    }

    function fetchAllProducts(filters = {}) {
        $.ajax({
            url: window.routes.product.all,
            method: "GET",
            data: filters,
            success: function (res) {
                if (res.status) {
                    let products = res.products;
                    let productHtml = "";

                    if (products.length > 0) {
                        $.each(products, function (index, product) {
                            productHtml += `
                        
                          <div class="col-lg-2 col-md-6">
                                <div class="product-item mb-30">
                                    <a href="${window.routes.product.single_product.replace(
                                        ":id",
                                        product.id
                                    )}" class="product-img">
                                        <img src="${product.image}" alt="">
                                        <div class="product-absolute-options">
                                            <span
                                                class="offer-badge-1">${Math.round(
                                                    ((product.price -
                                                        product.discount_price) *
                                                        100) /
                                                        product.price
                                                )}%
                                                off</span>
                                        
                                            <span class="like-icon" title="Add to Wishlist"
                                                data-id="${product.id}"></span>
                                        </div>
                                    </a>
                                    <div class="product-text-dt">
                                        <p
                                            class=" ${
                                                product.stock_quantity > 0
                                                    ? "text-success"
                                                    : "text-danger"
                                            }     ">
                                             ${
                                                 product.stock_quantity > 0
                                                     ? "Available (In Stock)"
                                                     : "Out of Stock"
                                             }
                                        </p>
                                        <h4> <a href="${window.routes.product.single_product.replace(
                                            ":id",
                                            product.id
                                        )}" >${product.name || ""}</a> </h4>
                                        <div class="product-price">₹${
                                            product.discount_price || ""
                                        }
                                            <span>₹${
                                                product.price || ""
                                            }</span></div>
                                        <div class="qty-cart">

                                            <button class="cart-icon add-to-cart border-0 bg-transparent"
                                                data-id="${product.id}">
                                                <i class="uil uil-shopping-cart-alt"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        });
                    } else {
                        productHtml = `<div class="col-12 d-flex justify-content-center align-items-center border border-muted rounded pb-5" 
                        style="min-height:350px; text-align:center;"> 
                        <div>
                         <img src="frontend/images/cart-icon.png" style="height:350px; "/>
                       
                          <h4 style="margin-top:10px; color:#666;">No Product Found</h4> 
                          </div>
                           </div> 
                           `;
                    }

                    $("#product-list-container").html(productHtml);
                }
            },
        });
    }

    // for product details page more like this and top featured products fetch here

    fetchMoreLikedProducts();

    function fetchMoreLikedProducts() {
        $.ajax({
            url: window.routes.product.more_liked,
            method: "GET",
            data: {
                _token: window.csrf_token,
            },
            success: function (res) {
                if (res.status) {
                    let products = res.products;
                    let productHtml = "";

                    $.each(products, function (index, product) {
                        productHtml += `


                         <div class="cart-item border_radius">
                                    <a href="${window.routes.product.single_product.replace(
                                        ":id",
                                        product.id
                                    )}" class="cart-product-img">
                                        <img src="${window.baseurlnew}${
                            product.image
                        }" alt="">
								
										<div class="offer-badge">${Math.round(
                                            ((product.price -
                                                product.discount_price) *
                                                100) /
                                                product.price
                                        )}% OFF</div>
									</a>
									<div class="cart-text">
										<h4> <a href="${window.routes.product.single_product.replace(
                                            ":id",
                                            product.id
                                        )}" >${product.name || ""}</a> </h4>							
										<div class="qty-group">

                                              <button class="cart-icon add-to-cart border-0 bg-transparent"
                                                data-id="${product.id}">
                                                <i class="uil uil-shopping-cart-alt"></i>
                                            </button>   
                                             <span class="like-icon" title="Add to Wishlist"
                                                data-id="${product.id}"></span>
											
                                          <div class="cart-item-price">₹${
                                              product.discount_price || ""
                                          }
                                            <span>₹${
                                                product.price || ""
                                            }</span></div>

										
										</div>
									</div>
								</div>


                        `;
                    });

                    $("#more-liked-products-container").html(productHtml);
                }
            },
        });
    }

    fetchFeaturedProducts();

    function fetchFeaturedProducts() {
        $.ajax({
            url: window.routes.product.featured,
            method: "GET",
            data: {
                _token: window.csrf_token,
            },
            success: function (res) {
                if (res.status) {
                    let products = res.products;
                    let productHtml = "";

                    $.each(products, function (index, product) {
                        productHtml += `
                        
                          <div class="col-lg-3 col-md-6">
                                <div class="product-item mb-30">
                                    <a href="${window.routes.product.single_product.replace(
                                        ":id",
                                        product.id
                                    )}" class="product-img">
                                        <img src="${product.image}" alt="">
                                        <div class="product-absolute-options">
                                            <span
                                                class="offer-badge-1">${Math.round(
                                                    ((product.price -
                                                        product.discount_price) *
                                                        100) /
                                                        product.price
                                                )}%
                                                off</span>
                                        
                                            <span class="like-icon" title="Add to Wishlist"
                                                data-id="${product.id}"></span>
                                        </div>
                                    </a>
                                    <div class="product-text-dt">
                                        <p
                                            class=" ${
                                                product.stock_quantity > 0
                                                    ? "text-success"
                                                    : "text-danger"
                                            }     ">
                                             ${
                                                 product.stock_quantity > 0
                                                     ? "Available (In Stock)"
                                                     : "Out of Stock"
                                             }
                                        </p>
                                        <h4> <a href="${window.routes.product.single_product.replace(
                                            ":id",
                                            product.id
                                        )}" >${product.name || ""}</a> </h4>
                                        <div class="product-price">₹${
                                            product.discount_price || ""
                                        }
                                            <span>₹${
                                                product.price || ""
                                            }</span></div>
                                        <div class="qty-cart">

                                            <button class="cart-icon add-to-cart border-0 bg-transparent"
                                                data-id="${product.id}">
                                                <i class="uil uil-shopping-cart-alt"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });

                    $(".featured-products-container").html(productHtml);
                }
            },
        });
    }








});
