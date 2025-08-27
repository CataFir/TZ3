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
                        <th><h2>Добавление контакта</h2></th>
                    </tr>
                </table>
            </center>

            <form action="create1.php" method="post">
                <p>Имя:
                <input type="text" name="name"></p>
                <p>Фамилия:
                <input type="text" name="surname"></p>
                <input type="submit" value="Добавить" class="admbtn1">
                <a href='index.php' class='admbtn2'>Назад</a>
            </form>
        </div>
    </div>

    <div id="elementToHide2" class="hidden">
        <div class="content">
            <center>
                <table>
                    <tr>
                        <th><h2>Добавление cделки</h2></th>
                    </tr>
                </table>
            </center>

            <form action="create2.php" method="post">
                <p>Наименование:
                <input type="text" name="name2" /></p>
                <p>Сумма:
                <input type="number" name="summ" /></p>
                <input type="submit" value="Добавить" class="admbtn1">
                <a href='index.php' class='admbtn2'>Назад</a>
            </form>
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