<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: ./");
    exit(0);
}

require_once '../db/constants.php';

$username = $_POST['username'];
$password = $_POST['password'];

if($adminusername == $username && $adminpassword == $password) {
    $_SESSION['admin'] = 'yessir';
    header("Location: ./panel/");
} else {
    header("Location: ./");
    exit(0);
}
