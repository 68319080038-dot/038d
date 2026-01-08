<?php 
include 'connect.php'; 

// --- Logic: ลดสต็อก / ลบ (คงเดิม) ---
if (isset($_GET['action'])) {
    $id = $_GET['id'];
    if ($_GET['action'] == 'reduce') {
        mysqli_query($conn, "UPDATE products SET p_qty = p_qty - 1 WHERE id = $id AND p_qty > 0");
    } elseif ($_GET['action'] == 'delete') {
        mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    }
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Stock System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Sarabun', sans-serif; }
        
        /* แก้ไขจุดนี้: บังคับให้สีแดงแสดงผลทับทุกอย่าง */
        .bg-red-row td { 
            background-color: #fff1f1 !important; /* พื้นหลังแดงอ่อน */
            color: #d90429 !important; /* ตัวหนังสือแดงเข้ม */
        }
        
        .btn-warning { background-color: #ffc107; border: none; }
        .btn-info { background-color: #0dcaf0; border: none; }
        .btn-danger { background-color: #dc3545; border: none; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card shadow-sm p-4">
        <div class="d-flex justify-content-between mb-4">
            <h4 class="fw-bold">คลังสินค้า</h4>
            <a href="add_product.php" class="btn btn-success btn-sm">+ เพิ่มสินค้า</a>
        </div>

        <table class="table align-middle">
            <thead class="table-light">
                <tr class="text-center">
                    <th>รหัส</th>
                    <th>ชื่อสินค้า</th>
                    <th>ราคา</th>
                    <th>จำนวน</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM products");
                while ($row = mysqli_fetch_assoc($result)) {
                    
                    // --- ตอนที่ 3: Logic Check < 5 ---
                    $rowClass = ($row['p_qty'] < 5) ? 'bg-red-row' : '';
                ?>
                <tr class="<?php echo $rowClass; ?> text-center">
                    <td class="fw-bold"><?php echo $row['id']; ?></td>
                    <td class="text-start"><?php echo $row['p_name']; ?></td>
                    <td><?php echo number_format($row['p_price'], 2); ?></td>
                    <td>
                        <?php if ($row['p_qty'] == 0): ?>
                            <span class="badge bg-light text-danger border px-3">สินค้าหมด</span>
                        <?php else: ?>
                            <span class="fw-bold"><?php echo $row['p_qty']; ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="index.php?action=reduce&id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm px-3 shadow-sm">
                                <i class="fas fa-minus me-1"></i> ลดสต็อก
                            </a>
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm text-white px-3 shadow-sm">
                                <i class="fas fa-edit me-1"></i> แก้ไข
                            </a>
                            <a href="index.php?action=delete&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm px-3 shadow-sm" onclick="return confirm('ลบรายการนี้?')">
                                <i class="fas fa-trash"></i> ลบ
                            </a>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>