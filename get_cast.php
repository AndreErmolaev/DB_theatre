<?php
require_once "Setup.php";

if (isset($_GET['id'])) 
{
    $id_show = (int)$_GET['id'];
    $sql_cast = "SELECT DISTINCT r.title as role_title, 
                        CONCAT(a.surname, ' ', a.name, ' ', a.patronymic) as actor_fio,
                        a.photo
                 FROM ticket t
                 JOIN ticketactrole tar ON t.id_ticket = tar.id_ticket
                 JOIN role r ON tar.id_role = r.id_role
                 JOIN actor a ON tar.id_act = a.id_act
                 WHERE t.id_show = $id_show
                 ORDER BY r.title";
    $res_cast = $conn->query($sql_cast);
    if ($res_cast && $res_cast->num_rows > 0) 
    {
        echo "<h4>Состав исполнителей</h4>";
        while ($item = $res_cast->fetch_assoc()) 
        {
            echo "<div class='cast-item'>";
            echo "<img src='".htmlspecialchars($item['photo'])."' width='40' height='40' style='border-radius:50%; margin-right:10px; object-fit:cover;'>";
            echo "<span><b>".htmlspecialchars($item['role_title'])."</b> — ".htmlspecialchars($item['actor_fio'])."</span>";
            echo "</div>";
        }
    } 
    else 
    {
        echo "Информация о составе временно отсутствует.";
    }
}
?>
