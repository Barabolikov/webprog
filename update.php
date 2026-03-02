
<?php
include "header.php";

require 'config.php';

 $id=$_GET['id'] ?? null;
if (!$id) { die("Товар не знайдено."); }
  $sql2 = "SELECT * FROM products WHERE id =". $id;
  $stmt=$conn->query($sql2);
  $product = $stmt->fetch();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = $_POST['price'] ?? 0;
    $description = trim($_POST['description'] ?? '');

    // Проста валідація
    if (empty($name)) { $errors[] = "Назва товару обов'язкова."; }
    if (!is_numeric($price) || $price <= 0) { $errors[] = "Ціна повинна бути числом більше нуля."; }

    if (empty($errors)) {
        // Підготовлений запит для безпечної вставки
        $sql = "INSERT INTO products (id, name, description, image, count, price, created_at, updated_at, category_id) VALUES (NULL, '$name', '$description', NULL, NULL, $price, NULL, NULL, NULL)";
        $stmt = $conn->query($sql);


        // Перенаправлення на головну після успіху
        header('Location: index.php');
        exit;
    }
}
?>
<div class="container mt-5">
    <h2>Редагувати товар</h2>
    <a href="index.php" class="btn btn-secondary mb-3">Назад до каталогу</a>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?= implode('<br>', $errors) ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="w-50">
        <div class="mb-3">
            <label class="form-label">Назва товару</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($name ?? '') ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Ціна (грн)</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?= htmlspecialchars($price?? '') ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Опис</label>
            <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($description?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-success">Зберегти товар</button>
    </form>
</div>
<?php
$conn->close();
include "footer.php";
?>
