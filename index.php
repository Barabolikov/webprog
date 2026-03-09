
   <?php
   include "header.php";
   include "config.php";
   require 'config.php';
    ?>
   <h1>Сторінка магазину</h1>
   <div class="rit"><div>Фільтр товарів</div><div><a class="btn btn-warning" href="create.php">Додати товар</a> </div></div>
   <?php
   $sql = "SELECT * FROM products";
   $result = $conn->query($sql);
   if ($result->num_rows > 0) {
       echo '<div class="row container">';
       while ($product=$result->fetch_assoc()){
           echo '<div class="col-2">'. $product['id'] . '</div>';
           echo '<div class="col-2">'. $product['name'] . '</div>';?>
           <div class="col-2">  <img src="images/<?= htmlspecialchars($product['image']) ?>" class="card-img-top" style="height: 100px; object-fit: cover;"></div>
           <?php echo '<div class="col-2">'. $product['description'] . '</div>';
           echo '<div class="col-2">'. $product['price'] . '</div>';
           ?>
            <div class="col-1">
              <a href="update.php?id=<?= $product['id'] ?>" class="btn btn-info">Ред.</a>
            </div>
           <div class="col-1">
               <form action="delete.php?id=<?= $product['id'] ?>" class="" method="post" onsubmit="return confirm('Ви впевнені у видаленні товару?');">
                   <input type="hidden" name="id" value="<?= $product['id'] ?>">
                   <button type="submit" class="btn btn-danger ">Del</button>
               </form>
           </div>
                <?php
       }
       echo '</div>';
   } else {echo "Записи  в таблиці відсутні";}
    $conn->close();
    include "footer.php";
   ?>
