<link rel="stylesheet" type="text/css" href="css/style.css">
<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "TZ";

    $conn = mysqli_connect($servername, $username, $password, $dbname);

    $id = $conn->real_escape_string($_POST["contact"]);
    $sql = "SELECT id, name, surname FROM contacts WHERE id=('$id')";
    $result = $conn->query($sql);

    if ($result->num_rows > 0)
    {
        echo "<div class='content'>";
                echo "<form action='del1.php' method='post'>";
                    echo "<input type='hidden' name='id1' value=". $id .">";
                    echo "<input type='submit' value='Удалить' class='admbtn2'>";
                echo "</form>";
                echo "<input type='submit' value='Изменить' class='admbtn3'>";
            echo "<table>";
                echo "<tr><th>ID</th><th>Имя</th><th>Фамилия</th></tr>";
                while($row = $result->fetch_assoc()) 
                {
                    echo "<tr><td>" . $row["id"]. "</td><td>" . $row["name"]. "</td><td>" . $row["surname"]. "</td></tr>";
                }   
            echo "</table>";
            echo "<br><a href='index.php' class='admbtn4'>Назад</a>";
        echo "</div>";   
    }
?>