    <?php 
    session_start();
    require "./includes/head.php";
    require "includes/conn.php";

    if (!isset($_SESSION['email'])) {
        echo "<script>location.href='/ecommerce';</script>";
        exit();
    }

    $email = $_SESSION['email'];

    // Lấy thông tin user
    $sql = "SELECT first_name, last_name, mobile, email FROM users WHERE email = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    ?>

    <div class="container" style="margin-top:120px; margin-bottom:80px;">
        <h2 class="mb-4">Thông tin cá nhân của bạn</h2>

        <form method="POST">
            <div class="form-group">
                <label>Họ</label>
                <input type="text" name="last_name"
                    class="form-control"
                    value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
            </div>

            <div class="form-group">
                <label>Tên</label>
                <input type="text" name="first_name"
                    class="form-control"
                    value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email"
                    class="form-control"
                    value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
            </div>

            <div class="form-group">
                <label>Số điện thoại</label>
                <input type="text" name="mobile"
                    class="form-control"
                    value="<?php echo htmlspecialchars($user['mobile']); ?>" required>
            </div>

            <button type="submit" class="btn btn-primary mt-3">
                Cập nhật thông tin
            </button>
        </form>
    </div>

    <?php require "./includes/footer.php"; ?>
