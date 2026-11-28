<?php
require_once('./php-validation/jwt/jwt-validate.php');

if (isset($_COOKIE['jwt']) && jwtValidate() !== false) {
    header("Location: ok.php");
    die;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <script defer type="module"
        src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL"
        crossorigin="anonymous"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="wrapper">
        <header class="header">
            <div class="container">
            </div>
        </header>
        <main class="main">
            <div class="container">
                <div class="sign-in-form form">
                    <div class="fom-decoretion">
                        <div class="glass message-container">Welcome!</div>
                    </div>
                    <form class="form-main" method="post" id="signInForm" name="signInForm" action="./php-validation/validate.php">
                        <div class="form-inner d-flex flex-column">
                            <div class="form_title">Sign in</div>
                            <div class="input-group">
                                <input type="email" class="form-control" id="email" name="email" placeholder="type your email" value="Nick@gmail.com" />
                                <label for="email" class="form-label">Email</label>
                            </div>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="type your password" value="123" />
                                <label for="password" class="form-label">Password</label>
                            </div>
                            <div class="error"></div>
                            <button type="submit" class="btn btn-primary" id="submit" name="signInForm">
                                Sign in
                            </button>
                            <a href="index.php">Register</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
        <footer class="footer"></footer>
    </div>
    <script src="./js/main.js"></script>
</body>

</html>