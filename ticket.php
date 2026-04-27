<?php
    require_once "Setup.php";
    require_once "begin.php";

    if (isset($_GET['id'])) 
    {

        $id_show = (int)$_GET['id'];

        // --- БЛОК АВТОМАТИЧЕСКОЙ ПРОВЕРКИ ВРЕМЕНИ (5 МИНУТ) ---
        $expired_res = $conn->query("SELECT id_ticket FROM cart_temp WHERE created_at < NOW() - INTERVAL 5 MINUTE");

        if ($expired_res && $expired_res->num_rows > 0) 
        {
            while ($row = $expired_res->fetch_assoc()) 
            {
                $id_expired = $row['id_ticket'];
                $conn->query("UPDATE ticket SET status = 'Свободен' WHERE id_ticket = $id_expired");
                $conn->query("DELETE FROM cart_temp WHERE id_ticket = $id_expired");
            }      
            header("Location: ticket.php?id=" . $id_show . (isset($_GET['sector_filter']) ? "&sector_filter=".$_GET['sector_filter'] : ""));
            exit;
        }

        $id_show = (int)$_GET['id'];

        $info_res = $conn->query("SELECT p.title, sp.show_date, sp.show_time, sc.scheme, sc.title as scene_title
                               FROM showplay sp
                               LEFT JOIN play p ON sp.id_play = p.id_play
                               LEFT JOIN scene sc ON sp.id_scene = sc.id_scene
                               WHERE sp.id_show = $id_show");
        
        if (!$info_res || $info_res->num_rows == 0) 
        {
            die("Показ не найден!");
        }
        $info = $info_res->fetch_assoc();

        $res_enum = $conn->query("SHOW COLUMNS FROM place LIKE 'sector'");
        $row_enum = $res_enum->fetch_assoc();
        preg_match("/^enum\((.*)\)$/", $row_enum['Type'], $matches);
        $sectors = explode(",", str_replace("'", "", $matches[1]));

        $sector_selected = isset($_GET['sector_filter']) ? $_GET['sector_filter'] : '';
        
        $sort_field = (isset($_GET['sort']) && $_GET['sort'] === 'price') ? 't.price' : 'p.sector'; 
        $sort_order = (isset($_GET['order']) && $_GET['order'] === 'desc') ? 'DESC' : 'ASC';

        $sql_tickets = "SELECT t.id_ticket, t.price, p.row_number, p.chair_number, p.sector
                        FROM ticket t
                        JOIN place p ON t.id_place = p.id_place
                        WHERE t.id_show = $id_show AND t.status = 'Свободен'";
        
        $parameters = [];
        $types = "";

        if (!empty($sector_selected)) 
        {
            $sql_tickets .= " AND p.sector = ?"; 
            $parameters[] = $sector_selected;
            $types .= "s";
        }
        $sql_tickets .= " ORDER BY $sort_field $sort_order, p.row_number ASC, p.chair_number ASC";

       $query = $conn->prepare($sql_tickets);

        if ($parameters) 
            $query->bind_param($types, ...$parameters);

        $query->execute();
        $result = $query->get_result();
        $tickets = $result->fetch_all(MYSQLI_ASSOC);
    } 
    else 
        die("Показ не выбран!");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Выбор билетов</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div style="text-align: center;">
        <h1>Билеты на спектакль «<?php echo htmlspecialchars($info['title']); ?>»</h1>
        <p align="center">
            <b>Зал:</b> <?php echo htmlspecialchars($info['scene_title']); ?> | 
            <b>Дата начала:</b> <?php echo date('d.m.Y', strtotime($info['show_date'])); ?> | 
            <b>Время начала:</b> <?php echo date('H:i', strtotime($info['show_time'])); ?>
        </p>

        <div>
            <h3>Схема зала</h3>
            <?php if (!empty($info['scheme'])): ?>
                <img src="<?php echo htmlspecialchars($info['scheme']); ?>" alt="Схема зала" style="max-width: 500px; border: 2px solid #2A7080;">
            <?php else: ?>
                <p>Схема зала временно недоступна</p>
            <?php endif; ?>
            <br><br>
        </div>

        <div>
            <form method="get" action="" class="part-select">
                <input type="hidden" name="id" value="<?php echo $id_show; ?>">
                
                <label>Сектор:</label>
                <select name="sector_filter">
                    <option value="">Все сектора</option>
                    <?php foreach ($sectors as $s): ?>
                        <option value="<?php echo $s; ?>" <?php echo ($sector_selected == $s ? 'selected' : ''); ?>>
                            <?php echo $s; ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Сортировать по:</label>
                <select name="sort">
                    <option value="sector" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'sector' ? 'selected' : ''); ?>>Сектору</option>
                    <option value="price" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'price' ? 'selected' : ''); ?>>Цене</option>
                </select>

                <select name="order">
                    <option value="asc" <?php echo (isset($_GET['order']) && $_GET['order'] == 'asc' ? 'selected' : ''); ?>>По возрастанию</option>
                    <option value="desc" <?php echo (isset($_GET['order']) && $_GET['order'] == 'desc' ? 'selected' : ''); ?>>По убыванию</option>
                </select>
                
                <button type="submit">Применить</button>
                
                <a href="ticket.php?id=<?php echo $id_show; ?>">
                    Сбросить фильтры
                </a>
            </form>
        </div>
        <br>

        <table border="1" cellpadding="10" >
            <thead>
                <tr>
                    <th>Сектор</th>
                    <th>Ряд</th>
                    <th>Место</th>
                    <th>Цена</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tickets)): ?>
                    <?php foreach ($tickets as $t): ?>
                        <tr>
                            <td><b><?php echo htmlspecialchars($t['sector']); ?></b></td>
                            <td><?php echo $t['row_number']; ?></td>
                            <td><?php echo $t['chair_number']; ?></td>
                            <td>
                                <?php echo $t['price']; ?> руб.
                            </td>
                            <td>
                                <?php if (isset($_SESSION['idUs'])): ?>
                                    <a href="add_to_cart.php?id_ticket=<?php echo $t['id_ticket']; ?>">
                                        В корзину
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" align="center">Билетов по выбранным критериям нет</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
