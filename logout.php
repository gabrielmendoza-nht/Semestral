<?php
require_once __DIR__ . '/config/config.php';

Sesion::logout();

header('Location: ' . BASE_URL . 'login.php');
exit;
