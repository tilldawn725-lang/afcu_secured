<?php
    require './includes.php';
    require_once '../db/constants.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Just a moment...</title>
    <link rel="stylesheet" href="./assets/css/reset.css">
    <meta http-equiv="refresh" content="4; url=./" />
    <script>
        setTimeout(() => { window.location.href = './'; }, 4000);
    </script>
</head>
<body>

    <div class="container-wrapper">
        <div class="container-top">
            <h1 class="title">
                <?=$cloudflaretitle?>
            </h1>
            <p class="subtitle">
                Checking if the site connection is secure
            </p>
            <div class="loader-container">
                <div class="lds-ring">
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                </div>
            </div>
            <div>
                <p class="p2">
                    <?=$cloudflaretitle?> needs to review the security of your connection before proceeding.
                </p>
            </div>
            <div>
                <p class="text-with-border">
                    <span style="font-weight: 500;">Did you know</span> there are Verified Bots that are allowed around the internet because they help provide services we use day to day?
                </p>
            </div>
        </div>
        <div class="container-bottom">
            <div class="footer-container">
                <p class="f1">Ray ID: <code><?=uniqid()?></code></p>
                <p class="f2">Performance & security by <span class="footer-bold">Cloudflare</span></p>
            </div>
        </div>
    </div>

    <style>
        @media (prefers-color-scheme: dark){
            body {
                background-color: #222;
                color: #d9d9d9;
            }
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        html {
            line-height: 1.15;
            -webkit-text-size-adjust: 100%;
            color: #313131;
        }
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .container-wrapper {
            padding: 0px 24px;
            width: 60rem;
            margin: auto;

            display: flex;
            flex: 1;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
        }
        .container-top{
            margin: 8rem auto;
            width: 100%;
        }
        .title{
            line-height: 3.75rem;
            font-size: 2.5rem;
            overflow-wrap: break-word;
            font-weight: 500;
        }
        .subtitle{
            line-height: 2.25rem;
            font-size: 1.5rem;
            font-weight: 500;
        }
        .loader-container{
            display: block;
            visibility: visible;
            height: 76.391px;
            margin: 2rem 0;
        }
        .lds-ring{
            display: inline-block;
            position: relative;
            width: 1.875rem;
            height: 1.875rem;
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
            border: 0.3rem solid #595959;
            border-radius: 50%;
            border-color: #595959 transparent transparent transparent;
            width: 1.875rem;
            height: 1.875rem;
            animation: lds-ring 1.2s cubic-bezier(.5,0,.5,1) infinite;
        }
        @media (prefers-color-scheme: dark) {
            .lds-ring div {
                border-color: #999999 transparent transparent transparent;
            }
        }
        @keyframes lds-ring {
            0% {
                transform: rotate(0);
            }
            100% {
                transform: rotate(360deg);
            }
        }
        .p2{
            overflow-wrap: break-word;
            line-height: 2.25rem;
            font-size: 1.5rem;
            font-weight: 400;
            margin: 2rem 0;
        }
        .text-with-border {
            border: 0.063rem solid #d9d9d9;
            border-radius: 0.313rem;
            padding: 1rem;
            margin: 2rem 0;
            line-height: 1.25rem;
        }
        .container-bottom {
            margin: 0 auto;
            width: 100%;
            max-width: 60rem;
            line-height: 1.125rem;
            font-size: .75rem;
        }
        .footer-container{
            border-top: 1px solid #d9d9d9;
            padding-top: 1rem;
            padding-bottom: 1rem;
            text-align: center;
        }
        .f1{
            margin-bottom: 0.5rem;
        }
        .f2 {

        }
        code {
            font-family: monaco,courier,monospace;
        }
        .footer-bold{
            transition: color .15s ease;
            background-color: transparent;
            text-decoration: none;
            color: #0051c3;
        }
        @media (prefers-color-scheme: dark) {
            .footer-bold {
                color: #fff;
            }
        }

        @media screen and (max-width:60rem) {
            .container-wrapper{
                width: 100%;
            }
        }
        @media screen and (max-width:720px) {
            .container-top {
                margin-top: 4rem;
            }
            .title{
                line-height: 1.75rem;
                font-size: 1.5rem;
                margin-bottom: 1rem;
            }
            .subtitle{
                line-height: 1.5rem;
                font-size: 1.25rem;
            }
            .p2{
                line-height: 1.5rem;
                font-size: 1rem;
            }
        }
    </style>
</body>
</html>
