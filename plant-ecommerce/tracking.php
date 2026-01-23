<?php 
session_start();
require "./includes/head.php";
require "includes/conn.php";

if (!isset($_SESSION['email'])) {
    echo "<script>location.href='/ecommerce';</script>";
    exit();
}

$email = $_SESSION['email'];

// ====================================
//   PHẦN XỬ LÝ CẬP NHẬT THÔNG TIN (thêm mới)
// ====================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $mobile     = trim($_POST['mobile']);
    $address    = trim($_POST['address']);

    // Validate cơ bản (có thể mở rộng thêm)
    if (empty($first_name) || empty($last_name) || empty($mobile) || empty($address)) {
        $error = "Vui lòng điền đầy đủ thông tin.";
    } else {
        // Cập nhật vào database
        $sql = "UPDATE users SET 
                first_name = ?, 
                last_name = ?, 
                mobile = ?, 
                address = ?
                WHERE email = ?";
        
        $stmt = $con->prepare($sql);
        $stmt->bind_param("sssss", $first_name, $last_name, $mobile, $address, $email);
        
        if ($stmt->execute()) {
            $success = "Cập nhật thông tin thành công!";
            // Cập nhật lại thông tin hiển thị ngay lập tức
            $user['first_name'] = $first_name;
            $user['last_name']  = $last_name;
            $user['mobile']     = $mobile;
            $user['address']    = $address;
        } else {
            $error = "Cập nhật thất bại: " . $con->error;
        }
        $stmt->close();
    }
}

// Lấy thông tin user (để hiển thị form - chạy sau khi update nếu có)
$sql = "SELECT first_name, last_name, mobile, email FROM users WHERE email = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>

<div class="container" style="margin-top:120px; margin-bottom:80px;">
    <h2 class="mb-4">Thông tin cá nhân của bạn</h2>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Họ</label>
            <input type="text" name="last_name"
                   class="form-control"
                   value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label>Tên</label>
            <input type="text" name="first_name"
                   class="form-control"
                   value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" class="form-control" 
                   value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" 
                   readonly>  <!-- Thêm readonly vì không cho sửa email -->
        </div>

        <div class="form-group">
            <label>Số điện thoại</label>
            <input type="text" name="mobile"
                   class="form-control"
                   value="<?php echo htmlspecialchars($user['mobile'] ?? ''); ?>" required>
        </div>

         <div class="form-group">
            <label>Địa chỉ</label>
            <input type="text" name="address"
                   class="form-control"
                   value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>" required>
        </div>

     <button type="submit"
        style="background-color: #e63946;
               color: white;
               border: none;
               padding: 12px 32px;
               font-size: 1.1rem;
               font-weight: 600;
               border-radius: 8px;
               cursor: pointer;
               box-shadow: 0 4px 8px rgba(0,0,0,0.15);
               transition: all 0.3s ease;"
        onmouseover="this.style.backgroundColor='#d00000'; this.style.transform='translateY(-2px)';"
        onmouseout="this.style.backgroundColor='#e63946'; this.style.transform='translateY(0)';">
    Cập nhật thông tin
</button>
    </form>
</div>

<?php require "./includes/footer.php"; ?>