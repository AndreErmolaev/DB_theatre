<?php
require_once 'Setup.php';
require_once 'begin.php';

if (isset($_POST['auth'])) 
{
    $login = $_POST['login'];
    $password = $_POST['password'];
    $role = $_POST['user_role']; 

    if ($role === 'employ') 
    {
        $que = $conn->prepare("SELECT id_emp, login, password FROM employ WHERE login = ?");
        $que->bind_param("s", $login);
        $que->execute();
        $res = $que->get_result();

        if ($res->num_rows === 1) 
        {
            $user = $res->fetch_assoc();
            if ($password === $user['password']) 
            {
                $_SESSION['id_emp'] = $user['id_emp'];
                $_SESSION['user_login'] = $user['login'];
                $_SESSION['role'] = 'employ';
                header("Location: emp_tickets.php");
                exit;
            }
        }
    } 
    else 
    {
        $que = $conn->prepare("SELECT id_cl, login, password FROM client WHERE login = ?");
        $que->bind_param("s", $login);
        $que->execute();
        $res = $que->get_result();

        if ($res->num_rows === 1) 
        {
            $user = $res->fetch_assoc();
            if ($password === $user['password']) 
            {
                $_SESSION['idUs'] = $user['id_cl'];
                $_SESSION['user_login'] = $user['login'];
                $_SESSION['role'] = 'client';
                header("Location: index.php");
                exit;
            }
        }
            
    }
    $_SESSION['error'] = "Неверный логин или пароль!";
    header("Location: login_handler.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Авторизация</title>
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
        .error-msg { color: red; text-align: center; margin-bottom: 10px; font-weight: bold; }
        .role-selection { margin: 15px 0; text-align: center; }
        .role-selection label { display: inline; font-weight: normal; margin: 0 10px; }
        .role-selection input { width: auto; }
    </style>
</head>
<body>

    <div class="reg-form">
        <h2>Авторизация</h2>

        <?php 
            if (isset($_SESSION['error'])) 
            {
                echo '<div class="error-msg">' . $_SESSION['error'] . '</div>';
                unset($_SESSION['error']);
            }
        ?>

        <form action="" method="post">
            <label>Логин:</label>
            <input type="text" name="login" required>

            <label>Пароль:</label>
            <input type="password" name="password" required>

            <div class="role-selection">
                <label><input type="radio" name="user_role" value="client" checked>Клиент</label>
                <label><input type="radio" name="user_role" value="employ">Сотрудник</label>
            </div>

            <button type="submit" name="auth" style="align-content: center;">Войти</button>
        </form>
    </div>

</body>
</html>
