<?php
session_start();
require_once 'Setup.php';


if (!isset($_SESSION['id_emp']) || $_SESSION['role'] !== 'employ') 
{
    header("Location: index.php");
    exit;
}

$id_emp = $_SESSION['id_emp'];

// Обработка оформления
if (isset($_POST['do_offer'])) 
{
    $id_t = (int)$_POST['id_ticket'];
    $conn->query("UPDATE ticketcli SET status_offer = 'Оформлен' WHERE id_ticket = $id_t");
    $conn->query("INSERT INTO ticketemp (id_emp, id_ticket) VALUES ($id_emp, $id_t)");

    header("Location: emp_tickets.php");
    exit;
}

// Обработка отказа (удаление)
if (isset($_POST['do_reject'])) 
{
    $id_t = (int)$_POST['id_ticket'];
    $conn->query("DELETE FROM ticketcli WHERE id_ticket = $id_t");

    header("Location: emp_tickets.php");
    exit;
}

$sql_orders = "SELECT tc.id_ticket, cl.surname, cl.name, p.title as play_title, t.price
        FROM ticketcli tc
        JOIN client cl ON tc.id_client = cl.id_cl
        JOIN ticket t ON tc.id_ticket = t.id_ticket
        JOIN showplay sp ON t.id_show = sp.id_show
        JOIN play p ON sp.id_play = p.id_play
        WHERE tc.status_offer = 'На оформлении'";

$res_orders = $conn->query($sql_orders);
$orders = $res_orders->fetch_all(MYSQLI_ASSOC);

$sql_done = "SELECT t.id_ticket, p.title as play_title, t.price, sp.show_date, sp.show_time
             FROM ticketemp te
             JOIN ticket t ON te.id_ticket = t.id_ticket
             JOIN showplay sp ON t.id_show = sp.id_show
             JOIN play p ON sp.id_play = p.id_play
             WHERE te.id_emp = $id_emp
             ORDER BY t.id_ticket DESC";

$res_done = $conn->query($sql_done);
$done_tickets = $res_done->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель сотрудника</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div style="background-color: #2A7080; text-align: center">
        <img src="logo.png" alt="Логотип театра" width="300" style="padding-bottom: 20px;">
    </div>
    
    <div style="background: #2A7080; color: whitesmoke; padding: 20px; text-align: center;">
        <h2 style="color: whitesmoke;">Сотрудник: <?php echo htmlspecialchars($_SESSION['user_login']); ?></h2>
        <a href="index.php?logout=1" style="color: whitesmoke;">Выйти из системы</a>
    </div>

    <div style="max-width: 1000px; margin: 20px auto; padding: 20px;">
        
        <h3>Билеты на оформлении (новые заявки)</h3>
        <table border="1" cellpadding="10" style="margin-bottom: 50px;">
            <tr style="background: #f4f4f4;">
                <th>ID</th>
                <th>Клиент</th>
                <th>Спектакль</th>
                <th>Цена</th>
                <th>Действие</th>
            </tr>
            <?php if (!empty($orders)): ?>
                <?php foreach ($orders as $item): ?>
                <tr>
                    <td><?php echo $item['id_ticket']; ?></td>
                    <td><?php echo htmlspecialchars($item['surname']) . " " . htmlspecialchars($item['name']); ?></td>
                    <td><?php echo htmlspecialchars($item['play_title']); ?></td>
                    <td><?php echo $item['price']; ?> руб.</td>
                    <td>
                        <form method="post" action="" style="display: flex; gap: 5px;">
                            <input type="hidden" name="id_ticket" value="<?php echo $item['id_ticket']; ?>">
                            <button type="submit" name="do_offer" style="background: #2A9000; color: white; border: none; padding: 5px 10px; cursor: pointer;">
                                Оформить
                            </button>
                            <button type="submit" name="do_reject" style="background: #FF0000; color: white; border: none; padding: 5px 10px; cursor: pointer;">
                                Отказать в оформлении
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" align="center">Нет активных заявок</td></tr>
            <?php endif; ?>
        </table>

        <hr>

        <h3>Оформленные билеты</h3>
        <table border="1" cellpadding="10">
            <tr style="background: #2A7080; color: white;">
                <th>ID Билета</th>
                <th>Спектакль</th>
                <th>Дата и время показа</th>
                <th>Цена</th>
            </tr>
            <?php if (!empty($done_tickets)): ?>
                <?php foreach ($done_tickets as $done): ?>
                <tr>
                    <td><?php echo $done['id_ticket']; ?></td>
                    <td><?php echo htmlspecialchars($done['play_title']); ?></td>
                    <td>
                        <?php echo date('d.m.Y', strtotime($done['show_date'])); ?> 
                        <?php echo date('H:i', strtotime($done['show_time'])); ?>
                    </td>
                    <td><b><?php echo $done['price']; ?> руб.</b></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4" align="center">Вы еще не оформили ни одного билета</td></tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
