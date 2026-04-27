<?php
session_start();
require_once 'Setup.php';

// Выход из аккаунта
if (isset($_GET['logout'])) 
{
    unset($_SESSION['idUs']);
    unset($_SESSION['user_login']);
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<style>
    .auth-container {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #2A7080;
        padding: 10px;
        border-radius: 5px;
        border: 1px solid whitesmoke;
        font-size: 14px;
    }
    .auth-container input {
        padding: 5px;
        margin-bottom: 5px;
        width: 120px;
        display: block;
    }
    .auth-container button, .auth-container a.btn {
        padding: 5px 10px;
        background: #2A9000;
        color: whitesmoke;
        border: none;
        text-decoration: none;
        font-size: 1px solid whitesmoke;
        display: inline-block;
    }
    .auth-container a.logout-btn {
        background: #2A9000;
    }
</style>

<div class="auth-container">
    <?php if (isset($_SESSION['idUs'])): ?>
        <!-- Вид для авторизованного пользователя -->
        <span style="color: whitesmoke; font-size: large;">Здравствуйте, <b><?php echo htmlspecialchars($_SESSION['user_login']); ?></b>!</span>
        <br><br>
        <a href="?logout=1" class="post-link" style="color: whitesmoke;">Выход</a>
        <a href="profile.php" class="post-link" style="color: whitesmoke;">Личный кабинет</a><br><br>
        <a href="cart_php.php"class="post-link" style="color: whitesmoke;">Корзина</a>

    <?php else: ?>
        <!-- Вид для гостя -->
        <div class="auth-container-inner">
            <a href="login_handler.php" style="background: #2A9000; color: whitesmoke; padding: 5px 10px; text-decoration: none; display: inline-block; margin-bottom: 5px;">Авторизация</a>
            <a href="register.php" class="post-link" style="color: whitesmoke;" id="reg_link">Регистрация</a><br><br>

            <div style="display: flex; justify-content: center; margin-right: 0;">
                <label style="color: whitesmoke;">
                    <input type="radio" name="user_role_nav" value="client" checked onclick="toggleReg(true)">Пользователь
                </label>
                <label style="color: whitesmoke;">
                    <input type="radio" name="user_role_nav" value="employ" onclick="toggleReg(false)">Сотрудник
                </label>
            </div>
        </div>
    <?php endif; ?>

    <script>
        function toggleReg(show) 
        {
            const regLink = document.getElementById('reg_link');
            if (show) 
                regLink.style.display = 'inline-block';
            else 
                regLink.style.display = 'none';
        }
    </script>
</div>

<!-- Блок навигации -->
<div style="background-color: #2A7080; text-align: center" >
    <img src="logo.png" alt="Логотип театра" width="300" style="padding-bottom: 20px;">
</div>
<div class="nav">
    <a href="index.php">Главная</a>
    <a href="play.php">Репертуар</a>
    <a href="afisha.php">Афиша</a>
    <a href="actor.php">Люди театра</a>
    <a href="contact.php">Контакты</a>
</div>
