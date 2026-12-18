<?php
require_once '../config/db.php';
require_once '../includes/auth_guard.php';
requireRole('admin');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 'staff';

    if (strlen($username) < 3) $errors[] = "Username ត្រូវមានយ៉ាងតិច ៣ តួអក្សរ។";
    if (!$email) $errors[] = "អ៊ីមែលមិនត្រឹមត្រូវទេ។";
    if (strlen($password) < 6) $errors[] = "ពាក្យសម្ងាត់ត្រូវមានយ៉ាងតិច ៦ តួអក្សរ។";
    if (!in_array($role, ['admin', 'staff'], true)) $role = 'staff';

    if (empty($errors)) {
        $chk = $pdo->prepare("SELECT user_id FROM users WHERE username = :u OR email = :e");
        $chk->execute([':u' => $username, ':e' => $email]);
        if ($chk->fetch()) {
            $errors[] = "Username ឬ Email នេះមានរួចហើយ!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (:u, :e, :p, :r)");
            $stmt->execute([':u'=>$username, ':e'=>$email, ':p'=>$hash, ':r'=>$role]);
            header("Location: index.php?msg=created");
            exit;
        }
    }
}
?>
<!DOCTYPE html><html lang="km"><head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>បង្កើតគណនី</title>
    <style>body{font-family:sans-serif;background:#f8fafc;padding:20px}.card{max-width:500px;margin:auto;background:#fff;padding:22px;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,.08)}label{display:block;margin-top:11px;font-weight:bold}input,select{width:100%;padding:9px;margin-top:4px;border:1px solid #cbd5e1;border-radius:6px;box-sizing:border-box}.btn{padding:9px 16px;border-radius:6px;color:#fff;border:none;cursor:pointer;text-decoration:none;font-size:14px;display:inline-block}.err{background:#fef2f2;color:#dc2626;padding:10px;border-radius:6px;margin-bottom:10px}</style>
</head><body><div class="card">
    <h2 style="color:#059669;margin-top:0;">+ បង្កើតគណនីអ្នកប្រើថ្មី</h2>
    <?php if ($errors): ?><div class="err"><?php foreach ($errors as $err) echo "<div>• ".e($err)."</div>"; ?></div><?php endif; ?>
    <form method="POST">
        <label>Username:</label><input type="text" name="username" value="<?= e($_POST['username'] ?? '') ?>" required>
        <label>Email:</label><input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
        <label>ពាក្យសម្ងាត់:</label><input type="password" name="password" required>
        <label>Role:</label><select name="role"><option value="staff">Staff</option><option value="admin">Admin</option></select>
        <div style="margin-top:16px;display:flex;gap:8px;">
            <button type="submit" class="btn" style="background:#059669;">បង្កើតគណនី</button><a href="index.php" class="btn" style="background:#64748b;">បោះបង់</a>
        </div>
    </form>
</div></body></html>