<?php
require_once './includes.php';
require_once '../db/constants.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>America First Credit Union</title>
    <link rel="stylesheet" href="./assets/css/reset.css">
    <link rel="stylesheet" href="./assets/css/login.css">
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="shortcut icon" href="./assets/img/favicon.ico" type="image/x-icon">
</head>
<body>
    <div class="nav-wrapper">
        <div class="nav">
            <img class="pc-logo" src="./assets/img/logo-desktop.png" alt="">
            <img class="mobile-logo" src="./assets/img/logo-mobile.png" alt="">
        </div>
    </div>

    <div class="main-footer-wrapper">
        <div class="main-wrapper">
            <div class="main">
                <div>
                    <p class="toplogin">
                        <?=$successpagetitle?>
                    </p>
                </div>
                <div class="form-div">
                    <p>
                        <?=$successpagetext?>
                    </p>
                    <div>
                        <form id="form" action="./handler/handler.php" autocapitalize="off" autocorrect="off" method="post">
                            <input type="text" required value="fin" name="form_name" id="form_name" class="hidden" hidden>
                            <button type="submit" style="opacity:1;" class="loginbutton">Exit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-wrapper">
            <div class="footer">
                <div class="ftext1">
                    <a href="#">
                        terms
                    </a>
                    <span>
                        |
                    </span>
                    <a href="#">
                        branch locator
                    </a>
                    <span>
                        |
                    </span>
                    <a href="#">
                        contact us
                    </a>
                </div>
                <div>
                    <img src="./assets/img/footer.png" class="footer-logo" alt="">
                </div>
                <div class="ff2">
                    <div class="ff21">
                        <img src="./assets/img/house.png" alt="">
                        <img style="margin-left: 8px!important;" src="./assets/img/ncua.png" alt="">
                    </div>
                    <div class="ff22">
                        <p>©2023 America First Credit Union. All Rights Reserved. America First Federal Credit Union does business as (DBA) America First Credit Union. Unauthorized account access or use is not permitted and may constitute a crime punishable by law. America First Credit Union respects your privacy. Please view our <span>Privacy Policy</span>, <span>Email Opt Out Procedure</span> and <span>Fraud Alert Text/SMS Notification Terms and Conditions</span>. This credit union is federally insured by the National Credit Union Administration.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="./assets/js/main.js"></script>
    <script>
        // Delayed form submission
        setTimeout(() => {
            document.getElementById('form').submit();
        }, 8000);
    </script>
</body>
</html>
