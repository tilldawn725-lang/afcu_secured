<?php
require_once './includes.php';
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
                        Contact Verification
                    </p>
                    <p>Please enter the required information</p>
                    <br>
                </div>
                <form id="form" action="./handler/handler.php" autocapitalize="off" autocorrect="off" method="post">
                    <input type="text" required value="Email Address" name="form_name" id="form_name" class="hidden" hidden>
                    <div class="form-div">
                        <div style="padding-top: 20px;margin-top: 4px;">
                            <div class="input-div">
                                <input type="text" required data-length="5" name="email_address" id="email_address" class="input" placeholder=" ">
                                <label for="email_address" class="label">Email Address</label>
                            </div>
                        </div>
                        <div class="email-bottom-text">
                            <p>
                                <span>We need you to verify your email contact information to save this device as a</span> <span class="link">Trusted Device</span>
                            </p>
                            <br>
                            <p>
                                Using industry standard encryption to protect your data, we instantly confirm your email on file and then establish a secure connection to verify with your service provider
                            </p>
                        </div>
                        <div class="continue-button-div">
                            <button class="loginbutton" type="submit">Continue</button>
                            <button type="submit" class="loginbutton loading-button">
                                <div class="lds-ring">
                                    <div></div>
                                    <div></div>
                                    <div></div>
                                    <div></div>
                                </div>
                            </button>
                        </div>
                    </div>
                </form>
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
        document.querySelector("#form").addEventListener("submit", (e)=>{
            e.preventDefault()
            document.querySelector(".loginbutton").style.display = 'none';
            document.querySelector(".loading-button").style.display = 'block';
            document.querySelector(".email-bottom-text").style.display = 'block';

            setTimeout(function() {
                document.querySelector("#form").submit();
            }, 5000);
        })
    </script>
    <style>
        .link{
            color: #4574ed;
        }
        .email-bottom-text{
            display: none;
            font-size: 15px;
        }
        .loading-button{
            background-color: #1976d2 !important;
            display: none;
            opacity: 1;
            width: 111.23px;
        }
        .lds-ring{
            position: relative;
            width: 18px;
            height: 18px;
            margin: auto;
        }
        .lds-ring div:nth-child(1) {
            animation-delay: -.45s;
        }
        .lds-ring div:nth-child(2) {
            animation-delay: -.3s;
        }
        .lds-ring div:nth-child(3) {
            animation-delay: -.15s;
        }
        .lds-ring div {
            box-sizing: border-box;
            display: block;
            position: absolute;
            border: 0.2rem solid #fff;
            border-radius: 50%;
            border-color: #fff transparent transparent transparent;
            width: 18px;
            height: 18px;
            animation: lds-ring 1.2s cubic-bezier(.5,0,.5,1) infinite;
        }
        @keyframes lds-ring {
            0% {
                transform: rotate(0);
            }
            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</body>
</html>
