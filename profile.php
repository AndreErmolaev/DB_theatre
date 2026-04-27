<?php
require_once "Setup.php";
require_once "Begin.php";

if (!isset($_SESSION['idUs'])) 
{
    header("Location: index.php");
    exit;
}

$id_cl = $_SESSION['idUs'];

if (isset($_POST['delete_ticket'])) {
    $id_tkt = $_POST['id_ticket'];
    $conn->query("DELETE FROM ticketcli WHERE id_ticket = $id_tkt AND id_client = $id_cl");
    header("Location: profile.php");
    exit;
}

$user_res = $conn->query("SELECT * FROM client WHERE id_cl = $id_cl");
$user_data = $user_res->fetch_assoc();

// Добавили tc.id_ticket в выборку
$tickets_sql = "SELECT tc.id_ticket, p.title as play_title, sp.show_date, sp.show_time, 
                       t.price, pl.row_number, pl.chair_number, pl.sector, tc.status_offer
                FROM ticketcli tc
                JOIN ticket t ON tc.id_ticket = t.id_ticket
                JOIN showplay sp ON t.id_show = sp.id_show
                JOIN play p ON sp.id_play = p.id_play
                JOIN place pl ON t.id_place = pl.id_place
                WHERE tc.id_client = $id_cl
                ORDER BY sp.show_date DESC";

$tickets_res = $conn->query($tickets_sql);
$my_tickets = $tickets_res->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .profile-container { width: 1000px; margin: 20px auto; }
        .edit-form-box { background: #f4f4f4; padding: 20px; border-radius: 8px; border: 1px solid #2A7080; max-width: 600px; margin: 0 auto 40px auto; }
        .edit-form-box input { width: 100%; padding: 8px; margin: 5px 0 15px 0; display: block; box-sizing: border-box; }
        .edit-form-box label { font-weight: bold; font-size: 14px; }
        .ticket-card { border: 1px solid #ccc; padding: 10px; margin-bottom: 15px; border-left: 5px solid #2A7080; background: #fff; position: relative; }
        .btn-del { background: #ff4d4d; color: white; border: none; padding: 5px 10px; cursor: pointer; float: right; }
    </style>
</head>
<body>
    <div class="profile-container">
        <h1 align="center">Личный кабинет</h1>

        <div class="edit-form-box">
            <h3 align="center">Личные данные</h3>
            <form action="update_profile.php" method="post">
                <label>Фамилия:</label>
                <input type="text" name="surname" value="<?php echo htmlspecialchars($user_data['surname']); ?>" required pattern="^[A-Za-zА-Яа-яЁё\s]+$" >
                <label>Имя:</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($user_data['name']); ?>" required pattern="^[A-Za-zА-Яа-яЁё\s]+$" >
                <label>Отчество:</label>
                <input type="text" name="patronymic" value="<?php echo htmlspecialchars($user_data['patronymic']); ?>" pattern="^[A-Za-zА-Яа-яЁё\s]+$" >
                <label>Телефон:</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($user_data['phone']); ?>" required pattern="[0-9]{11}">
                <label>Email:</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user_data['email']); ?>" required >
                <label>Логин:</label>
                <input type="text" name="login" value="<?php echo htmlspecialchars($user_data['login']); ?>" required>
                <label>Пароль:</label>
                <input type="text" name="password" minlength="10" value="<?php echo htmlspecialchars($user_data['password']); ?>" required>
                <button type="submit">Обновить профиль</button>
            </form>
        </div>

        <div style="max-width: 800px; margin: 0 auto;">
            <h3 align="center">Купленные билеты</h3>
            <?php if (!empty($my_tickets)): ?>
                <div align="center">
                    <button id="showTicketsBtn" onclick="document.getElementById('ticketsWrapper').style.display='block'; this.style.display='none'; document.getElementById('hideTicketsBtn').style.display='inline-block';">
                        Просмотр купленных билетов
                    </button>
                    <button id="hideTicketsBtn" style="display: none;" onclick="document.getElementById('ticketsWrapper').style.display='none'; this.style.display='none'; document.getElementById('showTicketsBtn').style.display='inline-block';">
                        Скрыть список
                    </button>
                </div>
                
                <div id="ticketsWrapper" style="display: none; margin-top: 20px;">
                    <?php 
                    $total_sum = 0;
                    foreach ($my_tickets as $tk): 
                        $total_sum += $tk['price'];
                    ?>
                        <div class="ticket-card">
                            <form method="post" style="display:inline;">
                                <input type="hidden" name="id_ticket" value="<?php echo $tk['id_ticket']; ?>">
                                <button type="submit" name="delete_ticket" class="btn-del">Удалить</button>
                            </form>
                            <b style="font-size: 18px; color: #2A7080;"><?php echo htmlspecialchars($tk['play_title']); ?></b><br>
                            <b>Дата:</b> <?php echo date('d.m.Y', strtotime($tk['show_date'])); ?> | 
                            <b>Время:</b> <?php echo date('H:i', strtotime($tk['show_time'])); ?><br>
                            <span><?php echo $tk['sector']; ?>, ряд <?php echo $tk['row_number']; ?>, место <?php echo $tk['chair_number']; ?></span><br>
                            <b>Стоимость: <?php echo $tk['price']; ?> руб.</b>
                            <em>Статус: <?php echo $tk['status_offer']; ?></em>
                            <hr style="border: 0; border-top: 2px solid #2A7080; margin: 10px 0;">
                        </div>
                    <?php endforeach; ?>
                    
                    <div style="text-align: right; font-size: 20px; font-weight: bold; color: #2A7080; margin-top: 20px; padding: 10px; border-top: 2px solid #2A7080;">
                        Итоговая сумма: <?php echo $total_sum; ?> руб.
                    </div>
                </div>
            <?php else: ?>
                <p style="color: #666; text-align: center;">Нет купленных билетов</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
