<?php
require __DIR__ . '/../includes/app.php';

if (validar_post()) {
    $_SESSION = [];
    session_destroy();
}
header('Location: login.php');
