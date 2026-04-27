<?php
    require_once "Setup.php";
    require_once "begin.php";

    if (isset($_GET['id'])) 
    {
        $id_play = (int)$_GET['id']; 

        $result = $conn->query("SELECT p.*, 
                       CONCAT(pr.surname, ' ', pr.name, ' ', pr.patronymic) as prod_fio 
                FROM play p
                LEFT JOIN producer pr ON p.id_prod = pr.id_prod 
                WHERE p.id_play = $id_play");


        if ($result && $result->num_rows > 0) 
        {
            $play = $result->fetch_assoc();
            $res_roles = $conn->query("SELECT
                           r.id_role, r.title as role_title, r.description as role_desc,
                           GROUP_CONCAT(CONCAT(a.surname, ' ', a.name, ' ', a.patronymic,' (', a.photo, ')') SEPARATOR '|') as actors_info
                    FROM role r
                    LEFT JOIN actorrole ar ON r.id_role = ar.id_role
                    LEFT JOIN actor a ON ar.id_act = a.id_act WHERE r.id_play=$id_play GROUP BY r.id_role");
             if (!$res_roles) 
            {
                die("Ошибка получения данных о ролях спектакля!");
            }
            $roles = $res_roles->fetch_all(MYSQLI_ASSOC);
        }
        else 
        {
            echo "<br>Спектакль не найден!</br>";
        }
    } 
    else 
    {
        echo "<br>Ошибка! Код спектакля не указан!</br>";
    }
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>О спектакле</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
        if (isset($play))
        {
            echo "<h1>" . htmlspecialchars($play['title']) . "</h1>";
            echo "<table><tr><td>";
            echo "<img src='" . htmlspecialchars($play['poster']) . "' width='400' style='display: block; margin: 5px; border: 2px solid #2A7080;'>";  
            echo "<table border='1'>";

            echo "<tr><th style='color: black; background-color: white;'>Количество актов</th>";
            echo "<td>" . htmlspecialchars($play['acts_count']) . "</td></tr>";


            echo "<tr><th style='color: black; background-color: white;'>Длительность</th>";
            echo "<td>" . htmlspecialchars($play['duration']) . "</td></tr>";

            echo "<tr><th style='color: black; background-color: white;'>Дата премьеры</th>";
            echo "<td>" . date('d.m.Y', strtotime($play['premiere_date'])) . "</td></tr>";

            echo "<tr><th style='color: black; background-color: white;'>Тип</th>";
            echo "<td>" . htmlspecialchars($play['play_type']) . "</td></tr>";

            echo "<tr><th style='color: black; background-color: white;'>Режиссёр</th>";
            echo "<td>" . htmlspecialchars($play['prod_fio']) . "</td></tr>";
            echo "</table>";
            echo "</td>";

            echo "<td style='vertical-align: top; text-align: left; padding: 5px;'>";
            echo htmlspecialchars($play['description']);
            echo "</td>";
            echo "</tr>";

            echo "</table><br>";
        }
    ?>
    
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th width="50%">Роль</th>
                <th width="50%">Исполнители</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($roles)): ?>
                <?php foreach ($roles as $index => $item): ?>
                    <tr>
                        <td>
                            <b><?php echo htmlspecialchars($item['role_title']); ?></b><br>
                            <?php echo htmlspecialchars($item['role_desc']); ?>
                        </td>
                        <td>
                            <?php 
                            if (!empty($item['actors_info'])) 
                            {
                                $actors = explode('|', $item['actors_info']);
                                foreach ($actors as $actor_str) 
                                {
                                    if (preg_match('/(.*)\((.*)\)/', $actor_str, $matches)) 
                                    {
                                        $fio = trim($matches[1]);
                                        $photo = trim($matches[2]);
                                        
                                        echo "<div style='margin: 10px; text-align:center; vertical-align: middle;'>";
                                        echo "<img src='".htmlspecialchars($photo)."' width='80' style='border-radius:50%; border: 2px solid #2A7080;'><br>";
                                        echo htmlspecialchars($fio);
                                        echo "</div>";
                                    }
                                }
                            } 
                            else 
                                echo "Исполнители не назначены";
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="2" align="center">Нет данных для отображения</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
