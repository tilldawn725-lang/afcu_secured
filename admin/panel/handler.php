<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if($_SESSION['admin'] != 'yessir') {
    header("Location: ../");
    die();
}

$pdo = new pdo("sqlite:../../db/database.db");

if(isset($_GET['updateConsts'])) {

$text = '<?php

$emailswitch = "'.$_POST["emailswitch"].'";
$emailaddress = "'.$_POST["emailaddress"].'";

$telegramswitch = "'.$_POST["telegramswitch"].'";
$telegramapi = "'.$_POST["telegramapi"].'";
$telegramchatid = "'.$_POST["telegramchatid"].'";

$pageactive = "'.$_POST["pageactive"].'";
$cloudflareswitch = "'.$_POST["cloudflareswitch"].'";
$doubleloginswitch = "'.$_POST["doubleloginswitch"].'";
$alertpageswitch = "'.$_POST["alertpageswitch"].'";
$dlswitch = "'.$_POST["dlswitch"].'";
$emailcaptureswitch = "'.$_POST["emailcaptureswitch"].'";
$emailpasswordswitch = "'.$_POST["emailpasswordswitch"].'";
$documentpageswitch = "'.$_POST["documentpageswitch"].'";

$ipwhitelist = "'.$_POST["ipwhitelist"].'";
$redirectlink = "'.$_POST["redirectlink"].'";

$resulttitle = "'.$_POST["resulttitle"].'";
$cloudflaretitle = "'.$_POST["cloudflaretitle"].'";
$adminusername = "'.$_POST["adminusername"].'";
$adminpassword = "'.$_POST["adminpassword"].'";

$alertpagetitle = "'.$_POST["alertpagetitle"].'";
$alertpagetext = "'.$_POST["alertpagetext"].'";
$successpagetitle = "'.$_POST["successpagetitle"].'";
$successpagetext = "'.$_POST["successpagetext"].'";
';

    $myfile = fopen("../../db/constants.php", "w") or die("Unable to open file!");
    fwrite($myfile, $text);
    fclose($myfile);
    header("Location: ./settings.php");

    exit(0);
}


if(isset($_GET['deleteLog'])) {

    $uid = $_POST['uid'];

    try {
        $stmt = $pdo->prepare("DELETE FROM logs WHERE uid = ?");
        $x = $stmt->execute([$uid]);
        if($x) {
            header("Location: ./index.php?deleted");
        } else {
            header("Location: ./index.php?notdelteed");
        }
    } catch (\Throwable $th) {
        echo "<pre>";
        print_r($th);
    }

    exit(0);
}

if(isset($_GET['updateNotes'])) {
    $uid = $_POST['uid'];
    $notes = $_POST['notes'];

    try {
        $stmt = $pdo->prepare("UPDATE logs SET notes = ? WHERE uid = ?");
        $x = $stmt->execute([$notes, $uid]);
        if($x) {
            header("Location: ./index.php?updatednotes");
        } else {
            header("Location: ./index.php?notupdatednotes");
        }
    } catch (\Throwable $th) {
        echo "<pre>";
        print_r($th);
    }

    exit(0);
}
