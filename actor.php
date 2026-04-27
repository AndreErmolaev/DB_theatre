<?php
    require_once "Setup.php";
    require_once "begin.php";

    $all_actors_res = $conn->query("SELECT id_act, CONCAT_WS(' ', surname, name, patronymic) as fio FROM actor ORDER BY surname, name");
    if (!$all_actors_res) 
    { 
        die("Ошибка получения данных из БД!"); 
    }

    $all_actors = $all_actors_res->fetch_all(MYSQLI_ASSOC);
    $all_prods_res = $conn->query("SELECT id_prod, CONCAT_WS(' ', surname, name, patronymic) as fio FROM producer ORDER BY surname, name");
    if (!$all_prods_res) 
    { 
        die("Ошибка получения данных из БД!"); 
    }
    $all_prods = $all_prods_res->fetch_all(MYSQLI_ASSOC);
    $selected_actor_id = isset($_GET['actor_id']) ? (int)$_GET['actor_id'] : '';
    $selected_prod_id = isset($_GET['prod_id']) ? (int)$_GET['prod_id'] : '';
    $sql_act = "SELECT id_act, surname, name, patronymic, photo FROM actor";
    $params_act = [];
    if (!empty($selected_actor_id))
    {
        $sql_act .= " WHERE id_act = ?";
        $params_act[] = $selected_actor_id;
    }
    $sql_act .= " ORDER BY surname";
    $res_act = $conn->prepare($sql_act);
    if ($params_act) 
    { 
        $res_act->bind_param("i", ...$params_act);
    }
    if (!$res_act->execute()) 
    {
        die("Ошибка получения данных из БД!");
    }
    $actors_ = $res_act->get_result();
    $actors = $actors_->fetch_all(MYSQLI_ASSOC);

    $sql_prod = "SELECT id_prod, surname, name, patronymic, photo FROM producer";
    $params_prod = [];
    if (!empty($selected_prod_id)) 
    {
        $sql_prod .= " WHERE id_prod = ?";
        $params_prod[] = $selected_prod_id;
    }
    $sql_prod .= " ORDER BY surname, name";
    $res_prod = $conn->prepare($sql_prod);
    if ($params_prod) 
    { 
        $res_prod->bind_param("i", ...$params_prod);
    }
    if (!$res_prod->execute()) 
    {
        die("Ошибка получения данных из БД!");
    }
    $producers_ = $res_prod->get_result();
    $producers = $producers_->fetch_all(MYSQLI_ASSOC);

    // Функция для вывода сетки фотографий людей
    function renderPeopleTable($people, $id_field, $link_page) 
    {
        if (empty($people)) 
        {
            echo "<p style='text-align:center;'>Записи не найдены</p>";
            return;
        }
        $cols = 4; // Количество человек в ряд
        echo "<table border='0' cellpadding='15'>";
        $count = 0;
        foreach ($people as $person) 
        {
            if ($count % $cols == 0) 
                echo "<tr>";
            
            $photo = $person['photo'];
            $full_fio = trim($person['surname'] . " " . $person['name'] . " " . $person['patronymic']);
            
            echo "<td width='25%' style='vertical-align: top;'>";
            echo "<div style='margin-bottom: 20px;'>";
            echo "<img src='".htmlspecialchars($photo)."' width='160' height='220' style='object-fit: cover; border: 1px solid #2A7080;'><br>";
            echo "<a href='" . htmlspecialchars($link_page) . "?id=" . htmlspecialchars($person[$id_field]) . "' class='post-link'>";
            echo htmlspecialchars($full_fio);
            echo "</a>";
            echo "</div>";
            echo "</td>";
            
            $count++;
            if ($count % $cols == 0) 
                echo "</tr>";
        }
        // Заполняем пустые ячейки в последнем ряду
        if ($count % $cols != 0) 
        {
            while ($count % $cols != 0) 
            { 
                echo "<td></td>";
                $count++; 
             }
            echo "</tr>";
        }
        echo "</table>";
    }
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Люди театра</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div style="max-width: 1000px; margin: 0 auto; padding: 20px;">
        <h1>Люди театра</h1>

        <form method="get" action="">
            <label>Выбор актёра:
                <select name="actor_id" style="padding: 5px; margin-right: 15px;">
                    <option value="">Все актёры</option>
                    <?php foreach ($all_actors as $a): ?>
                        <?php $sel = ($selected_actor_id == $a['id_act']) ? "selected" : ""; ?>
                        <option value="<?php echo htmlspecialchars($a['id_act']); ?>" <?php echo $sel; ?>>
                            <?php echo htmlspecialchars($a['fio']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>Выбор режиссёра: 
                <select name="prod_id" style="padding: 5px; margin-right: 15px;">
                    <option value="">Все режиссёры</option>
                    <?php foreach ($all_prods as $p): ?>
                        <?php $sel = ($selected_prod_id == $p['id_prod']) ? "selected" : ""; ?>
                        <option value="<?php echo htmlspecialchars($p['id_prod']); ?>" <?php echo $sel; ?>>
                            <?php echo htmlspecialchars($p['fio']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <button type="submit" style="padding: 5px 15px; background: #2A7080; color: whitesmoke;">Показать</button>
            <a href="actor.php" style="margin-left: 10px; color: #2A7080;">Сбросить</a>
        </form>

        <h2>Актёры</h2>
        <?php renderPeopleTable($actors, 'id_act', 'actor_card.php'); ?>

        <div style="margin: 40px 0; border-top: 2px solid #2A7080;"></div>

        <h2>Режиссёры</h2>
        <?php renderPeopleTable($producers, 'id_prod', 'producer_card.php'); ?>
    </div>
</body>
</html>
