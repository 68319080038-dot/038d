<?php
include 'connect.php';

if (isset($_POST['submit'])) {
    $p_name = $_POST['p_name'];
    $p_price = $_POST['p_price'];
    $p_qty = $_POST['p_qty'];

    // --- Challenge: ป้องกันค่าติดลบ ---
    if ($p_price < 0 || $p_qty < 0) {
        $error_msg = "ราคาและจำนวนสินค้าห้ามติดลบ!";
    } else {
        $sql = "INSERT INTO products (p_name, p_price, p_qty) VALUES ('$p_name', '$p_price', '$p_qty')";
        if (mysqli_query($conn, $sql)) {
            header("Location: index.php");
            exit();
        } else {
            $error_msg = "เกิดข้อผิดพลาด: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มสินค้าใหม่</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Sarabun', sans-serif; background-color: #f4f7f6; }
        .add-card { border-radius: 20px; border: none; }
        .form-control-lg { font-size: 1rem; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card add-card shadow-lg">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-plus-circle fa-3x text-success mb-3"></i>
                        <h3 class="fw-bold text-dark">เพิ่มสินค้าใหม่</h3>
                        <p class="text-muted">กรอกรายละเอียดสินค้าด้านล่าง</p>
                    </div>

                    <?php if (isset($error_msg)): ?>
                        <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i> <?php echo $error_msg; ?>
                        </div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label fw-bold">ชื่อสินค้า</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-tag"></i></span>
                                <input type="text" name="p_name" class="form-control form-control-lg" placeholder="เช่น มาม่ารสหมูสับ" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">ราคา (บาท)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-baht-sign"></i></span>
                                    <input type="number" step="0.01" name="p_price" class="form-control form-control-lg" placeholder="0.00" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">จำนวนสต็อก</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-cubes"></i></span>
                                    <input type="number" name="p_qty" class="form-control form-control-lg" placeholder="0" required>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" name="submit" class="btn btn-success btn-lg shadow-sm">
                                <i class="fas fa-save me-2"></i> บันทึกรายการ
                            </button>
                            <a href="index.php" class="btn btn-outline-secondary">
                                ยกเลิกและกลับหน้าหลัก
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>