<?php
include 'connect.php';

// 1. ดึงข้อมูลเดิมมาแสดง
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $sql = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if (!$row) {
        header("Location: index.php");
        exit();
    }
}

// 2. จัดการอัปเดตข้อมูล
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $p_name = mysqli_real_escape_string($conn, $_POST['p_name']);
    $p_price = $_POST['p_price'];
    $p_qty = $_POST['p_qty'];

    // Challenge: ป้องกันค่าติดลบ
    if ($p_price < 0 || $p_qty < 0) {
        $error_msg = "ราคาและจำนวนสินค้าห้ามติดลบ!";
    } else {
        $update_sql = "UPDATE products SET 
                        p_name = '$p_name', 
                        p_price = '$p_price', 
                        p_qty = '$p_qty' 
                       WHERE id = $id";

        if (mysqli_query($conn, $update_sql)) {
            echo "<script>alert('แก้ไขข้อมูลสำเร็จ!'); window.location='index.php';</script>";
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
    <title>แก้ไขสินค้า - Stock System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Sarabun', sans-serif; background-color: #f4f7f6; }
        .edit-card { border-radius: 20px; border: none; overflow: hidden; }
        .card-header-custom { background: linear-gradient(45deg, #0dcaf0, #0aa2c0); color: white; border: none; }
        .form-control:focus { border-color: #0dcaf0; box-shadow: 0 0 0 0.25 red; shadow: 0 0 0 0.25rem rgba(13, 202, 240, 0.25); }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card edit-card shadow-lg">
                <div class="card-header card-header-custom p-4 text-center">
                    <i class="fas fa-edit fa-2x mb-2"></i>
                    <h4 class="mb-0 fw-bold">แก้ไขข้อมูลสินค้า</h4>
                </div>
                <div class="card-body p-5">
                    
                    <?php if (isset($error_msg)): ?>
                        <div class="alert alert-danger shadow-sm mb-4 border-0">
                            <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error_msg; ?>
                        </div>
                    <?php endif; ?>

                    <form method="post">
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                        <div class="mb-3">
                            <label class="form-label fw-bold">ชื่อสินค้า</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-shopping-basket"></i></span>
                                <input type="text" name="p_name" class="form-control form-control-lg fs-6" 
                                       value="<?php echo htmlspecialchars($row['p_name']); ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">ราคา (฿)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-tag"></i></span>
                                    <input type="number" step="0.01" name="p_price" class="form-control fs-6" 
                                           value="<?php echo $row['p_price']; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">จำนวนสต็อก</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fas fa-boxes-stacked"></i></span>
                                    <input type="number" name="p_qty" class="form-control fs-6" 
                                           value="<?php echo $row['p_qty']; ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" name="update" class="btn btn-info btn-lg text-white shadow-sm fw-bold">
                                <i class="fas fa-save me-2"></i> บันทึกการเปลี่ยนแปลง
                            </button>
                            <a href="index.php" class="btn btn-light btn-lg fs-6 border">
                                <i class="fas fa-arrow-left me-2"></i> ยกเลิก
                            </a>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-white text-center py-3 text-muted">
                    <small>แก้ไขล่าสุดรหัสสินค้า: #<?php echo $row['id']; ?></small>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>