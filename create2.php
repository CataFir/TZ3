<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "TZ";

    $conn = mysqli_connect($servername, $username, $password, $dbname);


    if (isset($_POST["name2"]) && isset($_POST["summ"])) 
    {
        $name = $conn->real_escape_string($_POST["name2"]);
        $summ = $conn->real_escape_string($_POST["summ"]);
        $query = "INSERT INTO deal(name, summ) VALUES ('$name', '$summ')";
        $conn->query($query);

        echo "Сделка успешно добавлена <br>";
        echo "<a href='index.php'>Назад</a>";
    }
?>