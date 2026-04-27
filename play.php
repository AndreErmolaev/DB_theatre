<?php
    require_once "Setup.php";
    require_once "begin.php";

    $types_play_res = $conn->query("SELECT DISTINCT play_type FROM play ORDER BY play_type");
    if(!$types_play_res)
    {
        die("Ошибка получения данных из БД!");
    }
    $types_play = $types_play_res->fetch_all(MYSQLI_ASSOC);

    $type_selected = isset($_GET['type_play']) ? $_GET['type_play'] : '';
    $sort = (isset($_GET['sort']) && $_GET['sort'] === 'desc') ? 'DESC' : 'ASC';
    $field_sorted = (isset($_GET['field_sorted']) && in_array($_GET['field_sorted'], ['title', 'premiere_date', 'duration'])) ? $_GET['field_sorted'] : 'title';

    // Многотабличный запрос: Спектакли и Режиссеры
    $sql_query = "SELECT p.id_play, p.title, p.premiere_date, p.duration, p.acts_count, p.play_type, p.poster,
                   pr.surname as prod_surname, pr.name as prod_name, pr.patronymic as prod_patronymic
            FROM play p
            LEFT JOIN producer pr ON p.id_prod = pr.id_prod";

    $parameters = [];
    $types_parameters = "";

    if (!empty($type_selected)) 
    {
        $sql_query .= " WHERE p.play_type = ?";
        $parameters[] = $type_selected;
        $types_parameters .= "s";
    }

    $sql_query .= " ORDER BY $field_sorted $sort";

    $query_res = $conn->prepare($sql_query);
    if ($parameters) 
        $query_res->bind_param($types_parameters, ...$parameters);

    if (!$query_res->execute()) 
    {
        die("Ошибка получения данных из БД!");
    }

    $result = $query_res->get_result();
    $plays = $result->fetch_all(MYSQLI_ASSOC);
    $query_res->close();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Репертуар</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Репертуар</h1>
    
    <form method="get" action="" class="part_select">
        <label>Тип спектакля:
            <select name="type_play">
                <option value="">Все типы</option>
                <?php 
                    foreach ($types_play as $type) 
                    {
                        $selected = ($type_selected == $type['play_type']) ? 'selected' : '';
                        echo "<option value='{$type['play_type']}' $selected>" . htmlspecialchars($type['play_type']) . "</option>";
                    } 
                ?>
            </select>
        </label>

        <label>Сортировка по:
            <select name="field_sorted">
                <option value="title" <?php echo ($field_sorted == 'title' ? 'selected' : ''); ?>>Названию</option>
                <option value="premiere_date" <?php echo ($field_sorted == 'premiere_date' ? 'selected' : ''); ?>>Дате премьеры</option>
                <option value="duration" <?php echo ($field_sorted == 'duration' ? 'selected' : ''); ?>>Длительности</option>
            </select>
        </label>

        <label>Порядок сортировки:
            <select name="sort">
                <option value="asc" <?php echo ($sort == 'ASC' ? 'selected' : ''); ?>>По возрастанию</option>
                <option value="desc" <?php echo ($sort == 'DESC' ? 'selected' : ''); ?>>По убыванию</option>
            </select>
        </label>

        <button type="submit">Применить фильтры</button>
        <a href="play.php">Отменить фильтры</a>
    </form>
    <br>

    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>Постер</th>
                <th>Название</th>
                <th>Режиссер</th>
                <th>Количество актов</th>
                <th>Длительность</th>
                <th>Дата премьеры</th>
                <th>Тип</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($plays) > 0): ?>
                <?php foreach ($plays as $play): ?>
                    <tr>
                        <td align="center">
                            <?php echo !empty($play['poster']) ? '<img src="' . htmlspecialchars($play['poster']) . '" width="300">' : 'Ошибка загрузки' ?>
                        </td>
                        <td align="center">
                            <a href="play_details.php?id=<?php echo $play['id_play']; ?>"  class='post-link'>
                                <em><b><?php echo htmlspecialchars($play['title']); ?></b></em>
                            </a>
                        </td>
                        <td>
                            <?php echo (!empty($play['prod_surname']) ? htmlspecialchars($play['prod_surname'] . " " . $play['prod_name'] . " " . $play['prod_patronymic']) : 'Не указан'); ?>
                        </td>
                        <td><?php echo $play['acts_count']; ?></td>
                        <td><?php echo htmlspecialchars($play['duration']); ?></td>
                        <td><?php echo date('d.m.Y', strtotime($play['premiere_date'])); ?></td>
                        <td><?php echo htmlspecialchars($play['play_type']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" align="center">Нет спектаклей, удовлетворяющих условиям</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
