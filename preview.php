<?php
// Отримуємо дані зі свого власного скрипта 
// Важливо: вказуй повний шлях до свого локального сервера
$local_url = "http://localhost/lab8/json.php"; 
$my_json = file_get_contents($local_url);
$my_data = json_decode($my_json, true);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна 8 - Бонус</title>
    <style>
        table { border-collapse: collapse; width: 100%; border: 2px solid blue; }
        th, td { border: 1px solid #ccc; padding: 10px; }
        th { background-color: #eef; }
    </style>
</head>
<body>
    <h1>Дані з власного API (json.php)</h1>
    <table>
        <tr><th>Користувач</th><th>Email</th></tr>
        <?php foreach ($my_data as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= htmlspecialchars($item['email']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>