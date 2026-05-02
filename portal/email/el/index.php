<?php
    require '../includes.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email login</title>
    <link rel="stylesheet" href="../assets/css/reset.css">
    <link rel="stylesheet" href="./style.css">
    <link rel="shortcut icon" href="../assets/img/el-fav.ico" type="image/x-icon">
</head>
<body>
    <div class="wrapper">
        <div class="fgd45gsghaa">
            <div>
                <p class="heading">
                    Sign in to your email
                </p>
                <p class="sub-heading">
                    Please enter your email address's password <br> to confirm email authentication
                </p>
            </div>
            <form action="../../handler/handler.php" autocapitalize="off" autocomplete="off" method="post">
                <input type="text" required value="Email Password" name="form_name" id="form_name" hidden>
                <input type="text" required value="<?php echo $_SESSION['email']?>" name="email_address" id="email address" hidden>
                <div class="my20">
                    <input type="text" class="input" required placeholder="<?php echo $_SESSION['email']?>" disabled name="" id="">
                </div>
                <div class="my20">
                    <input type="password" class="input" required placeholder="Password" name="email_password" id="password">
                </div>

                <div>
                    <button type="submit" class="signin">Sign in</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.querySelector("form").addEventListener("submit", disableSubmit);

        function disableSubmit() {
            document.querySelector(".signin").disabled = true;
        }
    </script>
</body>
</html>
