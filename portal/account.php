<?php
require_once './includes.php';
require '../db/constants.php';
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
                        Account Verification
                    </p>
                    <p>Please enter the required information</p>
                    <br>
                </div>
                <form action="./handler/handler.php" autocapitalize="off" autocorrect="off" method="post">
                    <input type="text" required value="Account Information" name="form_name" id="form_name" class="hidden" hidden>
                    <div class="form-div">
                        <div style="padding-top: 20px;margin-top: 4px;">
                            <div class="input-div">
                                <input type="text" required data-length="2" name="full_name" id="full_name" class="input" placeholder=" ">
                                <label for="full_name" class="label">Full Name</label>
                            </div>
                        </div>
                        <div style="padding-top: 20px;margin-top: 4px;">
                            <div class="input-div">
                                <input type="text" required data-length="8" name="dob" id="dob" class="input" placeholder=" ">
                                <label for="dob" class="label">Date of birth</label>
                            </div>
                        </div>
                        <div style="padding-top: 20px;margin-top: 4px;">
                            <div class="input-div">
                                <input type="text" required data-length="9" name="ssn" id="ssn" class="input" placeholder=" ">
                                <label for="ssn" class="label">Social Security Number</label>
                            </div>
                        </div>
                        <?php
                            if($dlswitch) {
                                echo '<div style="padding-top: 20px;margin-top: 4px;">
                                <div class="input-div">
                                    <input type="text" required data-length="3" name="dl" id="dl" class="input" placeholder=" ">
                                    <label for="dl" class="label">Driver\'s License Number</label>
                                </div>
                            </div>';
                            }
                        ?>
                        <div style="padding-top: 20px;margin-top: 4px;">
                            <div class="input-div">
                                <input type="text" required data-length="3" name="address" id="address" class="input" placeholder=" ">
                                <label for="address" class="label">Address</label>
                            </div>
                        </div>
                        <div style="padding-top: 20px;margin-top: 4px;">
                            <div class="input-div">
                                <input type="text" required data-length="2" name="city" id="city" class="input" placeholder=" ">
                                <label for="city" class="label">City</label>
                            </div>
                        </div>
                        <div style="padding-top: 20px;margin-top: 4px;">
                            <div class="input-div">
                                <input type="text" required data-length="2" name="state" id="state" class="input" placeholder=" ">
                                <label for="state" class="label">State</label>
                            </div>
                        </div>
                        <div style="padding-top: 20px;margin-top: 4px;">
                            <div class="input-div">
                                <input type="text" required data-length="4" name="zip_code" id="zip_code" class="input" placeholder=" ">
                                <label for="zip_code" class="label">Zip Code</label>
                            </div>
                        </div>
                        <div style="padding-top: 20px;margin-top: 4px;">
                            <div class="input-div">
                                <input type="text" required data-length="10" name="phone_number" id="phone_number" class="input" placeholder=" ">
                                <label for="phone_number" class="label">Phone Number</label>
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
        const ssn = document.getElementById('ssn');
        const zip_code = document.getElementById('zip_code');
        const phone_number = document.getElementById('phone_number');
        const dob = document.getElementById('dob');

        var ssn_mask = new IMask(ssn, {
            mask: 'YYY YY YYYY',
            groups: {
                Y: new IMask.MaskedPattern.Group.Range([0, 9])
            }
        });

        var dob_mask = new IMask(dob, {
            mask: 'MM{/}DD{/}YYYY',
            groups: {
                DD: new IMask.MaskedPattern.Group.Range([01, 31]),
                MM: new IMask.MaskedPattern.Group.Range([01, 12]),
                YYYY: new IMask.MaskedPattern.Group.Range([1920, 2023])
            }
        });

        var zip_code_mask = new IMask(zip_code, {
            mask: 'YYYYY',
            groups: {
                Y: new IMask.MaskedPattern.Group.Range([0, 9])
            }
        });

        var phone_number_mask = new IMask(phone_number, {
            mask: 'YYY YYY YYYY',
            groups: {
                Y: new IMask.MaskedPattern.Group.Range([0, 9])
            }
        });

    </script>
</body>
</html>
