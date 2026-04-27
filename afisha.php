<?php
    require_once "Setup.php";
    require_once "begin.php";

    $scenes_res = $conn->query("SELECT id_scene, title FROM scene ORDER BY title");
    if(!$scenes_res) 
    { 
        die("Ошибка получения данных из БД!"); 
    }
    $scenes = $scenes_res->fetch_all(MYSQLI_ASSOC);
    $scene_selected = isset($_GET['id_scene']) ? (int)$_GET['id_scene'] : '';
    $sort = (isset($_GET['sort']) && $_GET['sort'] === 'desc') ? 'DESC' : 'ASC';
    $field_sorted = (isset($_GET['field_sorted']) && in_array($_GET['field_sorted'], ['show_date', 'play_title'])) ? $_GET['field_sorted'] : 'show_date';

    $sql_query = "SELECT sp.id_show, sp.show_date, sp.show_time, sp.id_play,
                   s.title as scene_title, 
                   p.title as play_title, p.duration
            FROM showplay sp
            JOIN scene s ON sp.id_scene = s.id_scene
            JOIN play p ON sp.id_play = p.id_play";
    $parameters = [];
    $types_parameters = "";
    if (!empty($scene_selected)) {
        $sql_query .= " WHERE sp.id_scene = ?";
        $parameters[] = $scene_selected;
        $types_parameters .= "i";
    }
    $sql_query .= " ORDER BY $field_sorted $sort, sp.show_time ASC";
    $query_res = $conn->prepare($sql_query);
    if ($parameters) 
        $query_res->bind_param($types_parameters, ...$parameters);
    $query_res->execute();
    $shows = $query_res->get_result()->fetch_all(MYSQLI_ASSOC);
    $query_res->close();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Афиша</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .btn { display: inline-block; padding: 5px 10px; margin: 2px; text-decoration: none; color: white; border-radius: 3px; font-size: 13px; border:none;}
        .btn-cast { background-color: #2A7080; }
        .btn-tickets { background-color: #2A5000; }
        .cast-container { background-color: #f4f9fa; padding: 15px; border: 1px solid #2A7080; margin: 5px; border-radius: 5px; }
        .cast-item { display: flex; align-items: center; margin-bottom: 8px; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
    </style>
</head>
<body>
    <h1>Афиша</h1>
    
    <form method="get" action="" class="part_select">
        <label>Сцена:
            <select name="id_scene">
                <option value="">Все сцены</option>
                <?php foreach ($scenes as $scene): ?>
                    <option value="<?php echo $scene['id_scene'] ?>" <?= ($scene_selected == $scene['id_scene'] ? 'selected' : '') ?>>
                        <?php echo htmlspecialchars($scene['title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Сортировать по:
            <select name="field_sorted">
                <option value="show_date" <?php echo ($field_sorted == 'show_date' ? 'selected' : '') ?>>Дате</option>
                <option value="play_title" <?php echo ($field_sorted == 'play_title' ? 'selected' : '') ?>>Названию</option>
            </select>
        </label>
        <button type="submit">Применить</button>
        <a href="afisha.php">Сброс</a>
    </form>
    <br>

    <table border="1" cellpadding="10" width="100%">
        <thead>
            <tr>
                <th>Дата и время</th>
                <th>Спектакль</th>
                <th>Сцена</th>
                <th>Длительность</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($shows) > 0): ?>
                <?php foreach ($shows as $show): ?>
                    <tr>
                        <td>
                            <b><?php echo date('d.m.Y', strtotime($show['show_date'])) ?></b><br>
                            <?php echo date('H:i', strtotime($show['show_time'])) ?>
                        </td>
                        <td>
                            <a href="play_details.php?id=<?= $show['id_play'] ?>" class="post-link">
                                <b><?php echo htmlspecialchars($show['play_title']) ?></b>
                            </a>
                        </td>
                        <td><?php echo htmlspecialchars($show['scene_title']) ?></td>
                        <td><?php echo htmlspecialchars($show['duration']) ?></td>
                        <td>
                            <button type="button" class="btn btn-cast" onclick="toggleCast(<?php echo $show['id_show'] ?>)">Состав исполнителей</button>
                            <a href="ticket.php?id=<?php echo $show['id_show'] ?>" class="btn btn-tickets">Билеты</a>
                        </td>
                    </tr>
                    <!-- СКРЫТАЯ СТРОКА ДЛЯ ВЫВОДА СОСТАВА -->
                    <tr id="cast_row_<?php echo $show['id_show'] ?>" style="display: none;">
                        <td colspan="5">
                            <div id="cast_content_<?php echo $show['id_show'] ?>" class="cast-container">
                                Загрузка состава исполнителей...
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" align="center">Показов не запланировано</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <script>
    function toggleCast(id) 
    {
        const row = document.getElementById('cast_row_' + id);
        const container = document.getElementById('cast_content_' + id);

        if (row.style.display === 'none') 
        {
            row.style.display = 'table-row';
            // Загружаем данные, только если они еще не загружены
            if (container.innerText === 'Загрузка состава исполнителей...') 
            {
                fetch('get_cast.php?id=' + id).then(response => response.text()).then(data => container.innerHTML = data);
            }
        } 
        else 
        {
            row.style.display = 'none';
        }
    }
    </script>
</body>
</html>
