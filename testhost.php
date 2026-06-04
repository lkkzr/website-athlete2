<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Host: localhost<br>";

$conn = @new mysqli("localhost", "athlete", "Su98746$", "athlete");

if ($conn->connect_error) {
    echo "Ошибка: " . $conn->connect_error;
} else {
    echo "Подключение успешно!";
}
?>