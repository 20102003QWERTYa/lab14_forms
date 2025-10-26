<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    
    $errors = [];
    
    // Валідація імені
    if (empty(trim($name))) {
        $errors[] = "Ім'я не може бути порожнім.";
    }
    
    // Валідація email
    if (empty($email)) {
        $errors[] = "Email не може бути порожнім.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Некоректний формат email.";
    }
    
    if (!empty($errors)) {
        echo "<h1>Помилки:</h1><ul>";
        foreach ($errors as $error) {
            echo "<li>" . htmlspecialchars($error) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<h1>Дякуємо, " . htmlspecialchars($name) . "!</h1>";
        echo "<p>Ваш email: " . htmlspecialchars($email) . "</p>";
    }
} else {
    echo "<h1>Форма не надіслана.</h1>";
    echo "<p><a href='form.html'>Повернутися до форми</a></p>";
}
?>