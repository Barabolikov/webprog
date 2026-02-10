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
    <h1>Робота з масивами </h1>
    <?php
    $cars = array("Volvo", "BMW", "Toyota");

    for ($i=0; $i<count($cars);$i++){
        echo ($cars[$i]."<br>");
    }

    foreach ($cars as $car) {
        echo ($car."<br>");
    }
    //ассоціатиний масив

    $student = array("Maks"=>"22", "Volodimir"=>"12", "Petr"=>"33");
     foreach ($student as $st => $st_value) {
         echo ("<br> Key-".$st." Value-".$st_value);
     }


   ?>
</body>
</html>
