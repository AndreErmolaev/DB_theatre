<?php
require_once "Setup.php";
require_once "begin.php";

// Логика подсчета уникальных посещений (через сессию)
$filename = 'counter.txt';

// Проверяем, существует ли файл
if (!file_exists($filename)) {
    $fp = fopen($filename, "w");
    fputs($fp, "0");
    fclose($fp);
}

// Открываем файл для чтения и записи
$fp = fopen($filename, "r+");
// Блокируем файл для предотвращения одновременной записи несколькими пользователями
flock($fp, LOCK_EX);

$count = (int)fgets($fp, 1024);

// Увеличиваем счетчик только если в этой сессии пользователь еще не учитывался
if (!isset($_SESSION['has_visited'])) {
    $count++;
    $_SESSION['has_visited'] = true;
    
    // Перемещаем указатель в начало файла, записываем новое число и обрезаем остаток
    rewind($fp);
    fputs($fp, (string)$count);
    ftruncate($fp, strlen($count));
}

flock($fp, LOCK_UN);
fclose($fp);
?>
<html>
<head>
    <title>Театр</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2 style="text-align: center;">О театре</h2>
    <p>БДТ — один из первых театров, созданных после Октябрьской революции (1919 г.). На протяжении десятилетий — один из главных символов театральной культуры России. Театр прошел путь от «театра героической трагедии» до признанной вершины мирового психологического искусства. <br>Подъём на неё — золотой век БДТ, который неразрывно связан с именем великого режиссера Георгия Александровича Товстоногова, возглавлявшего театр с 1956 по 1989 год. Именно при нем сформировалась легендарная труппа и были заложены основные принципы работы.<br>Сегодня театр продолжает традиции классической школы, при этом активно экспериментируя с новыми формами и современной драматургией.</p>
    <br>
    
    <?php
        $result = $conn->query("SELECT * FROM scene");
        if(!$result)
        {
            die("Ошибка получения данных о сценах из БД!");
        }
        echo "<h2 style='text-align: center;'>Сцены театра</h2>";
        echo "<table>";
        while ($row = $result->fetch_assoc()) 
        {
            echo "<tr style='border-bottom: 5px solid #2A7080;'>";

            echo "<td style='vertical-align: top; padding-bottom: 10px;'>";
            echo "<img src='" . htmlspecialchars($row['photo']) . "' width='600' style='display: block; margin-bottom: 5px; margin-top: 5px; border: 2px solid #2A7080;'>";
            echo "<b style='font-size: larger; color: #2A7080;'><em>" . htmlspecialchars($row['title']) . "</b></em>";
            echo "</td>";

            echo "<td style='vertical-align: top; padding-bottom: 10px; padding-left: 20px; margin-bottom: 5px; margin-top: 5px; text-align: left'>";
            echo htmlspecialchars($row['description']);
            echo "</td>";

            echo "</tr>";
        }
        echo "</table>";
    ?>
    <br>
    <div style="text-align: center; margin-top: 20px;">
        <video width="640" height="360" controls>
            <source src="BDT.mp4" type="video/mp4">
            Браузер не поддерживает встроенные видео
        </video>
    </div>
    <br>

    <!-- Блок подсчета посещений -->
    <div style="text-align: center; padding: 20px; color: #2A7080; border-top: 1px solid #ccc;">
        <p>Количество уникальных посетителей: <b><?php echo $count; ?></b></p>
    </div>

</body>
</html>
