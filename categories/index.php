<?php
require_once '../config/db.php';
require_once '../includes/auth_guard.php';
requireLogin();

$search = trim($_GET['q'] ?? '');
$sql = "SELECT c.category_id, c.category_name, c.description, COUNT(p.product_id) AS total_products
        FROM categories c LEFT JOIN products p ON c.category_id = p.category_id";
$params = [];
if ($search !== '') {
    $sql .= " WHERE c.category_name LIKE :kw1 OR c.description LIKE :kw2";
    $params[':kw1'] = "%$search%";
    $params[':kw2'] = "%$search%";
}
$sql .= " GROUP BY c.category_id, c.category_name, c.description ORDER BY c.category_id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$categories = $stmt->fetchAll();
?>
<!DOCTYPE html><html lang="km"><head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>ប្រភេទទំនិញ</title>
    <style>body{font-family:sans-serif;background:#f8fafc;padding:15px}.box{max-width:960px;margin:auto;background:#fff;padding:18px;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,.08)}.btn{padding:7px 12px;border-radius:6px;text-decoration:none;color:#fff;font-size:13px;border:none;cursor:pointer;display:inline-block}.b-blue{background:#1e3a8a}.b-grn{background:#059669}.b-amb{background:#d97706}.b-red{background:#dc2626}.tbl-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse}th,td{border:1px solid #cbd5e1;padding:9px;text-align:left}th{background:#0284c7;color:#fff}.ok{background:#dcfce7;color:#15803d;padding:9px;border-radius:6px;margin-bottom:10px}.err{background:#fef2f2;color:#dc2626;padding:9px;border-radius:6px;margin-bottom:10px}</style>
</head><body><div class="box">
    <?php require_once '../includes/navbar.php'; ?>
    <h2 style="color:#0284c7;margin-top:0;">🏷️ គ្រប់គ្រងប្រភេទទំនិញ (Categories CRUD)</h2>
    <?php if (isset($_GET['msg'])): ?><div class="ok"><?= $_GET['msg']==='created'?'✔ បន្ថែមប្រភេទជោគជ័យ!':($_GET['msg']==='updated'?'✔ កែប្រែជោគជ័យ!':'✔ លុបជោគជ័យ!') ?></div><?php endif; ?>
    <?php if (($_GET['err']??'')==='fk'): ?><div class="err">✘ មិនអាចលុបប្រភេទនេះបានទេ ព្រោះមានទំនិញកំពុងប្រើប្រាស់វា!</div><?php endif; ?>
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:12px;">
        <form method="GET" style="display:flex;gap:6px;"><input type="text" name="q" value="<?= e($search) ?>" placeholder="ស្វែងរកប្រភេទ..." style="padding:7px;border:1px solid #cbd5e1;border-radius:6px;"><button class="btn b-blue">ស្វែងរក</button></form>
        <a href="create.php" class="btn b-grn">+ បន្ថែមប្រភេទថ្មី</a>
    </div>
    <div class="tbl-wrap"><table><thead><tr><th>ID</th><th>ឈ្មោះប្រភេទ</th><th>ការពិពណ៌នា</th><th>ចំនួនទំនិញ</th><th>សកម្មភាព</th></tr></thead><tbody>
    <?php foreach ($categories as $c): ?><tr>
        <td><?= (int)$c['category_id'] ?></td><td><?= e($c['category_name']) ?></td><td><?= e($c['description']) ?></td><td><?= (int)$c['total_products'] ?> មុខ</td>
        <td><a href="edit.php?id=<?= (int)$c['category_id'] ?>" class="btn b-amb">កែប្រែ</a>
        <?php if ($_SESSION['role']==='admin'): ?><form action="delete.php" method="POST" style="display:inline;" onsubmit="return confirm('លុបប្រភេទនេះ?');"><input type="hidden" name="id" value="<?= (int)$c['category_id'] ?>"><button class="btn b-red">លុប</button></form><?php endif; ?></td>
    </tr><?php endforeach; ?></tbody></table></div>
</div></body></html>