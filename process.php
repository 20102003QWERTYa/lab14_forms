<?php
require 'vendor/autoload.php';

use Respect\Validation\Validator as v;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    
    $errors = [];
    
    try {
        v::notEmpty()->setName('Ім\'я')->assert(trim($name));
    } catch (\Respect\Validation\Exceptions\ValidationException $e) {
        $errors[] = $e->getMessage();
    }
    
    try {
        v::notEmpty()->email()->setName('Email')->assert($email);
    } catch (\Respect\Validation\Exceptions\ValidationException $e) {
        $errors[] = $e->getMessage();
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