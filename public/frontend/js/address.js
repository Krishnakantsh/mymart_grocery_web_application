$(document).ready(function () {
    // 🔹 Initialize
    loadAddresses(); // Checkout addresses
    loadAddressList(); // My account / saved addresses

    // ======================================================
    // 🔹 Store / Update Address
    // ======================================================
    $(".addressForm").on("submit", function (e) {
        e.preventDefault();

        let formData = new FormData(this);
        let addressId = $("#address_id").val();

        let url = addressId
            ? `${window.routes.addresses.update}/${addressId}`
            : window.routes.addresses.store;

        if (addressId) {
            formData.append("_method", "PUT");
        }

        $.ajax({
            url: url,
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                if (res.success) {
                    Swal.fire({
                        icon: "success",
                        title: res.message,
                        toast: true,
                        position: "top-end",
                        showConfirmButton: false,
                        timer: 2000,
                    });

                    // Reset form
                    $(".addressForm")[0].reset();
                    $("#address_id").val("");

                    // Refresh lists
                    loadAddresses();
                    loadAddressList();
                }
            },
            error: function (xhr) {
                let msg = xhr.responseJSON?.message || "Something went wrong!";
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: msg,
                    toast: true,
                    position: "top-end",
                    showConfirmButton: false,
                    timer: 3000,
                });
            },
        });
    });

    // ======================================================
    // 🔹 Delete Address
    // ======================================================
    $(document).on("click", ".deleteAddress", function () {
        let id = $(this).data("id");

        $.ajax({
            url: `${window.routes.addresses.delete}/${id}`,
            method: "DELETE",
            data: { _token: window.csrf_token },
            success: function (res) {
                if (res.success) {
                    Swal.fire({
                        icon: "success",
                        title: res.message,
                        toast: true,
                        position: "top-end",
                        showConfirmButton: false,
                        timer: 2000,
                    });

                    loadAddresses();
                    loadAddressList();
                }
            },
        });
    });

    // ======================================================
    // 🔹 Edit Address (Fill Form)
    // ======================================================
    $(document).on("click", ".editAddress", function () {
        let id = $(this).data("id");

        $.get(`${window.routes.addresses.show}/${id}`, function (res) {
            if (res.success) {
                let address = res.data;

                $("#address_id").val(address.id);
                $(`input[name="type"][value="${address.type}"]`).prop(
                    "checked",
                    true
                );

                $("#address_line1").val(address.address_line1);
                $("#address_line2").val(address.address_line2);
                $("#city").val(address.city);
                $("#state").val(address.state);
                $("#pincode").val(address.pincode);
                $("#landmark").val(address.landmark);
                $("#country").val(address.country);
            }
        });
    });

    // ======================================================
    // 🔹 Fetch All Addresses (My Account Page)
    // ======================================================
    function loadAddressList() {
        $.ajax({
            url: window.routes.addresses.getAll,
            method: "GET",
            success: function (res) {
                if (res.success) {
                    let html = "";
                    $.each(res.data, function (index, address) {
                        html += `
                            <div class="d-flex align-items-center mb-3 gap-2">
                                <div class="address-icon1"><i class="uil uil-map-marker"></i></div>
                                <h4>${address.type}</h4>
                            </div>
                            <div class="address-dt-all mb-3">
                                <p><strong>Address Line 1:</strong> ${address.address_line1}</p>
                                <p><strong>Address Line 2:</strong> ${address.address_line2}</p>
                                <p><strong>City:</strong> ${address.city}</p>
                                <p><strong>State:</strong> ${address.state}</p>
                                <p><strong>Landmark:</strong> ${address.landmark}</p>
                                <p><strong>Pincode:</strong> ${address.pincode}</p>
                                <p><strong>Country:</strong> ${address.country}</p>
                                <ul class="action-btns">
                                    <li>
                                        <a href="javascript:void(0)" data-bs-toggle="modal"
                                           data-bs-target="#address_model"
                                           class="action-btn editAddress"
                                           data-id="${address.id}">
                                           <i class="uil uil-edit"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0)" class="action-btn deleteAddress" data-id="${address.id}">
                                            <i class="uil uil-trash-alt"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>`;
                    });
                    $("#address-item").html(html);
                }
            },
        });
    }

    // ======================================================
    // 🔹 Fetch Checkout Addresses
    // ======================================================

    function loadAddresses() {
        $.ajax({
            url: window.routes.addresses.getAll,
            type: "GET",
            success: function (res) {
                if (res.success) {
                    let html = "";
                    res.data.forEach((address, index) => {
                        html += `
                            <div class="col-md-12 mb-3">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="row">
                                            <div class="col-4">
                                                <input type="radio" name="address" value="${
                                                    address.id
                                                }" ${
                            index === 0 ? "checked" : ""
                        }>
                                             
                                                <a href="javascript:void(0)" class="action-btn deleteAddress" data-id="${
                                                    address.id
                                                }">
                                                    <i class="uil uil-trash-alt"></i>
                                                </a>
                                            </div>
                                            <div class="col-8 text-end">
                                                <h6 class="card-title text-primary ">Address ${
                                                    index + 1
                                                } | Address Type: ${
                            address.type || "N/A"
                        } </h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                       <p > <strong> Address  Line 1:</strong> ${
                                           address.address_line1
                                       } </p>
                                       <p> <strong> Address  Line 2:</strong> ${
                                           address.address_line2 || "N/A"
                                       } </p>
                                       <p> <strong> Landmark:</strong> ${
                                           address.landmark || "N/A"
                                       } </p>
                                       <p> <strong> City:</strong> ${
                                           address.city
                                       } </p>
                                       <p> <strong> State:</strong> ${
                                           address.state
                                       } </p>
                                       <p> <strong> Country:</strong> ${
                                           address.country
                                       } </p>
                                       <p> <strong> Pincode:</strong> ${
                                           address.pincode
                                       } </p>
                                    </div>
                                </div>
                            </div>`;
                    });

                    $("#checkout-address").html(html);
                }
            },
            error: function (xhr) {
                if (xhr.status === 401 && xhr.responseJSON.redirect) {
                    window.location.href = xhr.responseJSON.redirect;
                }
            },
        });
    }
});
