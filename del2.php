<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "TZ";

    $conn = mysqli_connect($servername, $username, $password, $dbname);


    if (isset($_POST["id2"])) 
    {
        $id = $conn->real_escape_string($_POST["id2"]);
        $query = "DELETE FROM deal WHERE id=('$id')";
        $conn->query($query);

        echo "Сделка успешно удалена <br>";
        echo "<a href='index.php'>Назад</a>";
    }
?>