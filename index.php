<?php
require_once '../config/db.php';
require_once '../includes/auth_guard.php';
requireRole('admin'); // មានតែ Admin ទើបអាចគ្រប់គ្រងគណនី Users បាន

$search = trim($_GET['q'] ?? '');
$sql = "SELECT user_id, username, email, role, created_at FROM users";
$params = [];
if ($search !== '') {
    $sql .= " WHERE username LIKE :kw1 OR email LIKE :kw2";
    $params[':kw1'] = "%$search%";
    $params[':kw2'] = "%$search%";
}
$sql .= " ORDER BY user_id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();
?>
<!DOCTYPE html><html lang="km"><head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>គ្រប់គ្រងអ្នកប្រើប្រាស់</title>
    <style>body{font-family:sans-serif;background:#f8fafc;padding:15px}.box{max-width:960px;margin:auto;background:#fff;padding:18px;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,.08)}.btn{padding:7px 12px;border-radius:6px;text-decoration:none;color:#fff;font-size:13px;border:none;cursor:pointer;display:inline-block}.b-blue{background:#1e3a8a}.b-grn{background:#059669}.b-amb{background:#d97706}.b-red{background:#dc2626}.tbl-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse}th,td{border:1px solid #cbd5e1;padding:9px;text-align:left}th{background:#0d9488;color:#fff}.ok{background:#dcfce7;color:#15803d;padding:9px;border-radius:6px;margin-bottom:10px}.err{background:#fef2f2;color:#dc2626;padding:9px;border-radius:6px;margin-bottom:10px}</style>
</head><body><div class="box">
    <?php require_once '../includes/navbar.php'; ?>
    <h2 style="color:#0d9488;margin-top:0;">👥 គ្រប់គ្រងអ្នកប្រើប្រាស់ (Users CRUD - Admin Only)</h2>
    <?php if (isset($_GET['msg'])): ?><div class="ok"><?= $_GET['msg']==='created'?'✔ បង្កើតគណនីជោគជ័យ!':($_GET['msg']==='updated'?'✔ កែប្រែគណនីជោគជ័យ!':'✔ លុបគណនីជោគជ័យ!') ?></div><?php endif; ?>
    <?php if (($_GET['err']??'')==='self'): ?><div class="err">✘ មិនអាចលុបគណនីដែលកំពុង Login ផ្ទាល់បានទេ!</div><?php endif; ?>
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:12px;">
        <form method="GET" style="display:flex;gap:6px;"><input type="text" name="q" value="<?= e($search) ?>" placeholder="ស្វែងរក username ឬ email..." style="padding:7px;border:1px solid #cbd5e1;border-radius:6px;"><button class="btn b-blue">ស្វែងរក</button></form>
        <a href="create.php" class="btn b-grn">+ បង្កើតអ្នកប្រើថ្មី</a>
    </div>
    <div class="tbl-wrap"><table><thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>សកម្មភាព</th></tr></thead><tbody>
    <?php foreach ($users as $u): ?><tr>
        <td><?= (int)$u['user_id'] ?></td><td><?= e($u['username']) ?></td><td><?= e($u['email']) ?></td><td><b><?= e(strtoupper($u['role'])) ?></b></td>
        <td><a href="edit.php?id=<?= (int)$u['user_id'] ?>" class="btn b-amb">កែប្រែ</a>
        <?php if ((int)$u['user_id'] !== (int)$_SESSION['user_id']): ?>
            <form action="delete.php" method="POST" style="display:inline;" onsubmit="return confirm('លុបគណនីនេះ?');"><input type="hidden" name="id" value="<?= (int)$u['user_id'] ?>"><button class="btn b-red">លុប</button></form>
        <?php endif; ?></td>
    </tr><?php endforeach; ?></tbody></table></div>
</div></body></html>