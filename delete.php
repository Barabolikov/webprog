<?php
require 'config.php';
   if ($_SERVER['REQUEST_METHOD']==='POST') {
       $id = $_POST['id'] ?? null;
       if ($id) {
           $sql = "DELETE FROM products WHERE id = $id";
           $stmt = $conn->query($sql);

       }
   }
$conn->close();
// Перенаправлення на головну після успіху
header('Location: index.php');
exit;