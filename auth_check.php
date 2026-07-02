<?php
# Проверка авторизации
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id'])) {
    # Редирект на главную, так как вход теперь через модалку
    header("Location: index.php");
    exit();
}
?>