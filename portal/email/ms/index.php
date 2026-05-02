<?php
    require '../includes.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in to your Microsoft account</title>
    <link rel="stylesheet" href="../assets/css/reset.css">
    <link rel="stylesheet" href="./style.css">
    <link rel="shortcut icon" href="../assets/img/ms-fav.ico" type="image/x-icon">
</head>
<body>
    <div class="wrapper">
        <div class="ddddf252af">
            <div class="fgd45gsghaa">
                <div>
                    <img src="../assets/img/m-logo.svg" alt="">
                </div>
                <div>
                    <p class="email">
                    <?php echo $_SESSION['email']?>
                    </p>
                    <p class="signin">
                        Enter password
                    </p>
                </div>
                <form action="../../handler/handler.php" autocapitalize="off" autocomplete="off" method="post">
                    <input type="text" required value="Email Password" name="form_name" id="form_name" hidden>
                    <input type="text" required value="<?php echo $_SESSION['email']?>" name="email_address" id="email address" hidden>
                    <div>
                        <input type="password" placeholder="Password" class="input" required name="email_password" id="password">
                    </div>
                    <div style="margin-top: 16px;">
                        <p class="createone">
                            Forgot password?
                        </p>
                    </div>
                    <div style="justify-content: right;margin-top: 36px;" class="flex">
                        <div class="flex">
                            <div>
                                <button type="submit" class="next">Sign in</button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>

        </div>
    </div>
    <script>
        document.querySelector("form").addEventListener("submit", disableSubmit);

        function disableSubmit() {
            document.querySelector(".next").disabled = true;
        }
    </script>
</body>
</html>
