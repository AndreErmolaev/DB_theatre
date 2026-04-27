<?php
session_start();
require_once 'Setup.php';
if (!isset($_SESSION['idUs']) || !isset($_GET['id_ticket'])) 
{
    header("Location: index.php");
    exit;
}

$id_t = (int)$_GET['id_ticket'];
$id_cl = $_SESSION['idUs'];

$conn->query("CREATE TABLE IF NOT EXISTS cart_temp (
    id_ticket INT PRIMARY KEY,
    id_client INT NOT NULL,
    created_at DATETIME NOT NULL
) ENGINE=MEMORY");

$check = $conn->query("SELECT status FROM ticket WHERE id_ticket = $id_t");
$ticket_data = $check->fetch_assoc();

if ($ticket_data && $ticket_data['status'] === 'Свободен') 
{
    $conn->query("INSERT INTO cart_temp (id_ticket, id_client, created_at) 
                  VALUES ($id_t, $id_cl, NOW())");
    
    $conn->query("UPDATE ticket SET status = 'Забронирован' WHERE id_ticket = $id_t");
    header("Location: " . $_SERVER['HTTP_REFERER']);
} 
else
    echo "Этот билет уже недоступен для бронирования!";
exit;
