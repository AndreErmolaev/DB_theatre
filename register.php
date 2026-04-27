<?php
require_once 'Setup.php';
require_once 'begin.php';

if (isset($_POST['do_register'])) 
{
    $surname = trim($_POST['surname']);
    $name = trim($_POST['name']);
    $patronymic = trim($_POST['patronymic']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $login = trim($_POST['login']);
    $password = trim($_POST['password']);
    $user_captcha = trim($_POST['captcha']);
    
    if ($user_captcha === "12345") 
    {
        $check_user = $conn->prepare("SELECT login, email, phone FROM client WHERE login = ? OR email = ? OR phone = ?");
        $check_user->bind_param("sss", $login, $email, $phone);
        $check_user->execute();
        $res = $check_user->get_result();

        if ($res->num_rows > 0) 
        {
            $existing = $res->fetch_assoc();
            if ($existing['login'] === $login) $msg = "Этот логин уже занят!";
            elseif ($existing['email'] === $email) $msg = "Этот Email уже зарегистрирован!";
            else $msg = "Этот номер телефона уже используется!";
            $_SESSION['error'] = $msg;
        } 
        else 
        {
            $sql = "INSERT INTO client (surname, name, patronymic, phone, email, login, password) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            
            $que = $conn->prepare($sql);
            $que->bind_param("sssssss", $surname, $name, $patronymic, $phone, $email, $login, $password);

            if ($que->execute()) 
            {
                $_SESSION['idUs'] = $conn->insert_id;
                $_SESSION['user_login'] = $login;
            
                header("Location: profile.php");
                exit; 
            } 
            else 
            {
                die ("Ошибка регистрации!");
            }
        }
    }
    else
    {
         $_SESSION['error'] = "Неверная капча!";
    }
}
?>


<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .reg-form {
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            border: 2px solid #2A7080;
            border-radius: 8px;
        }
        .reg-form h2 { text-align: center; color: #2A7080; }
        .reg-form label { display: block; margin-top: 10px; font-weight: bold; }
        .reg-form input { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; border: 1px solid #ccc; }
    </style>
</head>
<body>

    <div class="reg-form">
        <h2>Регистрация</h2>
        <form action="" method="post">
            <label>Фамилия:</label>
            <input type="text" name="surname" required pattern="^[A-Za-zА-Яа-яЁё\s]+$" >

            <label>Имя:</label>
            <input type="text" name="name" required pattern="^[A-Za-zА-Яа-яЁё\s]+$" >

            <label>Отчество:</label>
            <input type="text" name="patronymic" required pattern="^[A-Za-zА-Яа-яЁё\s]+$" >

            <label>Телефон:</label>
            <input type="tel" name="phone" required pattern="[0-9]{11}">

            <label>Email:</label>
            <input type="email" name="email" required>

            <hr>

            <label>Логин:</label>
            <input type="text" name="login" required>

            <label>Пароль:</label>
            <input type="password" name="password"  required minlength="10"> 

            <img style="border: 1px solid gray;" src="bg_capcha.jpg" width="120" height="40"/><br>
            <input type="text" name="captcha" placeholder="Проверочный код" required="required">

            <br><br>
            <button type="submit" name="do_register">Зарегистрироваться</button>
        </form>
        <?php 
            if ($_SESSION['error'])
            {
                echo $_SESSION['error'];
                unset($_SESSION['error']);
            }
        ?>
    </div>
</body>
</html>
