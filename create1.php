<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "TZ";

    $conn = mysqli_connect($servername, $username, $password, $dbname);


    if (isset($_POST["name"]) && isset($_POST["surname"])) 
    {
        $name = $conn->real_escape_string($_POST["name"]);
        $surname = $conn->real_escape_string($_POST["surname"]);
        $query = "INSERT INTO contacts(name, surname) VALUES ('$name', '$surname')";
        $conn->query($query);

        echo "Контакт успешно добавлен <br>";
        echo "<a href='index.php'>Назад</a>";
    }
?>