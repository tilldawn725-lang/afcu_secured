<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if($_SESSION['admin'] != 'yessir') {
        header("Location: ../");
        die();
    }

    $pdo = new pdo("sqlite:../../db/database.db");

    $stmt = $pdo->prepare("SELECT * FROM logs WHERE username != ?");
    $stmt->execute(["⌛"]);
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM logs WHERE username != ?");
    $stmt->execute(["⌛"]);
    $logs_count = $stmt->fetchColumn();

    $realVisits = file_get_contents('../../db/visitors.txt');
    $botVisits = file_get_contents('../../db/bots.txt');
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Forest Panel</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous" />
        <link rel="stylesheet" href="./assets/css/style.css" />
    </head>
    <body>

        <div aria-live="polite" aria-atomic="true" class="position-relative">
            <div class="toast-container top-0 end-0 p-3">
                <div id="toast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="toast-header">
                        <div id="toast-status" class="toast-round info-bg"></div>
                        <strong id="toast-title" class="me-auto">Toast Title</strong>
                        <button id="toast-close" type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div id="toast-message" class="toast-body">
                        Toast Message
                    </div>
                </div>
            </div>
        </div>

        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Forest Panel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="./settings.php">Settings</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container mx-auto pt-5">
            <div class="grid-four">
                <div class="card">
                    <div class="card-body">
                        <h1 class="text-center">
                            <?=$logs_count?>
                        </h1>
                        <h4 class="text-center">
                            Total Logs
                        </h4>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h1 class="text-center">
                            <?=$botVisits?>
                        </h1>
                        <h4 class="text-center">
                            Bot Visits
                        </h4>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h1 class="text-center">
                            <?=$realVisits?>
                        </h1>
                        <h4 class="text-center">
                            Human Visits
                        </h4>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h1 class="text-center">
                            <?=$realVisits + $botVisits?>
                        </h1>
                        <h4 class="text-center">
                            Total Visits
                        </h4>
                    </div>
                </div>
            </div>

            <div class="result-grid pt-5">
                <?php

                    $slno = 1;
                    foreach ($logs as $value) {

                        $seconds = time() - $value['time'];
                        $hours = floor($seconds / 3600);

                        $remainingSeconds = $seconds % 3600;
                        $minutes = floor($remainingSeconds / 60);

                        $last_seen = $hours . " Hours and ".$minutes." minutes ago";
                        echo '
                            <div class="card">
                                <div class="card-body">
                                    <h4>
                                        #'.$slno.'
                                    </h4>

                                    <div class="result-text-base py-1">
                                        <p class="text-break">
                                            Username
                                        </p>
                                        <p>
                                            -
                                        </p>
                                        <p class="text-break copy-text text-right">
                                            '.$value['username'].'
                                        </p>
                                    </div>

                                    <div class="result-text-base py-1">
                                        <p class="text-break">
                                            Password
                                        </p>
                                        <p>
                                            -
                                        </p>
                                        <p class="text-break copy-text text-right">
                                            '.$value['password'].'
                                        </p>
                                    </div>

                                    <div class="result-text-base py-1">
                                        <p class="text-break">
                                            Email Address
                                        </p>
                                        <p>
                                            -
                                        </p>
                                        <p class="text-break copy-text text-right">
                                            '.$value['email_address'].'
                                        </p>
                                    </div>

                                    <div class="result-text-base py-1">
                                        <p class="text-break">
                                            IP
                                        </p>
                                        <p>
                                            -
                                        </p>
                                        <p class="text-break copy-text text-right">
                                            '.$value['ip'].'
                                        </p>
                                    </div>

                                    <div class="result-text-base py-1">
                                        <p class="text-break">
                                            Browser
                                        </p>
                                        <p>
                                            -
                                        </p>
                                        <p class="text-break copy-text text-right">
                                            '.$value['browser'].'
                                        </p>
                                    </div>

                                    <div class="result-text-base py-1">
                                        <p class="text-break">
                                            Notes
                                        </p>
                                        <p>
                                            -
                                        </p>
                                        <p class="text-break copy-text text-right">
                                            '.$value['notes'].'
                                        </p>
                                    </div>

                                    <div class="pt-4">
                                        <button data-bs-toggle="modal" data-bs-target="#modal-'.$value['uid'].'" class="btn btn-primary w-100">View More</button>
                                        <button data-bs-toggle="modal" data-bs-target="#delete-'.$value['uid'].'" type="button" class="btn btn-danger w-100 mt-3">Delete</button>
                                    </div>
                                </div>
                            </div>


                            <div class="modal fade" id="modal-'.$value['uid'].'" tabindex="-1" aria-labelledby="" aria-hidden="true">
                                <div class="modal-dialog modal-xl modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="">Log Data</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="grid-two">
                                                <div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Username
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['username'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Password
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['password'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Double Username
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['double_username'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Double Password
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['double_password'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Email Address
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['email_address'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Email Password
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['email_password'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Cardholder\'s name
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['cardholders_name'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Card Number
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['card_number'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Card Scheme
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['card_scheme'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Card Type
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['card_type'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Card Brand
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['card_brand'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Card Bank
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['card_bank'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Card URL
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['card_url'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Card Country
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['card_country'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            CVV
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['cvv'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Expiration Date
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['expiration_date'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            ATM Pin
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['atm_pin'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Full Name
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['full_name'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            DOB
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['dob'].'
                                                        </p>
                                                    </div>
                                                </div>

                                                <div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            SSN
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['ssn'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Dl Number
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['dl'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Address
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['address'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            City
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['city'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            State
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['state'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Zip Code
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['zip_code'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Phone Number
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['phone_number'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Last seen
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$last_seen.'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Location
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['location'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            IP Address
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['ip'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            IP - Country
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['ip_country'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            IP - State
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['ip_state'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            IP - City
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['ip_city'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            IP - ISP
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['ip_isp'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            UA
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['ua'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            OS
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['os'].'
                                                        </p>
                                                    </div>
                                                    <div class="result-text-base">
                                                        <p class="text-break">
                                                            Browser
                                                        </p>
                                                        <p>
                                                            -
                                                        </p>
                                                        <p class="text-break copy-text text-right">
                                                            '.$value['browser'].'
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            <div class="result-text-base">
                                                <p class="text-break">
                                                    Notes
                                                </p>
                                                <p>
                                                    -
                                                </p>
                                                <p class="text-break copy-text text-right">
                                                    '.$value['notes'].'
                                                </p>
                                            </div>
                                            <div>
                                                <form action="./handler.php?updateNotes" method="post">
                                                    <input name="uid" value="'.$value['uid'].'" hidden required />
                                                    <div class="input-group mb-3">
                                                        <span class="input-group-text" id="basic-addon1">Notes</span>
                                                        <input type="text" required value="'.$value['notes'].'" class="form-control" name="notes" placeholder="add notes">
                                                        <button type="submit" class="btn btn-primary">Update</button>
                                                    </div>
                                                </form>
                                            </div>
                                            <br>
                                            <div class="result-text-base">
                                                <p class="text-break">
                                                    Document Type
                                                </p>
                                                <p>
                                                    -
                                                </p>
                                                <p class="text-break copy-text text-right">
                                                    '.$value['document_type'].'
                                                </p>
                                            </div>
                                            <div class="image-grid">
                                                <div class="py-2">
                                                    <h6>
                                                        Image 1
                                                    </h6>
                                                    <img class="w-100" src="../../portal/handler/images/'.$value['first_document'].'" alt="">
                                                </div>
                                                <div class="py-2">
                                                    <h6>
                                                        Image 2
                                                    </h6>
                                                    <img class="w-100" src="../../portal/handler/images/'.$value['second_document'].'" alt="">
                                                </div>
                                                <div class="py-2">
                                                    <h6>
                                                        Image 3
                                                    </h6>
                                                    <img class="w-100" src="../../portal/handler/images/'.$value['third_document'].'" alt="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="button" data-bs-toggle="modal" data-bs-target="#delete-'.$value['uid'].'" class="btn btn-danger">Delete</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="delete-'.$value['uid'].'" tabindex="-1" aria-labelledby="" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="">Confirm Delete</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <h6>
                                                Confirm you want to delete this log
                                            </h6>
                                            <ul>
                                                <li>Username : <strong>'.$value['username'].'</strong></li>
                                                <li>IP : <strong>'.$value['ip'].'</strong></li>
                                                <li>Log ID : <strong>'.$value['uid'].'</strong></li>
                                                <li>Notes : <strong>'.$value['notes'].'</strong></li>
                                            </ul>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <form action="./handler.php?deleteLog" method="post">
                                                <input name="uid" value="'.$value['uid'].'" type="text" hidden required />
                                                <button type="submit" class="btn btn-danger">Confirm Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            ';

                            $slno++;
                    }
                    if($slno == 1) {
                        echo "<p>No logs in database</p>";
                    }
                ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
        <script src="./assets/js/main.js"></script>
        <script>
            const params = new URLSearchParams(window.location.search);

            if (params.has("deleted")) {
                openToast("success-bg", "Operation Successful", "Deleted log");
            } else if (params.has("notdelteed")) {
                openToast("error-bg", "Operation Failed", "Unable to delete log");
            }
        </script>
    </body>
</html>
