<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>

        .input-container {
            margin-left: 30px;
        }

        .text {
            font-size: 24px;
            font-weight: bold;
            margin: 60px;
        }

        table {
            border-collapse: separate;
            border-spacing: 3px;
            margin: 20px;
            border: 2px solid black;
        }

        th, td {
                   border: 2px solid black;
            padding: 10px;
            text-align: center;
            width: 40px;
            height: 40px;
        }

        th {
            background-color: yellow;
            font-weight: bold;
        }

        td.green-bg {
            background-color: green;
        }

        td.blue-bg {
            background-color: blue;
        }

        td.pink-bg {
            background-color: pink;
        }
    </style>
    <title>Таблица умножения</title>
</head>
<body>

<span class="text">Введите размерность таблицы</span>

<form method="post">
    <div class="input-container">
    Горизонталь <input type="number" id="rows" name="rows" required> Вертикаль
    <input type="number" id="columns" name="columns" required> Горизонталь
    <button type="submit">Отправить
    </div>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rows = (int)$_POST["rows"];
    $columns = (int)$_POST["columns"];

    echo "<table>";

    for ($i = 0; $i <= $rows; $i++) {
        echo "<tr>";

        for ($j = 0; $j <= $columns; $j++) {
            if ($i == 0 && $j == 0) {
                echo "<th></th>";
            } elseif ($i == 0 || $j == 0) {
                echo "<th style='background-color: yellow; font-weight: bold;'>".($i + $j)."</th>";
            } else {
                $product = $i * $j;
                $class = $product % 2 == 0 ? 'green-bg' : 'blue-bg';
                if ($i == $j && $rows == $columns) {
                    $class .= ' pink-bg';
                }
                echo "<td class='$class'>$product</td>";
            }
        }

        echo "</tr>";
    }

    echo "</table>";
}
?>
</body>
</html>
