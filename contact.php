<?php
require_once "Setup.php";
require_once "begin.php";

$message_sent = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    $name = trim($_POST['user_name']);
    $email = trim($_POST['user_email']);
    $message = trim($_POST['user_message']);

    if (!empty($name) && !empty($email) && !empty($message)) 
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) 
        {
            $to = "andryushka.ermolaev.91@gmail.com"; 
            $subject = "Новое сообщение от зрителя: $name";
            
            $body = "Имя: $name\n";
            $body .= "Email: $email\n\n";
            $body .= "Сообщение:\n$message";

            $headers = "From: andryushka.ermolaev.91@gmail.com\r\n";
            $headers .= "Reply-To: $email\r\n";
            $headers .= "Content-Type: text/plain; charset=utf-8\r\n";

            if (mail($to, $subject, $body, $headers)) 
            {
                $message_sent = true;
            } 
            else 
            {
                $error = "Ошибка при отправке через почтовый сервер!";
            }
        }
        else 
        {
            $error = "Некорректный формат Email!";
        }
    } 
    else 
    {
        $error = "Пожалуйста, заполните все поля!";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Контакты театра</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-box { background: #f4f4f4; padding: 20px; border-radius: 8px; border: 1px solid #2A7080; }
        .form-box input, .form-box textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; box-sizing: border-box; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>
        <h1>Контакты</h1>
            <p style="text-align: center;"><b>Телефон:</b> +7 (812) 000-00-00<br>
            <b>Email:</b> info@theater-name.ru</p>
        <table>
        <tr>
        <td>
            <img src="addr_Main.png" width="600" height="400" alt="Схема проезда" 
                     style="display: block; border: 2px solid #2A7080; object-fit: cover;">
            <b>Адрес:</b> г. Санкт-Петербург, Набережная реки Фонтанки, д. 65
        </td>
        <td>
            <img src="addr_Small.png" width="600" height="400" alt="Схема проезда" 
                     style="display: block; border: 2px solid #2A7080; object-fit: cover;">
            <b>Адрес:</b> г. Санкт-Петербург, Площадь Старого Театра, д. 1
        </td>
        </tr>
        <p style="text-align: center;"><b>ИНН: </b>7808004288<br>
        <b>ОГРН: </b>1037843003747</p>
        </table>
        <br><br>
        <h3>Форма обратной связи</h3>
        <div class="form-box"> 
            <?php if ($message_sent): ?>
                <p class="success">Ваше сообщение успешно отправлено</p>
            <?php else: ?>
                <?php if ($error): ?>
                    <p class="error"><?php echo $error; ?></p>
                <?php endif; ?>

                <form method="post" action="">
                    <label>Ваше имя:</label>
                    <input type="text" name="user_name" required pattern="^[A-Za-zА-Яа-яЁё\s]+$">
                    
                    <label>Ваш Email:</label>
                    <input type="email" name="user_email" required>
                    
                    <label>Сообщение:</label>
                    <textarea name="user_message" rows="5" minlength="10" required></textarea>
                    
                    <button type="submit">Отправить сообщение</button>
                    <button type="reset">Очистить</button>
                </form>
            <?php endif; ?>
        </div>
</body>
</html>
