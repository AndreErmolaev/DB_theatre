<?php
    require_once "Setup.php";
    require_once "begin.php";

    if (!isset($_SESSION['idUs'])) 
    {
        header("Location: index.php");
        exit;
    }

    $id_cl = $_SESSION['idUs'];

    $conn->query("CREATE TABLE IF NOT EXISTS cart_temp (
        id_ticket INT PRIMARY KEY,
        id_client INT NOT NULL,
        created_at DATETIME NOT NULL
    ) ENGINE=MEMORY");

    // АВТОМАТИЧЕСКАЯ ПРОВЕРКА ВРЕМЕНИ ПРИ ЗАГРУЗКЕ СТРАНИЦЫ
    // Ищем все билеты, бронь которых истекла (более 5 минут)
    $expired_res = $conn->query("SELECT id_ticket FROM cart_temp WHERE created_at < NOW() - INTERVAL 5 MINUTE");

    if ($expired_res && $expired_res->num_rows > 0) 
    {
        while ($row = $expired_res->fetch_assoc()) 
        {
            $id_expired = $row['id_ticket'];
            $conn->query("UPDATE ticket SET status = 'Свободен' WHERE id_ticket = $id_expired");
            $conn->query("DELETE FROM cart_temp WHERE id_ticket = $id_expired");
        }
        header("Location: cart_php.php");
        exit;
    }

    if (isset($_POST['delete_one'])) 
    {
        $id_t = (int)$_POST['id_t'];
        $conn->query("DELETE FROM cart_temp WHERE id_ticket = $id_t AND id_client = $id_cl");
        $conn->query("UPDATE ticket SET status = 'Свободен' WHERE id_ticket = $id_t");
        header("Location: cart_php.php");
        exit;
    }

    if (isset($_POST['confirm_buy'])) 
    {
        $check_fresh = $conn->query("SELECT id_ticket FROM cart_temp 
                                     WHERE id_client = $id_cl 
                                     AND created_at >= NOW() - INTERVAL 5 MINUTE");
        
        if ($check_fresh && $check_fresh->num_rows > 0) 
        {
            $res = $conn->prepare("INSERT INTO ticketcli (id_ticket, id_client, status_offer) VALUES (?, ?, 'На оформлении')");
            
            while ($row = $check_fresh->fetch_assoc()) 
            {
                $id_t = $row['id_ticket'];
                $res->bind_param("ii", $id_t, $id_cl);
                $res->execute();
                
                $conn->query("UPDATE ticket SET status = 'Продан' WHERE id_ticket = $id_t");
            }
            $res->close();
            
            $conn->query("DELETE FROM cart_temp WHERE id_client = $id_cl");
            
            header("Location: profile.php");
            exit;
        } 
        else
        {
            echo "Срок бронирования истек. Билеты возвращены в продажу";
            exit;
        }
    }

    $sql = "SELECT t.id_ticket, t.price, p.row_number, p.chair_number, p.sector, pl.title 
            FROM cart_temp ct
            JOIN ticket t ON ct.id_ticket = t.id_ticket
            JOIN place p ON t.id_place = p.id_place
            JOIN showplay sp ON t.id_show = sp.id_show
            JOIN play pl ON sp.id_play = pl.id_play
            WHERE ct.id_client = $id_cl";

    $res_cart = $conn->query($sql);
    $items = $res_cart->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Корзина</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div style="max-width: 900px; margin: 20px auto; padding: 20px; border: 1px solid #2A7080; border-radius: 8px;">
        <h1 align="center">Корзина</h1>
        <p style="color: #666; font-style: italic;">Срок бронирования билетов составляет 5 минут.</p>
        <table border="1" cellpadding="10" width="100%">
            <thead>
                <tr style="background: #2A7080; color: white;">
                    <th>Спектакль</th>
                    <th>Сектор / Ряд / Место</th>
                    <th>Цена</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($items)): 
                    $total_sum = 0;
                    foreach ($items as $item): 
                        $total_sum += $item['price']; ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['title']); ?></td>
                        <td><?php echo htmlspecialchars($item['sector']) . ", ряд " . $item['row_number'] . ", место " . $item['chair_number']; ?></td>
                        <td><b><?php echo number_format($item['price'], 2, '.', ''); ?> руб.</b></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="id_t" value="<?php echo $item['id_ticket']; ?>">
                                <button type="submit" name="delete_one" style="background: #a00; color: white; border: none; padding: 5px; cursor: pointer;">Удалить</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                    <tr style="background: #f4f4f4; font-weight: bold; font-size: 18px;">
                        <td colspan="2" align="right">ИТОГО К ОПЛАТЕ:</td>
                        <td><?php echo number_format($total_sum, 2, '.', ''); ?> руб.</td>
                        <td></td>
                    </tr>
                <?php else: ?>
                    <tr><td colspan="4" align="center">В корзине пока ничего нет или срок брони истёк</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if (!empty($items)): ?>
            <div style="margin-top: 30px; text-align: right;">
                <form method="post" action="">
                    <button type="submit" name="confirm_buy" style="background: #2A9000; color: white; padding: 10px 20px; border: none; font-weight: bold;">
                        Купить
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
