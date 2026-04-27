<?php
session_start();
require_once 'Setup.php';

if (!isset($_SESSION['idUs'])) exit;

$id_cl = $_SESSION['idUs'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    $surname = trim($_POST['surname']);
    $name = trim($_POST['name']);
    $patronymic = trim($_POST['patronymic']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $login = trim($_POST['login']);
    $password = trim($_POST['password']);

    $res = $conn->prepare("UPDATE client SET surname=?, name=?, patronymic=?, phone=?, email=?, login=?, password=? WHERE id_cl=?");
    $res->bind_param("sssssssi", $surname, $name, $patronymic, $phone, $email, $login, $password, $id_cl);

    if ($res->execute()) 
        $_SESSION['user_login'] = $login; // Обновляем логин в сессии на случай его смены
    else 
    {
        die ("Ошибка обновления данных!");
    }
}
header("Location: profile.php");
exit;
?>
