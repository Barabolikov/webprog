<?php
$severname="localhost";
$username="root";
$password="";
$dbname="vpr";


try {
    $conn = new mysqli($severname, $username, $password, $dbname);
}
catch (mysqli_sql_exception $e) {
    die ("Помилка з'єднання" . $e->getMessage());
}
/*if ($conn->connect_error) {
echo "Конект до бази не вдалий";
} else {
echo "Конект успішний";
}*/
?>