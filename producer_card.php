<?php
    require_once "Setup.php";
    require_once "begin.php";

    if (isset($_GET['id'])) 
    {
        $id_prod = (int)$_GET['id'];
        $result = $conn->query("SELECT * FROM producer WHERE id_prod = $id_prod");
        if ($result && $result->num_rows > 0) 
        {
            $producer = $result->fetch_assoc();

            $sql_plays = "SELECT id_play, title, premiere_date 
                          FROM play 
                          WHERE id_prod = $id_prod 
                          ORDER BY premiere_date DESC";
            
            $res_plays = $conn->query($sql_plays);
            $plays = $res_plays->fetch_all(MYSQLI_ASSOC);
        } 
        else 
        {
            die("Режиссёр не найден!");
        }
    } 
    else 
    {
        die("Ошибка! Код режиссёра не указан!");
    }
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Подробнее о режиссёре</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1><?php echo htmlspecialchars($producer['surname'] . " " . $producer['name'] . " " . $producer['patronymic']); ?></h1>

    <table border="0" cellpadding="10">
        <tr>
            <td>
                <img src="<?php echo htmlspecialchars($producer['photo']); ?>" width="300" alt="Фотография режиссёра" 
                     style="display: block; border: 2px solid #2A7080;">
                
                <table border="1">
                    <tr>
                        <th style='color: black; background-color: white;'>Дата рождения</th>
                        <td>
                            <?php echo !empty($producer['birthday']) ? date('d.m.Y', strtotime($producer['birthday'])) : 'не указана'; ?>
                        </td>
                    </tr>
                </table>
            </td>
            <td style="vertical-align: top; text-align: left;">
                <p>
                    <?php echo htmlspecialchars($producer['biography']); ?>
                </p>
            </td>
        </tr>
    </table>

    <br>
    <h2>Постановки</h2>
    <table border="1" cellpadding="10">
        <thead>
            <tr style="background-color: #2A7080; color: white;">
                <th>Название спектакля</th>
                <th>Дата премьеры</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($plays)): ?>
                <?php foreach ($plays as $item): ?>
                    <tr>
                        <td>
                            <b>
                                <?php echo htmlspecialchars($item['title']); ?>
                            </b>
                        </td>
                        <td align="center">
                            <?php echo date('d.m.Y', strtotime($item['premiere_date'])); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" align="center">У этого режиссёра пока нет постановок</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
