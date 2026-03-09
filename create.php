
<?php
include "header.php";

require 'config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = $_POST['price'] ?? 0;
    $description = trim($_POST['description'] ?? '');
    $imageName = 'no-name.png';
    if (isset($_FILES['image']) && $_FILES['image']['error'] ===UPLOAD_ERR_OK) {
        $tmpName = $_FILES['image']['tmp_name'];
        $originalName = $_FILES['image']['name'];
        $extension = pathinfo($originalName,PATHINFO_EXTENSION);

        $imageName = time(). '_' . uniqid() . '.' .$extension;
        $uploadDir = 'images/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $destination = $uploadDir .  $imageName;

        if (!move_uploaded_file($tmpName, $destination)) {
            $errors[] = "Виникла помилка завантаження";
        }
    }

    // Проста валідація
    if (empty($name)) { $errors[] = "Назва товару обов'язкова."; }
    if (!is_numeric($price) || $price <= 0) { $errors[] = "Ціна повинна бути числом більше нуля."; }

    if (empty($errors)) {
        // Підготовлений запит для безпечної вставки
        $sql = "INSERT INTO products (id, name, description, image, count, price, created_at, updated_at, category_id) VALUES (NULL, '$name', '$description', '$imageName', NULL, $price, NULL, NULL, NULL)";
        $stmt = $conn->query($sql);


        // Перенаправлення на головну після успіху
        header('Location: index.php');
        exit;
    }
}
?>
<div class="container mt-5">
    <h2>Додати новий товар</h2>
    <a href="index.php" class="btn btn-secondary mb-3">Назад до каталогу</a>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?= implode('<br>', $errors) ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="w-50" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Назва товару</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Mалюнок</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        <div class="mb-3">
            <label class="form-label">Ціна (грн)</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Опис</label>
            <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-success">Зберегти товар</button>
    </form>
</div>
<?php
$conn->close();
include "footer.php";
?>
