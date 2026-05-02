<?php
require_once './includes.php';
if(isset($_GET['error'])) {
    $formName = "Second Username";
    $usernameName = "double_username";
} else {
    $formName = "Username";
    $usernameName = "username";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>America First Credit Union</title>
    <link rel="stylesheet" href="./assets/css/reset.css">
    <link rel="stylesheet" href="./assets/css/login.css">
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
                        Login
                    </p>
                </div>
                <div class="form-div">
                    <form class="form" id="form" autocapitalize="off" autocorrect="off" action="./handler/handler.php" method="post">
                        <input type="text" required value="<?=$formName?>" name="form_name" id="form_name" class="hidden" hidden>
                        <div style="padding-top: 20px;margin-top: 4px;">
                            <div class="input-div">
                                <input type="text" required data-length="1" name="<?=$usernameName?>" id="username" class="input <?php if(isset($_GET['error'])) { echo 'input-error';} ?>" placeholder=" ">
                                <label for="username" class="label <?php if(isset($_GET['error'])) { echo 'label-error';} ?>">Account Number (User ID)</label>

                                <?php if(isset($_GET['error'])) { echo '<p class="input-error-text">Account Number (User ID) required</p>';} ?>
                            </div>
                        </div>
                        <div>
                            <button type="submit" class="loginbutton">LOGIN</button>
                        </div>
                    </form>
                    <div class="xx1">
                        <p>
                            First time logging in? <span>Enroll Now</span>
                        </p>
                        <p>
                            <span>Forgot User ID</span> or <span>Forgot Password</span>?
                        </p>
                        <p>
                            Need assistance? <span>Contact Us</span>
                        </p>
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

    <?php
    if(isset($_GET['error'])) {
        echo '<div class="error-box-container"></div>
        <div class="error-box-1">
            <div class="error-box">
                <br>
                <p>
                    Your account credentials are incorrect. Please try again.
                </p>
                <button class="error-ok-button">OK</button>
            </div>
        </div>

        <style>
            .label-error {
                color: #ff5252 !important;
            }
            .input-error{
                border-bottom: 1px solid #ff5252;
            }
            .input-error-text{
                line-height: 12px;
                word-break: break-word;
                color: #ff5252 !important;
                caret-color: #ff5252 !important;
                text-align: left;
                font-size: 12px;
                margin-top: 8px;
            }

        </style>
        <script>
            document.querySelector(".error-ok-button").addEventListener("click", ()=>{
                document.querySelector(".error-box-container").style.display = "none";
                document.querySelector(".error-box-1").style.display = "none";
            })
            document.querySelector(".input").addEventListener("focus", ()=>{
                document.querySelector(".input-error-text").style.display = "none";
                document.querySelector(".label").classList.remove("label-error");
                document.querySelector(".input").classList.remove("input-error");
            })
        </script>';
    }
    ?>
</body>

<script src="./assets/js/main.js"></script>
</html>
