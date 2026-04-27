<?php
require_once "Setup.php";
require_once "begin.php";

    if (isset($_GET['id'])) 
    {
        $id_act = (int)$_GET['id'];
        $result = $conn->query("SELECT * FROM actor WHERE id_act = $id_act");
        if ($result && $result->num_rows > 0) 
        {
            $actor = $result->fetch_assoc();

            $sql_roles = "SELECT r.title as role_title, p.title as play_title, p.id_play 
                          FROM actorrole ar
                          JOIN role r ON ar.id_role = r.id_role
                          JOIN play p ON r.id_play = p.id_play
                          WHERE ar.id_act = $id_act
                          ORDER BY p.title";
            
            $res_roles = $conn->query($sql_roles);
            $roles = $res_roles->fetch_all(MYSQLI_ASSOC);
        } 
        else 
        {
            die("Актер не найден!");
        }
    } 
    else 
    {
        die("Ошибка! Код актера не указан!");
    }
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Подробнее об актёре</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1><?php echo htmlspecialchars($actor['surname'] . " " . $actor['name'] . " " . $actor['patronymic']); ?></h1>

    <table border="0" cellpadding="10">
        <tr>
            <td >
                <img src="<?php echo htmlspecialchars($actor['photo']); ?>" alt="Фотография актёра" width="300" 
                     style="display: block; border: 2px solid #2A7080;">
                
                <table border="1">
                    <tr>
                        <th style='color: black; background-color: white;'>Дата рождения</th>
                        <td>
                            <?php echo !empty($actor['birthday']) ? date('d.m.Y', strtotime($actor['birthday'])) : 'не указана'; ?>
                        </td>
                    </tr>
                </table>
            </td>
            <td style="vertical-align: top; text-align: left;">
                <p>
                    <?php echo htmlspecialchars($actor['biography']); ?>
                </p>
            </td>
        </tr>
    </table>

    <br>
    <h2>Роли в спектаклях</h2>
    <table border="1" cellpadding="10">
        <thead>
            <tr style="background-color: #2A7080; color: white;">
                <th width="50%">Спектакль</th>
                <th width="50%">Роль</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($roles)): ?>
                <?php foreach ($roles as $item): ?>
                    <tr>
                        <td>
                            <?php echo htmlspecialchars($item['play_title']); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($item['role_title']); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="2" align="center">Актер пока не участвует в спектаклях</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
