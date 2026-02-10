<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Стартова сторінка</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="container">
    <h4>Підрахунок сторінка 2 сума чисел</h4>
   <?php
     $x='undefined';
     $y="undefined";
     if(isset($_GET["x"])) $x=$_GET["x"];
     if(isset($_GET["y"])) $y=$_GET["y"];
     $suma=$x + $y;
     echo "x=$x  y=$y сума = $suma";
   ?>

</body>
</html>
