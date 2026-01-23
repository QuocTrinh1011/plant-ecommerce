<?php
session_start();
require './includes/conn.php';
require_once './includes/is_added_to_cart.php';  // Dùng require_once để tránh lỗi redeclare

/* KIỂM TRA ID */
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);

/* LẤY SẢN PHẨM THEO ID */
$sql = "SELECT * FROM products WHERE id = $id LIMIT 1";
$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "<h3 style='text-align:center'>Sản phẩm không tồn tại</h3>";
    exit();
}

$product = mysqli_fetch_assoc($result);
?>

<?php require './includes/head.php'; ?>

<!-- BREADCRUMB -->
<section class="breadcrumb breadcrumb_bg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="breadcrumb_iner">
                    <div class="breadcrumb_iner_item">
                        <h2><?php echo htmlspecialchars($product['title']); ?></h2>
                        <p>Home <span>-</span> Shop Single</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PRODUCT DETAIL -->
<div class="product_image_area section_padding">
    <div class="container">
        <div class="row s_product_inner justify-content-between">

            <!-- ẢNH -->
            <div class="col-lg-7 col-xl-7">
                <div class="product_slider_img">
                    <img 
                        src="img/product/<?php echo htmlspecialchars($product['image']); ?>" 
                        alt="<?php echo htmlspecialchars($product['title']); ?>" 
                        style="width:100%;max-width:500px; object-fit: contain;"
                    />
                </div>
            </div>

            <!-- THÔNG TIN -->
            <div class="col-lg-5 col-xl-4">
                <div class="s_product_text">
                    <h3><?php echo htmlspecialchars($product['title']); ?></h3>
                    <h2>Rs. <?php echo number_format($product['price'], 0, ',', '.'); ?></h2>

                    <ul class="list">
                        <li>
                            <a class="active" href="#">
                                <span>Category</span> : <?php echo htmlspecialchars($product['category']); ?>
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <span>Availability</span> : In Stock
                            </a>
                        </li>
                    </ul>

                    <p><?php echo nl2br(htmlspecialchars($product['desc'])); ?></p>

             <!-- PHẦN SỐ LƯỢNG + NÚT THÊM VÀO GIỎ HÀNG (luôn hiển thị, cùng một dòng) -->
<div class="card_area d-flex align-items-center mt-4 flex-nowrap">
    <!-- Bộ tăng/giảm số lượng (rút gọn bề ngang) -->
    <div class="product_count d-flex align-items-center me-2">
        <button type="button" class="btn btn-outline-secondary decrement rounded-circle me-1" 
                style="width: 32px; height: 32px; font-size: 16px; line-height: 1; padding: 0; font-weight: bold;">
            -
        </button>

        <input type="number" id="qty" name="qty" 
               class="form-control text-center mx-1 border fw-bold" 
               value="1" min="1" max="99" readonly 
               style="width: 55px; height: 32px; font-size: 14px;">

        <button type="button" class="btn btn-outline-secondary increment rounded-circle ms-1" 
                style="width: 32px; height: 32px; font-size: 16px; line-height: 1; padding: 0; font-weight: bold;">
            +
        </button>
    </div>

    <!-- Nút Thêm vào giỏ hàng (ngay bên phải, cùng dòng) -->
    <a href="#" id="add-to-cart-btn" 
       data-id="<?php echo $product['id']; ?>"
       class="btn_3 px-3 py-2" style="white-space: nowrap;">
        Thêm vào giỏ hàng
    </a>
</div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- DESCRIPTION TAB -->
<section class="product_description_area">
    <div class="container">
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#desc">Description</a>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="desc">
                <p><?php echo nl2br(htmlspecialchars($product['desc'])); ?></p>
            </div>
        </div>
    </div>
</section>

<?php require './includes/footer.php'; ?>

<!-- JS -->
<script src="js/jquery-1.12.1.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/theme.js"></script>

<!-- JavaScript xử lý tăng/giảm số lượng -->
<script>
$(document).ready(function() {
    const qtyInput = $('#qty');

    // Tăng số lượng
    $('.increment').on('click', function() {
        let current = parseInt(qtyInput.val()) || 1;
        if (current < 99) {
            qtyInput.val(current + 1);
        }
    });

    // Giảm số lượng (không dưới 1)
    $('.decrement').on('click', function() {
        let current = parseInt(qtyInput.val()) || 1;
        if (current > 1) {
            qtyInput.val(current - 1);
        }
    });

    // Xử lý click nút Add to cart
    $('#add-to-cart-btn').on('click', function(e) {
        e.preventDefault();
        const productId = $(this).data('id');
        const qty = qtyInput.val() || 1;

        // Chuyển hướng đến cart_add.php với id và qty
        window.location.href = 'scripts/cart_add.php?id=' + productId + '&qty=' + qty;
    });
});
</script>

</body>
</html>