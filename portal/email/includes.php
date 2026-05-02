<?php
error_reporting(0);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../../../db/constants.php";
if($pageactive == false) {
    header('HTTP/1.0 404 Forbidden');
    die();
}

if($_SESSION['blacklisted'] != 'nope') {
    header('HTTP/1.0 404 Forbidden');
    die();
}
