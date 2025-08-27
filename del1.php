<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "TZ";

    $conn = mysqli_connect($servername, $username, $password, $dbname);


    if (isset($_POST["id1"])) 
    {
        $id = $conn->real_escape_string($_POST["id1"]);
        $query = "DELETE FROM contacts WHERE id=('$id')";
        $conn->query($query);

        echo "Контакт успешно удален <br>";
        echo "<a href='index.php'>Назад</a>";
    }
?>