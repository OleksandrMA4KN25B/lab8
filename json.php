<?php
// Вказуємо браузеру, що це JSON-дані
header('Content-Type: application/json');

// Читаємо дані з локального файлу (імітація бази даних Лаб №6) [cite: 109]
// Якщо файлу users.json немає, створимо масив вручну
if (file_exists('users.json')) {
    echo file_get_contents('users.json');
} else {
    $mock_data = [
        ["name" => "Іван Іванов", "email" => "ivan@test.com", "answer" => "Так"],
        ["name" => "Марія Петрівна", "email" => "maria@test.com", "answer" => "Ні"]
    ];
    echo json_encode($mock_data);
}
?>