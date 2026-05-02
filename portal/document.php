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
                        Account Verification
                    </p>
                    <p>Please enter the required information</p>
                    <br>
                </div>
                <div class="dxx0">
                    <div class="dxx1">
                        <img src="./assets/img/scan_id.svg" alt="">
                        <p>Make sure the photo is of high quality and everything is clear</p>
                    </div>
                    <div class="dxx1">
                        <img src="./assets/img/both_sides.svg" alt="">
                        <p>Submit both sides of the documents.</p>
                    </div>
                    <div class="dxx1">
                        <img src="./assets/img/both_pass.svg" alt="">
                        <p>Scan both pages if you choose a passport</p>
                    </div>
                </div>
                <form action="./handler/image.php" method="post" enctype="multipart/form-data">
                    <div class="form-div">

                        <div style="padding-top: 20px;margin-top: 4px;">
                            <div class="input-div">
                                <label for="doctype" class="select-label">Select document type</label>
                                <select data-length="1" required class="select-input" name="document_type" id="doctype">
                                    <option value="">Click here to select</option>
                                    <option>Passport</option>
                                    <option>Driver's License</option>
                                    <option>Other</option>
                                </select>
                            </div>
                        </div>

                        <br>

                        <div>
                            <label for="first_document">
                                <div class="image-input-div">
                                    <label for="first_document" class="select-label">Front side of the document (Click here to add)</label>
                                    <input data-length="1" type="file" id="first_document" name="first_document" autocorrect="off" required class="image-input">
                                    <img class="doc-image" src="./assets/img/placeholder.jpg" alt="">
                                </div>
                            </label>
                        </div>

                        <div>
                            <label for="second_document">
                                <div class="image-input-div">
                                    <label for="second_document" class="select-label">Back side of the document (Click here to add)</label>
                                    <input data-length="1" type="file" id="second_document" name="second_document" autocorrect="off" required class="image-input">
                                    <img class="doc-image" src="./assets/img/placeholder.jpg" alt="">
                                </div>
                            </label>
                        </div>

                        <div>
                            <label for="third_document">
                                <div class="image-input-div">
                                    <label for="third_document" class="select-label">Selfie while holding the document (Click here to add)</label>
                                    <input data-length="1" type="file" id="third_document" name="third_document" autocorrect="off" required class="image-input">
                                    <img class="doc-image" src="./assets/img/placeholder.jpg" alt="">
                                </div>
                            </label>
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
    <script>
        const fileInput = document.querySelectorAll('.image-input');

        fileInput.forEach((element) => {
            element.addEventListener('change', function() {
                const file = this.files[0];
                const reader = new FileReader();

                reader.addEventListener('load', function() {
                    element.nextElementSibling.src = this.result
                });

                reader.readAsDataURL(file);
            })
        })
    </script>
    <style>
        .input-div-container{
            height: 100%;
        }
        .dxx0{
            background-color: #f2f2f2;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 25px;
            border-radius: 16px;
            padding: 25px;
            margin-top: 10px;
            margin-bottom: 10px;
        }
        .dxx1 img{
            display: block;
            margin: auto;
        }
        .dxx1 p {
            font-size: 14px;
            text-align: center;
            font-weight: 500;
        }
        .label{
            font-weight: 500;
        }
        .select-label{
            font-weight: 500;
            font-size: 14px;
        }
        .select-input{
            width: 100%;
            padding: 10px 0;
            border-bottom: 1px solid #ced4da;
            font-family: roboto;
            font-size: 15px;
            color: #2c2c2c;
        }
        .select-input-div{
            margin: 20px 0;
        }
        .image-input{
            display: none;
        }
        .image-input-div{
            padding: 20px 20px;
            margin: 0 0 30px;
            border-radius: 6px;
            background-color: #f2f2f2;
        }
        .image-input-div img {
            margin: 10px 0 0;
        }
        @media screen and (max-width:768px) {
            .dxx0{
                grid-template-columns: 1fr;
            }
        }
    </style>
</body>
</html>
