<?php
require_once '../config/db.php';
require_once '../includes/auth_guard.php';
requireLogin();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['category_name'] ?? '');
    $desc = trim($_POST['description'] ?? '');

    if ($name === '') {
        $errors[] = "សូមបញ្ចូលឈ្មោះប្រភេទទំនិញ។";
    } else {
        // ពិនិត្យកុំឱ្យស្ទួនឈ្មោះប្រភេទ (UNIQUE Constraint)
        $chk = $pdo->prepare("SELECT category_id FROM categories WHERE category_name = :n");
        $chk->execute([':n' => $name]);
        if ($chk->fetch()) $errors[] = "ឈ្មោះប្រភេទទំនិញនេះមានរួចហើយ!";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO categories (category_name, description) VALUES (:n, :d)");
        $stmt->execute([':n' => $name, ':d' => $desc]);
        header("Location: index.php?msg=created");
        exit;
    }
}
?>
<!DOCTYPE html><html lang="km"><head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>បន្ថែមប្រភេទ</title>
    <style>body{font-family:sans-serif;background:#f8fafc;padding:20px}.card{max-width:500px;margin:auto;background:#fff;padding:22px;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,.08)}label{display:block;margin-top:12px;font-weight:bold}input,textarea{width:100%;padding:9px;margin-top:5px;border:1px solid #cbd5e1;border-radius:6px;box-sizing:border-box}.btn{padding:9px 16px;border-radius:6px;color:#fff;border:none;cursor:pointer;text-decoration:none;font-size:14px;display:inline-block}.err{background:#fef2f2;color:#dc2626;padding:10px;border-radius:6px;margin-bottom:10px}</style>
</head><body><div class="card">
    <h2 style="color:#059669;margin-top:0;">+ បន្ថែមប្រភេទទំនិញថ្មី</h2>
    <?php if ($errors): ?><div class="err"><?php foreach ($errors as $err) echo "<div>• ".e($err)."</div>"; ?></div><?php endif; ?>
    <form method="POST">
        <label>ឈ្មោះប្រភេទទំនិញ:</label>
        <input type="text" name="category_name" value="<?= e($_POST['category_name'] ?? '') ?>" required>
        <label>ការពិពណ៌នា (Description):</label>
        <textarea name="description" rows="3"><?= e($_POST['description'] ?? '') ?></textarea>
        <div style="margin-top:16px;display:flex;gap:8px;">
            <button type="submit" class="btn" style="background:#059669;">រក្សាទុក</button>
            <a href="index.php" class="btn" style="background:#64748b;">បោះបង់</a>
        </div>
    </form>
</div></body></html>