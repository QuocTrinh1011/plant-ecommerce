<?php
session_start();
require './includes/conn.php';
require "./includes/head.php";

if (!isset($_SESSION['email']) || !isset($_SESSION['user_id'])) {
    echo "<script> location.href='/ecommerce'; </script>";
    exit();
}

$user_id = $_SESSION['user_id'];

// Lấy toàn bộ thông tin user từ database
$stmt = $con->prepare("SELECT first_name, last_name, mobile, email, address FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Nếu không tìm thấy user → lỗi (hiếm xảy ra vì đã check session)
if (!$user) {
    die("Không tìm thấy thông tin tài khoản.");
}

// Tách address thành các phần nếu cần (tạm thời giả sử address lưu dạng "số nhà, phường, quận, tỉnh")
$address_parts = explode(',', $user['address'] ?? '');
$address1 = trim($address_parts[0] ?? '');
$address2 = trim($address_parts[1] ?? '');
$district = trim($address_parts[2] ?? '');
$city    = trim($address_parts[3] ?? '');  // hoặc tỉnh/thành phố

// Tính giỏ hàng (giữ nguyên phần cũ của bạn)
$sum = 0;
$quantity = 0;
$query = "SELECT products.price, products.id, products.title, products.image, cart.qty 
          FROM cart, products 
          WHERE products.id = cart.product_id AND cart.user_id = ?";
$stmt_cart = $con->prepare($query);
$stmt_cart->bind_param("i", $user_id);
$stmt_cart->execute();
$result = $stmt_cart->get_result();

while ($row = $result->fetch_assoc()) {
    $sum += $row['qty'] * $row['price'];
    $quantity += $row['qty'];
}
$shipping = $quantity * 49;
$total = $sum + $shipping;
$stmt_cart->close();
?>

<!-- Phần HTML giữ nguyên breadcrumb -->

<section class="checkout_area padding_top">
  <div class="container">
    <div class="billing_details">
      <div class="row">
        <form class="row contact_form" action="confirmation.php" method="post" novalidate="novalidate">
         <div class="col-lg-6">
          
  <h3>THÔNG TIN ĐƠN HÀNG/GIAO HÀNG</h3>

  <div class="row">
    <div class="col-md-6 form-group">
      <label for="first_name">Họ <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="first_name" name="first_name" required
             value="<?= htmlspecialchars($user['first_name'] ?? '') ?>">
    </div>
    <div class="col-md-6 form-group">
      <label for="last_name">Tên <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="last_name" name="last_name" required
             value="<?= htmlspecialchars($user['last_name'] ?? '') ?>">
    </div>
  </div>

  <div class="form-group">
    <label for="mobile">Số điện thoại <span class="text-danger">*</span></label>
    <input type="tel" class="form-control" id="mobile" name="mobile" required
           value="<?= htmlspecialchars($user['mobile'] ?? '') ?>">
  </div>

  <div class="form-group">
    <label for="email"> Địa chỉ Email <span class="text-danger">*</span></label>
    <input type="email" class="form-control" id="email" name="email" required
           value="<?= htmlspecialchars($user['email'] ?? '') ?>">
  </div>

  <div class="form-group">
    <label for="address1">Địa chỉ 1 <span class="text-danger">*</span></label>
    <input type="text" class="form-control" id="address1" name="address1" required
           value="<?= htmlspecialchars($address1) ?>">
  </div>

  <div class="form-group">
    <label for="address2">Địa chỉ 2</label>
    <input type="text" class="form-control" id="address2" name="address2"
           value="<?= htmlspecialchars($address2) ?>">
  </div>

  <div class="row">
    <div class="col-md-6 form-group">
      <label for="district">Quận</label>
      <input type="text" class="form-control" id="district" name="district"
             value="<?= htmlspecialchars($district) ?>">
    </div>
    <div class="col-md-6 form-group">
      <label for="city">Thành phố<span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="city" name="city" required
             value="<?= htmlspecialchars($city) ?>">
    </div>
  </div>
          </div>
          <div class="col-lg-6">
            <div class="order_box">
              <h2>Đơn hàng của bạn</h2>
              <ul class="list">
                <li>
                  <a href="#">Sản phẩm
                    <span>Tổng</span>
                  </a>
                </li>
                <?php

                while ($row = mysqli_fetch_array($result)) {

                  echo
                  '<li>
                    <a href="#">
                      ' . $row['title'] . '
                      <span class="middle">x ' . $row['qty'] . '</span>
                      <span class="last">Rs. ' . $row['qty'] * $row['price'] . '</span>
                    </a>
                  </li>';
                  $sum = $sum + $row['qty'] * $row['price'];
                  $quantity = $quantity + $row['qty'];
                }
                ?>
              </ul>
              <ul class="list list_2">
                <li>
                  <a href="#">Tổng tiền sản phẩm
                    <span> <?php echo $sum ?> VND</span>
                  </a>
                </li>
                <li>
                  <a href="#">Shipping
                    <span><?php echo $quantity*10000?> VND</span>
                  </a>
                </li>
                <li>
                  <a href="#">Tổng tiền
                    <span><?php echo $sum + 10000*$quantity ?>VND</span>
                  </a>
                </li>
              </ul>
                <br><br>
              <button type="submit" class="btn_3">Thanh toán</button>
            </div>
          </div>

        </form>
        
      </div>
    </div>
  </div>
</section>


<?php require "./includes/footer.php" ?>



<script src="js/jquery-1.12.1.min.js"></script>

<script src="js/popper.min.js"></script>

<script src="js/bootstrap.min.js"></script>

<script src="js/jquery.magnific-popup.js"></script>

<script src="js/swiper.min.js"></script>

<script src="js/masonry.pkgd.js"></script>

<script src="js/owl.carousel.min.js"></script>
<script src="js/jquery.nice-select.min.js"></script>

<script src="js/slick.min.js"></script>
<script src="js/jquery.counterup.min.js"></script>
<script src="js/waypoints.min.js"></script>
<script src="js/contact.js"></script>
<script src="js/jquery.ajaxchimp.min.js"></script>
<script src="js/jquery.form.js"></script>
<script src="js/jquery.validate.min.js"></script>
<script src="js/mail-script.js"></script>
<script src="js/stellar.js"></script>
<script src="js/price_rangs.js"></script>

<script src="js/custom.js"></script>

<script async src="https://www.googletagmanager.com/gtag/js?id=UA-23581568-13"></script>
<script>
  window.dataLayer = window.dataLayer || [];

  function gtag() {
    dataLayer.push(arguments);
  }
  gtag('js', new Date());

  gtag('config', 'UA-23581568-13');
</script>
<script defer src="https://static.cloudflareinsights.com/beacon.min.js/vaafb692b2aea4879b33c060e79fe94621666317369993" integrity="sha512-0ahDYl866UMhKuYcW078ScMalXqtFJggm7TmlUtp0UlD4eQk0Ixfnm5ykXKvGJNFjLMoortdseTfsRT8oCfgGA==" data-cf-beacon='{"rayId":"7721ac1e78ae3390","token":"cd0b4b3a733644fc843ef0b185f98241","version":"2022.11.3","si":100}' crossorigin="anonymous"></script>
</body>

</html>