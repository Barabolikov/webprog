<?php
require 'config.php';
   if ($_SERVER['REQUEST_METHOD']==='POST') {
       $id = $_POST['id'] ?? null;
       if ($id) {
           $sql = "DELETE FROM products WHERE id = :id";
           $stmt = $conn->prepare($sql);
           $stmt->execute(['id' => $id]);
       }
   }
$conn->close();