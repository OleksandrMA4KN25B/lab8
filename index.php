<?php
// 1. Отримуємо дані (зміни на URL ВНТУ, коли будеш здавати)
// Для тесту зараз візьмемо твій локальний файл users.json
$json_data = file_get_contents('users.json'); 
$users = json_decode($json_data, true);

// Якщо хочеш спробувати з сервера ВНТУ, розкоментуй рядок нижче:
// $json_data = file_get_contents("http://lab.vntu.org/api-server/lab8.php?user=student&pass=p@ssword");
// $users = json_decode($json_data, true);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <style>
        table { width: 100%; border-collapse: collapse; font-family: sans-serif; }
        th, td { border: 1px solid #333; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
    </style>
</head>
<body>
    <h1 style="text-align:center;">Результати взаємодії з REST API</h1>
    <table>
        <thead>
            <tr>
                <th>Ім'я (Name)</th>
                <th>Електронна пошта (Email)</th>
                <th>Місто (City)</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['name'] ?? 'Немає даних') ?></td>
                    <td><?= htmlspecialchars($user['email'] ?? 'Немає даних') ?></td>
                    <td><?= htmlspecialchars($user['address']['city'] ?? 'Не вказано') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="3" style="text-align:center;">Помилка завантаження даних</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>