<?php
require_once '../config/db.php';
require_once '../includes/auth_guard.php';
requireLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header("Location: index.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM categories WHERE category_id = :id");
$stmt->execute([':id' => $id]);
$cat = $stmt->fetch();
if (!$cat) { die("រកមិនឃើញប្រភេទទំនិញនេះទេ!"); }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['category_name'] ?? '');
    $desc = trim($_POST['description'] ?? '');

    if ($name === '') {
        $errors[] = "សូមបញ្ចូលឈ្មោះប្រភេទទំនិញ។";
    } else {
        $chk = $pdo->prepare("SELECT category_id FROM categories WHERE category_name = :n AND category_id != :id");
        $chk->execute([':n' => $name, ':id' => $id]);
        if ($chk->fetch()) $errors[] = "ឈ្មោះប្រភេទទំនិញនេះមានរួចហើយ!";
    }

    if (empty($errors)) {
        $upd = $pdo->prepare("UPDATE categories SET category_name = :n, description = :d WHERE category_id = :id");
        $upd->execute([':n' => $name, ':d' => $desc, ':id' => $id]);
        header("Location: index.php?msg=updated");
        exit;
    }
}
?>
<!DOCTYPE html><html lang="km"><head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>កែប្រែប្រភេទ</title>
    <style>body{font-family:sans-serif;background:#f8fafc;padding:20px}.card{max-width:500px;margin:auto;background:#fff;padding:22px;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,.08)}label{display:block;margin-top:12px;font-weight:bold}input,textarea{width:100%;padding:9px;margin-top:5px;border:1px solid #cbd5e1;border-radius:6px;box-sizing:border-box}.btn{padding:9px 16px;border-radius:6px;color:#fff;border:none;cursor:pointer;text-decoration:none;font-size:14px;display:inline-block}.err{background:#fef2f2;color:#dc2626;padding:10px;border-radius:6px;margin-bottom:10px}</style>
</head><body><div class="card">
    <h2 style="color:#d97706;margin-top:0;">កែប្រែប្រភេទទំនិញ #<?= (int)$cat['category_id'] ?></h2>
    <?php if ($errors): ?><div class="err"><?php foreach ($errors as $err) echo "<div>• ".e($err)."</div>"; ?></div><?php endif; ?>
    <form method="POST">
        <label>ឈ្មោះប្រភេទទំនិញ:</label>
        <input type="text" name="category_name" value="<?= e($_POST['category_name'] ?? $cat['category_name']) ?>" required>
        <label>ការពិពណ៌នា:</label>
        <textarea name="description" rows="3"><?= e($_POST['description'] ?? $cat['description']) ?></textarea>
        <div style="margin-top:16px;display:flex;gap:8px;">
            <button type="submit" class="btn" style="background:#d97706;">រក្សាទុកការកែប្រែ</button>
            <a href="index.php" class="btn" style="background:#64748b;">បោះបង់</a>
        </div>
    </form>
</div></body></html>