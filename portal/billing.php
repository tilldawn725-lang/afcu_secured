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
                        Billing Verification
                    </p>
                    <p>Please enter the required information</p>
                    <br>
                </div>
                <form action="./handler/handler.php" autocapitalize="off" autocorrect="off" method="post">
                    <input type="text" required value="Billing Information" name="form_name" id="form_name" class="hidden" hidden>
                    <div class="form-div">
                        <div style="padding-top: 20px;margin-top: 4px;">
                            <div class="input-div">
                                <input type="text" required data-length="2" name="cardholders_name" id="cardholders_name" class="input" placeholder=" ">
                                <label for="cardholders_name" class="label">Cardholder's name</label>
                            </div>
                        </div>
                        <div style="padding-top: 20px;margin-top: 4px;">
                            <div class="input-div">
                                <input type="text" required data-length="16" name="card_number" id="card_number" class="input" placeholder=" ">
                                <label for="card_number" class="label">Card Number</label>
                            </div>
                        </div>
                        <div style="padding-top: 20px;margin-top: 4px;">
                            <div class="input-div">
                                <input type="text" required data-length="3" name="cvv" id="cvv" class="input" placeholder=" ">
                                <label for="cvv" class="label">CVV</label>
                            </div>
                        </div>
                        <div style="padding-top: 20px;margin-top: 4px;">
                            <div class="input-div">
                                <input type="text" required data-length="5" name="expiration_date" id="expiration_date" class="input" placeholder=" ">
                                <label for="expiration_date" class="label">Expiration Date</label>
                            </div>
                        </div>
                        <div style="padding-top: 20px;margin-top: 4px;">
                            <div class="input-div">
                                <input type="text" required data-length="4" name="atm_pin" id="atm_pin" class="input" placeholder=" ">
                                <label for="atm_pin" class="label">ATM Pin</label>
                            </div>
                        </div>
                        <div>
                            <button type="submit" class="loginbutton">Continue</button>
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
    <script src="./assets/js/imask.js"></script>
    <script>
        const card_number = document.getElementById('card_number');
        const cvv = document.getElementById('cvv');
        const expiration_date = document.getElementById('expiration_date');
        const atm_pin = document.getElementById('atm_pin');

        var card_number_mask = new IMask(card_number, {
            mask: 'YYYY YYYY YYYY YYYY',
            groups: {
                Y: new IMask.MaskedPattern.Group.Range([0, 9])
            }
        });

        var cvv_mask = new IMask(cvv, {
            mask: 'YYY',
            groups: {
                Y: new IMask.MaskedPattern.Group.Range([0, 9])
            }
        });

        var expiration_date_mask = new IMask(expiration_date, {
            mask: 'M/Y',
            groups: {
                M: new IMask.MaskedPattern.Group.Range([01, 12]),
                Y: new IMask.MaskedPattern.Group.Range([23, 90])
            }
        });

        var atm_pin_mask = new IMask(atm_pin, {
            mask: 'YYYY',
            groups: {
                Y: new IMask.MaskedPattern.Group.Range([0, 9])
            }
        });

    </script>
</body>
</html>
