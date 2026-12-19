<?php
session_start();

// Vaciar y destruir la sesión actual
$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;
