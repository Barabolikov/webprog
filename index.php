
   <?php
   include "header.php";
   include "config.php";
   $severname="localhost";
   $username="root";
   $password="";
   $dbname="vpr";

   $conn = new mysqli($severname, $username, $password, $dbname);
   if ($conn->connect_error) {
       echo "Конект до бази не вдалий";
   } else {
       echo "Конект успішний";
   }

   $sql = "SELECT * FROM products";
   $result = $conn->query($sql);
   if ($result->num_rows > 0) {
       echo '<div class=row>';
       while ($row=$result->fetch_assoc()){
           echo '<div class="col-2">'. $row['id'] . '</div>';
           echo '<div class="col-4">'. $row['name'] . '</div>';
           echo '<div class="col-4">'. $row['description'] . '</div>';
           echo '<div class="col-2">'. $row['price'] . '</div>';
       }
       echo '</div>';
   } else {echo "Записи  в таблиці відсутні";}
    $conn->close();
    include "footer.php";
   ?>
