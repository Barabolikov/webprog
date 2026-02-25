<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Стартова сторінка</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <h4>Створення класі. Робота з об'єктами </h4>
    <?php
        class People
        {
            //властивості
            var $name="Людина";
            var $energy;

            //методи
            function Vivid()
            {
                print ("Ім'я".$this->name);
            }
        }

        $p1=new People();
        $p1->name="Клим";
        $p1->energy=1000;
        $p1->Vivid();
    ?>

</body>
</html>
