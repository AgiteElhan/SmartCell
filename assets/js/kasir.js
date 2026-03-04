$(document).ready(function() {

    $(".select2").select2();

    let cart = [];

    function renderCart() {
        let container = $("#cartItems");
        container.html("");

        if (cart.length === 0) {
            $("#emptyCart").show();
            $("#cartCount").text(0);
            updateTotal();
            $("#btnSubmit").prop("disabled", true);
            return;
        }

        $("#emptyCart").hide();
        $("#btnSubmit").prop("disabled", false);
        $("#cartCount").text(cart.length);

        cart.forEach((item, index) => {
            let template = $("#cartItemTemplate").html();
            let el = $(template);

            el.find(".item-name").text(item.nama);
            el.find(".item-price").text("Rp " + format(item.harga));
            el.find(".item-qty").text(item.qty);
            el.find(".item-subtotal").text("Rp " + format(item.harga * item.qty));

            el.find(".item-imei").val(item.imei || "");

            el.find(".input-id-produk").val(item.id);
            el.find(".input-qty").val(item.qty);
            el.find(".input-harga").val(item.harga);
            el.find(".input-imei").val(item.imei || "");
            el.find(".input-subtotal").val(item.qty * item.harga);

            // tombol +
            el.find(".btn-increase").click(() => {
                item.qty++;
                renderCart();
            });

            // tombol -
            el.find(".btn-decrease").click(() => {
                if (item.qty > 1) {
                    item.qty--;
                } else {
                    cart.splice(index, 1);
                }
                renderCart();
            });

            // tombol hapus
            el.find(".btn-remove").click(() => {
                cart.splice(index, 1);
                renderCart();
            });

            // input imei
            el.find(".item-imei").keyup(function () {
                item.imei = $(this).val();
                el.find(".input-imei").val(item.imei);
            });

            container.append(el);
        });

        updateTotal();
    }

    // Add Product Click
    $(".btn-add-product").click(function() {
        let card = $(this).closest(".product-card");

        let id = card.data("id");
        let nama = card.data("nama");
        let harga = parseInt(card.data("harga"));
        let stok = parseInt(card.data("stok"));

        // cek stok
        let existing = cart.find(p => p.id === id);
        if (existing) {
            if (existing.qty >= stok) {
                alert("Stok tidak cukup!");
                return;
            }
            existing.qty++;
        } else {
            cart.push({
                id: id,
                nama: nama,
                harga: harga,
                qty: 1,
                imei: ""
            });
        }

        renderCart();
    });

    // Format number to Rupiah
    function format(num) {
        return num.toLocaleString("id-ID");
    }

    // Update subtotal & total
    function updateTotal() {
        let subtotal = cart.reduce((a, b) => a + (b.harga * b.qty), 0);
        let diskon = parseInt($("#diskon").val()) || 0;

        let total = subtotal - diskon;

        $("#displaySubtotal").text("Rp " + format(subtotal));
        $("#displayTotal").text("Rp " + format(total));

        $("#total").val(subtotal);
        $("#bayar").val(total);
    }

    $("#diskon").keyup(updateTotal);

});
