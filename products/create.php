<?php
require_once '../config/db.php';
require_once '../includes/auth_guard.php';
requireLogin();

$categories = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cat_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
    $name   = trim($_POST['product_name'] ?? '');
    $price  = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $stock  = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);

    if (!$cat_id) $errors[] = "សូមជ្រើសរើសប្រភេទទំនិញ។";
    if ($name === '') $errors[] = "សូមបញ្ចូលឈ្មោះទំនិញ។";
    if ($price === false || $price < 0) $errors[] = "តម្លៃមិនត្រឹមត្រូវ។";
    if ($stock === false || $stock < 0) $errors[] = "ចំនួនស្តុកមិនត្រឹមត្រូវ។";

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO products (category_id, product_name, price, stock) VALUES (:c, :n, :p, :s)");
        $stmt->execute([':c' => $cat_id, ':n' => $name, ':p' => $price, ':s' => $stock]);
        header("Location: index.php?msg=created");
        exit;
    }
}
?>
<!DOCTYPE html><html lang="km"><head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>បន្ថែមទំនិញ</title>
    <style>body{font-family:sans-serif;background:#f8fafc;padding:20px}.card{max-width:500px;margin:auto;background:#fff;padding:22px;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,.08)}label{display:block;margin-top:11px;font-weight:bold}input,select{width:100%;padding:9px;margin-top:4px;border:1px solid #cbd5e1;border-radius:6px;box-sizing:border-box}.btn{padding:9px 16px;border-radius:6px;color:#fff;border:none;cursor:pointer;text-decoration:none;font-size:14px;display:inline-block}.err{background:#fef2f2;color:#dc2626;padding:10px;border-radius:6px;margin-bottom:10px}</style>
</head><body><div class="card">
    <h2 style="color:#059669;margin-top:0;">+ បន្ថែមទំនិញថ្មី</h2>
    <?php if ($errors): ?><div class="err"><?php foreach ($errors as $err) echo "<div>• ".e($err)."</div>"; ?></div><?php endif; ?>
    <form method="POST">
        <label>ប្រភេទទំនិញ:</label>
        <select name="category_id" required><option value="">-- ជ្រើសរើស --</option>
            <?php foreach ($categories as $c): ?><option value="<?= (int)$c['category_id'] ?>"><?= e($c['category_name']) ?></option><?php endforeach; ?>
        </select>
        <label>ឈ្មោះទំនិញ:</label><input type="text" name="product_name" value="<?= e($_POST['product_name'] ?? '') ?>" required>
        <label>តម្លៃ ($):</label><input type="number" step="0.01" min="0" name="price" value="<?= e($_POST['price'] ?? '') ?>" required>
        <label>ស្តុក:</label><input type="number" min="0" name="stock" value="<?= e($_POST['stock'] ?? '0') ?>" required>
        <div style="margin-top:16px;display:flex;gap:8px;">
            <button type="submit" class="btn" style="background:#059669;">រក្សាទុក</button>
            <a href="index.php" class="btn" style="background:#64748b;">បោះបង់</a>
        </div>
    </form>
</div></body></html>