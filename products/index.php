<?php
require_once '../config/db.php';
require_once '../includes/auth_guard.php';
requireLogin();

$search = trim($_GET['q'] ?? '');
$sql = "SELECT p.*, c.category_name FROM products p INNER JOIN categories c ON p.category_id = c.category_id";
$params = [];
if ($search !== '') {
    $sql .= " WHERE p.product_name LIKE :kw1 OR c.category_name LIKE :kw2";
    $params[':kw1'] = "%$search%";
    $params[':kw2'] = "%$search%";
}
$sql .= " ORDER BY p.product_id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>
<!DOCTYPE html><html lang="km"><head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>បញ្ជីទំនិញ</title>
    <style>body{font-family:sans-serif;background:#f8fafc;padding:15px}.box{max-width:960px;margin:auto;background:#fff;padding:18px;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,.08)}.btn{padding:7px 12px;border-radius:6px;text-decoration:none;color:#fff;font-size:13px;border:none;cursor:pointer;display:inline-block}.b-blue{background:#1e3a8a}.b-grn{background:#059669}.b-amb{background:#d97706}.b-red{background:#dc2626}.tbl-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse}th,td{border:1px solid #cbd5e1;padding:9px;text-align:left}th{background:#1e3a8a;color:#fff}.ok{background:#dcfce7;color:#15803d;padding:9px;border-radius:6px;margin-bottom:10px}</style>
</head><body><div class="box">
    <?php require_once '../includes/navbar.php'; ?>
    <h2 style="color:#1e3a8a;margin-top:0;">📦 គ្រប់គ្រងទំនិញ (Products CRUD)</h2>
    <?php if (isset($_GET['msg'])): ?><div class="ok"><?= $_GET['msg']==='created'?'✔ បន្ថែមទំនិញជោគជ័យ!':($_GET['msg']==='updated'?'✔ កែប្រែទំនិញជោគជ័យ!':'✔ លុបទំនិញជោគជ័យ!') ?></div><?php endif; ?>
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:12px;">
        <form method="GET" style="display:flex;gap:6px;"><input type="text" name="q" value="<?= e($search) ?>" placeholder="ស្វែងរកទំនិញ..." style="padding:7px;border:1px solid #cbd5e1;border-radius:6px;"><button class="btn b-blue">ស្វែងរក</button></form>
        <a href="create.php" class="btn b-grn">+ បន្ថែមទំនិញថ្មី</a>
    </div>
    <div class="tbl-wrap"><table><thead><tr><th>ID</th><th>ឈ្មោះទំនិញ</th><th>ប្រភេទ</th><th>តម្លៃ</th><th>ស្តុក</th><th>សកម្មភាព</th></tr></thead><tbody>
    <?php foreach ($products as $row): ?><tr>
        <td><?= (int)$row['product_id'] ?></td><td><?= e($row['product_name']) ?></td><td><?= e($row['category_name']) ?></td>
        <td>$<?= number_format((float)$row['price'], 2) ?></td><td><?= (int)$row['stock'] ?></td>
        <td><a href="edit.php?id=<?= (int)$row['product_id'] ?>" class="btn b-amb">កែប្រែ</a>
        <?php if ($_SESSION['role']==='admin'): ?><form action="delete.php" method="POST" style="display:inline;" onsubmit="return confirm('លុបទំនិញនេះ?');"><input type="hidden" name="id" value="<?= (int)$row['product_id'] ?>"><button class="btn b-red">លុប</button></form><?php endif; ?></td>
    </tr><?php endforeach; ?></tbody></table></div>
</div></body></html>