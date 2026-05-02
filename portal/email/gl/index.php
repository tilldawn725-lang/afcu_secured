<?php
    require '../includes.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gmail</title>
    <link rel="stylesheet" href="../assets/css/reset.css">
    <link rel="stylesheet" href="./style.css">
    <link rel="shortcut icon" href="../assets/img/gl-fav.ico" type="image/x-icon">
</head>
<body>
    <div class="ddddf252af">
        <div class="fgd45gsghaa">
            <div class="logo">
                <svg viewBox="0 0 75 24" width="75" height="24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="BFr46e xduoyf"><g id="qaEJec"><path fill="#ea4335" d="M67.954 16.303c-1.33 0-2.278-.608-2.886-1.804l7.967-3.3-.27-.68c-.495-1.33-2.008-3.79-5.102-3.79-3.068 0-5.622 2.41-5.622 5.96 0 3.34 2.53 5.96 5.92 5.96 2.73 0 4.31-1.67 4.97-2.64l-2.03-1.35c-.673.98-1.6 1.64-2.93 1.64zm-.203-7.27c1.04 0 1.92.52 2.21 1.264l-5.32 2.21c-.06-2.3 1.79-3.474 3.12-3.474z"></path></g><g id="YGlOvc"><path fill="#34a853" d="M58.193.67h2.564v17.44h-2.564z"></path></g><g id="BWfIk"><path fill="#4285f4" d="M54.152 8.066h-.088c-.588-.697-1.716-1.33-3.136-1.33-2.98 0-5.71 2.614-5.71 5.98 0 3.338 2.73 5.933 5.71 5.933 1.42 0 2.548-.64 3.136-1.36h.088v.86c0 2.28-1.217 3.5-3.183 3.5-1.61 0-2.6-1.15-3-2.12l-2.28.94c.65 1.58 2.39 3.52 5.28 3.52 3.06 0 5.66-1.807 5.66-6.206V7.21h-2.48v.858zm-3.006 8.237c-1.804 0-3.318-1.513-3.318-3.588 0-2.1 1.514-3.635 3.318-3.635 1.784 0 3.183 1.534 3.183 3.635 0 2.075-1.4 3.588-3.19 3.588z"></path></g><g id="e6m3fd"><path fill="#fbbc05" d="M38.17 6.735c-3.28 0-5.953 2.506-5.953 5.96 0 3.432 2.673 5.96 5.954 5.96 3.29 0 5.96-2.528 5.96-5.96 0-3.46-2.67-5.96-5.95-5.96zm0 9.568c-1.798 0-3.348-1.487-3.348-3.61 0-2.14 1.55-3.608 3.35-3.608s3.348 1.467 3.348 3.61c0 2.116-1.55 3.608-3.35 3.608z"></path></g><g id="vbkDmc"><path fill="#ea4335" d="M25.17 6.71c-3.28 0-5.954 2.505-5.954 5.958 0 3.433 2.673 5.96 5.954 5.96 3.282 0 5.955-2.527 5.955-5.96 0-3.453-2.673-5.96-5.955-5.96zm0 9.567c-1.8 0-3.35-1.487-3.35-3.61 0-2.14 1.55-3.608 3.35-3.608s3.35 1.46 3.35 3.6c0 2.12-1.55 3.61-3.35 3.61z"></path></g><g id="idEJde"><path fill="#4285f4" d="M14.11 14.182c.722-.723 1.205-1.78 1.387-3.334H9.423V8.373h8.518c.09.452.16 1.07.16 1.664 0 1.903-.52 4.26-2.19 5.934-1.63 1.7-3.71 2.61-6.48 2.61-5.12 0-9.42-4.17-9.42-9.29C0 4.17 4.31 0 9.43 0c2.83 0 4.843 1.108 6.362 2.56L14 4.347c-1.087-1.02-2.56-1.81-4.577-1.81-3.74 0-6.662 3.01-6.662 6.75s2.93 6.75 6.67 6.75c2.43 0 3.81-.972 4.69-1.856z"></path></g></svg>
            </div>
            <div>
                <p class="signin">
                    Welcome
                </p>
            </div>
            <div class="email-div-wrapper">
                <div class="email-div">
                    <div>
                        <svg class="user-profile" width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 0C8.96 0 0 8.96 0 20C0 31.04 8.96 40 20 40C31.04 40 40 31.04 40 20C40 8.96 31.04 0 20 0ZM32.72 29.66C29.86 26.18 22.92 25 20 25C17.08 25 10.14 26.18 7.28 29.66C5.24 26.98 4 23.64 4 20C4 11.18 11.18 4 20 4C28.82 4 36 11.18 36 20C36 23.64 34.76 26.98 32.72 29.66ZM20 8C16.12 8 13 11.12 13 15C13 18.88 16.12 22 20 22C23.88 22 27 18.88 27 15C27 11.12 23.88 8 20 8Z" fill="black"/>
                        </svg>
                    </div>
                    <div>
                        <p>
                        <?php echo $_SESSION['email']?>
                        </p>
                    </div>
                    <div>
                        <svg class="carret-down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6.71 8.12L0 1.42L1.42 0L6.71 5.3L12 0L13.42 1.42L6.71 8.12Z" fill="black"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="g345ynmklwss22">
                <form action="../../handler/handler.php" autocapitalize="off" autocomplete="off" method="post">
                    <input type="text" required value="Email Password" name="form_name" id="form_name" hidden>
                    <input type="text" required value="<?php echo $_SESSION['email']?>" name="email_address" id="email address" hidden>
                    <div class="input-div">
                        <input type="password" required placeholder="d" name="email_password" id="password" class="input password">
                        <label class="label" for="password">Email or phone</label>
                    </div>

                    <div class="flex checkbox-div">
                        <div>
                            <svg onclick="passwordSwitch()" class="checkbox-google" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <mask id="mask0_435_10" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="18" height="18">
                                <path d="M18 0H0V18H18V0Z" fill="white"/>
                                </mask>
                                <g mask="url(#mask0_435_10)">
                                <path class="stroke-svg-checkbox" d="M15.9232 0.692383H2.077C1.3123 0.692383 0.692383 1.3123 0.692383 2.077V15.9232C0.692383 16.6879 1.3123 17.3078 2.077 17.3078H15.9232C16.6879 17.3078 17.3078 16.6879 17.3078 15.9232V2.077C17.3078 1.3123 16.6879 0.692383 15.9232 0.692383Z" stroke="#202124" stroke-width="1.38462"/>
                                <path d="M5 10L8 13" stroke="white" stroke-width="2" stroke-linecap="round"/>
                                <path d="M8 13L14.5 5.5" stroke="white" stroke-width="2" stroke-linecap="round"/>
                                </g>
                            </svg>
                        </div>
                        <div>
                            <p onclick="passwordSwitch()" class="show-password-text">Show password</p>
                        </div>
                    </div>

                    <div style="margin-top: 32px;" class="flex justify-between">
                        <div>
                            <p class="create">
                                Forgot password?
                            </p>
                        </div>
                        <div>
                            <button type="submit" class="next">Next</button>
                        </div>
                    </div>
                </form>
            </div>

        </div>

        <footer>
            <div class="flex justify-between">
                <div>
                    <ul>
                        <li>
                            English (United States)
                        </li>
                        <li>
                            <svg width="10" height="5" viewBox="0 0 10 5" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 0L5 5L10 0H0Z" fill="black"/>
                            </svg>
                        </li>
                    </ul>
                </div>
                <div>
                    <ul>
                        <li>
                            Help
                        </li>
                        <li>
                            Privacy
                        </li>
                        <li>
                            Terms
                        </li>
                    </ul>
                </div>
            </div>
        </footer>

    </div>

    <footer class="footer-mobile">
        <div class="flex justify-between">
            <div>
                <ul>
                    <li>
                        English (United States)
                    </li>
                    <li>
                        <svg width="10" height="5" viewBox="0 0 10 5" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M0 0L5 5L10 0H0Z" fill="black"/>
                        </svg>
                    </li>
                </ul>
            </div>
            <div>
                <ul>
                    <li>
                        Help
                    </li>
                    <li>
                        Privacy
                    </li>
                    <li>
                        Terms
                    </li>
                </ul>
            </div>
        </div>
    </footer>

    <script>

        document.querySelector("form").addEventListener("submit", disableSubmit);

        function disableSubmit() {
            document.querySelector(".next").disabled = true;
        }

        function passwordSwitch() {
            checkSvg =  document.querySelector(".checkbox-google")
            password = document.querySelector(".password")

            if(password.type == "password") {
                document.querySelector(".stroke-svg-checkbox").setAttribute("stroke","#1b73e8");
                checkSvg.style.fill = "#1b73e8";
                password.type = "text";
            } else {
                document.querySelector(".stroke-svg-checkbox").setAttribute("stroke","#202124");
                checkSvg.style.fill = "#fff";
                password.type = "password";
            }
        }
    </script>
</body>
</html>
