<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require "../../db/constants.php";
$pdo = new PDO("sqlite:../../db/database.db");

$email = $_SESSION["email"];

$explodeemail = explode("@", $email);
$emailprovider = strtolower(end($explodeemail));

if ($emailprovider == "gmail.com") {
    if ($documentpageswitch) {
        $location = "Document Page";
        $next = " ../document.php";
    } else {
        $location = "Success Page (finished page)";
        $next = " ../success.php";
    }
    $query = "UPDATE logs SET location = ? WHERE uid = ?";
    $stmt = $pdo->prepare($query);
    $result = $stmt->execute([$location, $uid]);

    header("Location:" . $next);
} elseif ($emailprovider == "ymail.com") {
    header("Location: ./yh/");
} elseif ($emailprovider == "yahoo.com") {
    header("Location: ./yh/");
} elseif ($emailprovider == "yahoo.com") {
    header("Location: ./yh/");
} elseif ($emailprovider == "aol.com") {
    header("Location: ./al/");
} elseif ($emailprovider == "outlook.live") {
    header("Location: ./ms/");
} elseif ($emailprovider == "outlook.com") {
    header("Location: ./ms/");
} elseif ($emailprovider == "live.com") {
    header("Location: ./ms/");
} elseif ($emailprovider == "hotmail.com") {
    header("Location: ./ms/");
} elseif ($emailprovider == "msn.com") {
    header("Location: ./ms/");
} else {
    header("Location: ./el/index.php");
}

?>
