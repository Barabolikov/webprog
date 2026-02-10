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
    <h1>Робота з функціями</h1>
    <?php
    function hello()
    {
        echo "Привіт";
    }
    hello();

    function helloPerson($name)
    {
        echo ("<br> Привіт-".$name);
    }

    helloPerson("Група - 731");

    function helloPers($name="Student")
    {
        echo ("<br> Привіт-".$name);
    }

    helloPers();
    helloPers("Реальне ім'я");

    function dopName($name)
    {
        $dn=$name." Довопнено";
        return $dn;
    }

    echo (dopName("<br> Кирило"));

   ?>
</body>
</html>
