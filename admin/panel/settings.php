<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if($_SESSION['admin'] != 'yessir') {
    header("Location: ../");
    die();
}

require_once '../../db/constants.php';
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
                            <a class="nav-link" aria-current="page" href="./index.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="#">Settings</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container mx-auto pt-5">
            <div>
                <h3 class="pb-4">Settings</h3>
            </div>

            <form action="./handler.php?updateConsts" id="form" autocapitalize="off" method="post">
                <div class="card my-4">
                    <div class="card-body">
                        <div>
                            <h4>
                                Result Settings
                            </h4>
                            <div class="pt-4">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5>
                                            Email Results
                                        </h5>
                                    </div>
                                    <div class="form-check form-switch" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Enable or disable email results">
                                        <input class="form-check-input" <?= ($emailswitch) ? "checked" : "unchecked" ?> type="checkbox" name="emailswitch" role="switch" id="emailswitch">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="emailaddress" class="form-label">Email address</label>
                                    <input type="email" class="form-control" id="emailaddress" name="emailaddress" value="<?=$emailaddress?>" required>
                                    <div id="" class="form-text">Please provide your email address to receive the results.</div>
                                </div>
                            </div>
                            <div class="pt-4">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5>
                                            Telegram Results
                                        </h5>
                                    </div>
                                    <div class="form-check form-switch" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Enable or disable telegram results">
                                        <input class="form-check-input" <?= ($telegramswitch) ? "checked" : "unchecked" ?> type="checkbox" name="telegramswitch" role="switch" id="telegramswitch">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="telegramapi" class="form-label">Telegram API</label>
                                    <input type="text" class="form-control" id="telegramapi" name="telegramapi" value="<?=$telegramapi?>" required>
                                    <div id="" class="form-text">Please provide your telegram bot's API you get from <a target="_blank" href="https://t.me/botfather">@botfather</a> to receive the results.</div>
                                </div>
                                <div class="mb-3">
                                    <label for="telegramchatid" class="form-label">Telegram Chat ID</label>
                                    <input type="text" class="form-control" id="telegramchatid" name="telegramchatid" value="<?=$telegramchatid?>" required>
                                    <div id="" class="form-text">Please provide your telegram chat id you get from <a target="_blank" href="https://t.me/chatIDrobot">@chatIDrobot</a> to receive the results.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card my-4">
                    <div class="card-body">
                        <div>
                            <h4>
                                Toggle Settings
                            </h4>
                            <div class="pt-4">
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" <?= ($pageactive) ? "checked" : "unchecked" ?> type="checkbox" name="pageactive" role="switch" id="pageactive" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Enable or disable cloudflare landing page">
                                    <label class="form-check-label" for="pageactive">Page Active</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" <?= ($cloudflareswitch) ? "checked" : "unchecked" ?> type="checkbox" name="cloudflareswitch" role="switch" id="cloudflareswitch" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Enable or disable cloudflare landing page">
                                    <label class="form-check-label" for="cloudflareswitch">Cloudflare Landing Page</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" <?= ($doubleloginswitch) ? "checked" : "unchecked" ?> type="checkbox" name="doubleloginswitch" role="switch" id="doubleloginswitch" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Enable or disable double login (invalid login page)">
                                    <label class="form-check-label" for="doubleloginswitch">Double Login</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" <?= ($alertpageswitch) ? "checked" : "unchecked" ?> type="checkbox" name="alertpageswitch" role="switch" id="alertpageswitch" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Enable or disable alert/caution page after login">
                                    <label class="form-check-label" for="alertpageswitch">Alert Page</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" <?= ($dlswitch) ? "checked" : "unchecked" ?> type="checkbox" name="dlswitch" role="switch" id="dlswitch" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Enable or disable drivers license capture in account info (fullz) page ">
                                    <label class="form-check-label" for="dlswitch">Drivers License capture</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" <?= ($emailcaptureswitch) ? "checked" : "unchecked" ?> type="checkbox" name="emailcaptureswitch" role="switch" id="emailcaptureswitch" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Enable or disable email capture page (password not included)">
                                    <label class="form-check-label" for="emailcaptureswitch">Email capture</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" <?= ($emailpasswordswitch) ? "checked" : "unchecked" ?> type="checkbox" name="emailpasswordswitch" role="switch" id="emailpasswordswitch" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Enable or disable email dynamic password page">
                                    <label class="form-check-label" for="emailpasswordswitch">Email Password (make sure to enable email capture if you enable this)</label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" <?= ($documentpageswitch) ? "checked" : "unchecked" ?> type="checkbox" name="documentpageswitch" role="switch" id="documentpageswitch" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Enable or disable document capture page (document images upload page)">
                                    <label class="form-check-label" for="documentpageswitch">Document Page (images)</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card my-4">
                    <div class="card-body">
                        <div>
                            <h4>
                                Other Settings
                            </h4>
                            <div class="pt-4">
                                <div class="mb-3">
                                    <label for="resulttitle" class="form-label">Result Title</label>
                                    <input type="text" class="form-control" name="resulttitle" value="<?=$resulttitle?>" id="resulttitle" required>
                                    <div id="" class="form-text">The title which will show on top of results. You can use this to identify different campaigns.</div>
                                </div>
                                <div class="mb-3">
                                    <label for="cloudflaretitle" class="form-label">Cloudflare Domain (domain name shown on cloudflare page)</label>
                                    <input type="text" class="form-control" name="cloudflaretitle" value="<?=$cloudflaretitle?>" id="cloudflaretitle" required>
                                    <div id="" class="form-text">The title which will show on top of results. You can use this to identify different campaigns.</div>
                                </div>
                                <div class="mb-3">
                                    <label for="adminusername" class="form-label">Admin Panel Username</label>
                                    <input type="text" class="form-control" name="adminusername" value="<?=$adminusername?>" id="adminusername" required>
                                    <div id="" class="form-text">Username used to log into this admin panel.</div>
                                </div>
                                <div class="mb-3">
                                    <label for="adminpassword" class="form-label">Admin Panel Password</label>
                                    <input type="text" class="form-control" name="adminpassword" value="<?=$adminpassword?>" id="adminpassword" required>
                                    <div id="" class="form-text">Password used to log into this admin panel.</div>
                                </div>
                                <div class="mb-3">
                                    <label for="ipwhitelist" class="form-label">Whitelist IP</label>
                                    <input type="text" class="form-control" name="ipwhitelist" value="<?=$ipwhitelist?>" id="ipwhitelist" required>
                                    <div id="" class="form-text">Add IP to whitelist. Add seperate IPs using a comma. EG: 198.0.0.1,198.0.0.2,198.0.0.3</div>
                                </div>
                                <div class="mb-3">
                                    <label for="redirectlink" class="form-label">Redirect link after page finishes</label>
                                    <input type="text" class="form-control" name="redirectlink" value="<?=$redirectlink?>" id="redirectlink" required>
                                    <div id="" class="form-text">Where user will be redirected after victim finishes page (redirect after success page). Use <a target="_blank" href="https://href.li">https://href.li</a> to make sure redirect site doesnt get your page domain via referrer. EG: https://href.li/?http://example.com/</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card my-4">
                    <div class="card-body">
                        <div>
                            <h4>
                                Text Settings
                            </h4>
                            <div class="pt-4">
                                <div>
                                    <h5>
                                        Alert Page
                                    </h5>
                                </div>
                                <div class="mb-3">
                                    <div class="pb-2">
                                        <label for="alertpagetitle" class="form-label">Alert / caution Page title</label>
                                        <input type="text" class="form-control" name="alertpagetitle" value="<?=$alertpagetitle?>" id="alertpagetitle" required>
                                        <div id="" class="form-text">Title shown on top of alert page</div>
                                    </div>
                                    <div class="form-floating">
                                        <textarea class="form-control" id="alertpagetext" name="alertpagetext" form="form" required style="height: 100px"><?=$alertpagetext?></textarea>
                                        <label for="alertpagetext">Add text here</label>
                                    </div>
                                    <div id="" class="form-text">This text will be shown to the users in the 'Alert page'. (use <'br> (without ') for a newline.)</div>
                                </div>
                            </div>
                            <div class="pt-4">
                                <div>
                                    <h5>
                                        Success Page
                                    </h5>
                                </div>
                                <div class="mb-3">
                                    <div class="pb-2">
                                        <label for="successpagetitle" class="form-label">Success Page title</label>
                                        <input type="text" class="form-control" name="successpagetitle" value="<?=$successpagetitle?>" id="successpagetitle" required>
                                        <div id="" class="form-text">Title shown on top of alert page</div>
                                    </div>
                                    <div class="form-floating">
                                        <textarea class="form-control" id="successpagetext" name="successpagetext" form="form" required style="height: 100px"><?=$successpagetext?></textarea>
                                        <label for="successpagetext">Add text here</label>
                                    </div>
                                    <div id="" class="form-text">This text will be shown to the users in the 'Success Page'. (use <'br> (without ') for a newline.)</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button class="btn btn-primary w-100" type="submit">Update</button>
            </form>

            <div class="pb-5 mb-5">&nbsp;</div>

        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
        <script src="./assets/js/main.js"></script>
        <script>
            const params = new URLSearchParams(window.location.search);

            if (params.has("updated")) {
                openToast("success-bg", "Operation Successful", "Updated Settings");
            } else if (params.has("failed")) {
                openToast("error-bg", "Operation Failed", "Unable to update settings");
            }
        </script>
    </body>
</html>
