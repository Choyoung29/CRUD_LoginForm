<?php
require_once '../config/db.php';
require_once '../includes/auth_guard.php';
requireRole('admin');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header("Location: index.php"); exit; }

$stmt = $pdo->prepare("SELECT user_id, username, email, role FROM users WHERE user_id = :id");
$stmt->execute([':id' => $id]);
$user = $stmt->fetch();
if (!$user) { die("រកមិនឃើញគណនីអ្នកប្រើនេះទេ!"); }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 'staff';

    if (strlen($username) < 3) $errors[] = "Username ត្រូវមានយ៉ាងតិច ៣ តួអក្សរ។";
    if (!$email) $errors[] = "អ៊ីមែលមិនត្រឹមត្រូវទេ។";
    if ($password !== '' && strlen($password) < 6) $errors[] = "ពាក្យសម្ងាត់ថ្មីត្រូវមានយ៉ាងតិច ៦ តួអក្សរ។";
    if (!in_array($role, ['admin', 'staff'], true)) $role = 'staff';

    if (empty($errors)) {
        $chk = $pdo->prepare("SELECT user_id FROM users WHERE (username = :u OR email = :e) AND user_id != :id");
        $chk->execute([':u' => $username, ':e' => $email, ':id' => $id]);
        if ($chk->fetch()) {
            $errors[] = "Username ឬ Email នេះមានអ្នកប្រើរួចហើយ!";
        } else {
            if ($password !== '') {
                $upd = $pdo->prepare("UPDATE users SET username=:u, email=:e, role=:r, password_hash=:p WHERE user_id=:id");
                $upd->execute([':u'=>$username, ':e'=>$email, ':r'=>$role, ':p'=>password_hash($password, PASSWORD_DEFAULT), ':id'=>$id]);
            } else {
                $upd = $pdo->prepare("UPDATE users SET username=:u, email=:e, role=:r WHERE user_id=:id");
                $upd->execute([':u'=>$username, ':e'=>$email, ':r'=>$role, ':id'=>$id]);
            }
            if ((int)$id === (int)$_SESSION['user_id']) { $_SESSION['username'] = $username; $_SESSION['role'] = $role; }
            header("Location: index.php?msg=updated");
            exit;
        }
    }
}
?>
<!DOCTYPE html><html lang="km"><head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>កែប្រែគណនី</title>
    <style>body{font-family:sans-serif;background:#f8fafc;padding:20px}.card{max-width:500px;margin:auto;background:#fff;padding:22px;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,.08)}label{display:block;margin-top:10px;font-weight:bold}input,select{width:100%;padding:9px;margin-top:4px;border:1px solid #cbd5e1;border-radius:6px;box-sizing:border-box}.btn{padding:9px 16px;border-radius:6px;color:#fff;border:none;cursor:pointer;text-decoration:none;font-size:14px;display:inline-block}.err{background:#fef2f2;color:#dc2626;padding:10px;border-radius:6px;margin-bottom:10px}</style>
</head><body><div class="card">
    <h2 style="color:#d97706;margin-top:0;">កែប្រែគណនី #<?= (int)$user['user_id'] ?></h2>
    <?php if ($errors): ?><div class="err"><?php foreach ($errors as $err) echo "<div>• ".e($err)."</div>"; ?></div><?php endif; ?>
    <form method="POST">
        <label>Username:</label><input type="text" name="username" value="<?= e($_POST['username'] ?? $user['username']) ?>" required>
        <label>Email:</label><input type="email" name="email" value="<?= e($_POST['email'] ?? $user['email']) ?>" required>
        <label>ពាក្យសម្ងាត់ថ្មី (ទុកទទេ បើមិនប្ដូរ):</label><input type="password" name="password" placeholder="យ៉ាងតិច ៦ តួអក្សរ">
        <label>Role:</label><select name="role">
            <?php $r = $_POST['role'] ?? $user['role']; ?>
            <option value="staff" <?= $r==='staff'?'selected':'' ?>>Staff</option><option value="admin" <?= $r==='admin'?'selected':'' ?>>Admin</option>
        </select>
        <div style="margin-top:16px;display:flex;gap:8px;"><button type="submit" class="btn" style="background:#d97706;">រក្សាទុកការកែប្រែ</button><a href="index.php" class="btn" style="background:#64748b;">បោះបង់</a></div>
    </form>
</div></body></html>