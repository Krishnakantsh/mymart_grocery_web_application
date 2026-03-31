$(document).ready(function () {
    fetchAllCartItems();

    function fetchAllCartItems() {
        $.ajax({
            url: window.routes.checkout.getCartItems,
            type: "GET",
            dataType: "json",
            success: function (response) {
                console.log("Response from checkout page:", response);

                $(".right-cart-dt-body").html("");

                $.each(response.cartItems, function (index, item) {
                    let item_html = `

                        <div class="cart-item border_radius">
                                    <div class="cart-product-img">
                                        <img src="/${item.image}" alt="">
                                        <div class="offer-badge">${Math.floor(((item.price - item.discount_price)*100)/item.price )}% OFF</div>
                                    </div>
                                    <div class="cart-text">
                                        <h4>${item.name || ''}</h4>
                                        <div class="cart-item-price">₹${item.discount_price} <span>₹${item.price}</span></div> <br>
                                        <div class="cart-item-price">Quantity : ${item.quantity} units</div>
                                        <button type="button" class="cart-close-btn"><i
                                                class="uil uil-multiply"></i></button>
                                    </div>
                                </div>
                    
                        `;
                    $(".right-cart-dt-body").append(item_html);
                });

               

                // update totals
                $("#checkout_subtotal").text("₹" + response.subtotal);
                $("#checkout_total_saving").text("₹" + (response.total - response.subtotal));
                $("#checkout_delivery_charge").text("₹" + response.delivery_charge);
                $("#checkout_total_price").text("₹" + response.total);
            },
            error: function (xhr, status, error) {
                console.error("Error fetching cartItems:", error);
            },
        });
    }
});
