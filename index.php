<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <title>Document</title>
    <?php
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "TZ";

        $conn = mysqli_connect($servername, $username, $password, $dbname);
    ?>
</head>
<body>
    <div class="menu">
        <button onclick="toggleElement1()" class="menubtn" id="btn1" style="background-color: eaf186;">Контакты</button>
        <button onclick="toggleElement2()" class="menubtn" id="btn2">Сделки</button>
    </div>

    <div id="elementToHide1">
        <div class="content">
            <center>
                <table>
                    <tr>
                        <th><h2>Контакты</h2></th>
                    </tr>
                </table>
            </center>

            <a href="indexA1.php" class="admbtn1">Добавить</a>
            <br> <br>
            <?php
                $sql = "SELECT id, name, surname FROM contacts";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) 
                {
                    echo "<table>";

                    while($row = $result->fetch_assoc()) 
                    {
                        echo "<tr>";
                            echo "<form action='about.php' method='post'>";
                                echo "<input type='hidden' name='contact' value=". $row["id"] .">";
                                echo "<td><input type='submit' value='Подробнее'></td>";
                                echo "<td class='cnt'>" . $row["name"] . " " . $row["surname"] ."</td>";
                            echo "</form>";
                        echo "</tr>";
                    }

                    echo "</table>";
                } 
                else 
                {
                    echo "0 результатов";
                }
            ?>
        </div>
    </div>

    <div id="elementToHide2" class="hidden">
        <div class="content">
            <center>
                <table>
                    <tr>
                        <th><h2>Сделки</h2></th>
                    </tr>
                </table>
            </center>

            <a href="indexA1.php" class="admbtn1">Добавить</a> 
            <br> <br>

            <?php
                $sql = "SELECT id, name, summ FROM deal";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) 
                {
                    echo "<table>";

                    while($row = $result->fetch_assoc()) 
                    {
                        echo "<tr>";
                            echo "<form action='about2.php' method='post'>";
                                echo "<input type='hidden' name='contact' value=". $row["id"] .">";
                                echo "<td><input type='submit' value='Подробнее'></td>";
                                echo "<td class='cnt'>" . $row["name"] . "</td>";
                            echo "</form>";
                        echo "</tr>";
                    }

                    echo "</table>";
                } 
                else 
                {
                    echo "0 результатов";
                }
            ?>
        </div>
    </div>

    <script>
        function toggleElement1() 
        {
            var element = document.getElementById("elementToHide1");
            element.classList.remove("hidden");

            var element = document.getElementById("elementToHide2");
            element.classList.add("hidden");

            var element = document.getElementById("btn1");
            element.style.backgroundColor = 'eaf186';

            var element = document.getElementById("btn2");
            element.style.backgroundColor = 'whitesmoke';
        };

        function toggleElement2() 
        {
            var element = document.getElementById("elementToHide2");
            element.classList.remove("hidden");

            var element = document.getElementById("elementToHide1");
            element.classList.add("hidden");

            var element = document.getElementById("btn2");
            element.style.backgroundColor = 'eaf186';

            var element = document.getElementById("btn1");
            element.style.backgroundColor = 'whitesmoke';
        };
    </script>
</body>
</html>