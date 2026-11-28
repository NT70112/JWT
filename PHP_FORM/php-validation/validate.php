<?php

require_once('./php-validation/jwt/jwt.php');
require_once('./php-validation/db.php');
require_once('./data/DI-container/di-container.php');

$sessionPath = './data/sessions';
session_save_path($sessionPath);

createdb($db);
createRefreshDB($db);

if (isset($_POST['registerForm'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password = password_hash($password, PASSWORD_DEFAULT);

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        echo "$email is not a valid email address.";
    } else {
        $checkEmail = $db->prepare("SELECT 1 FROM users WHERE email = :email LIMIT 1");
        $checkEmail->execute(['email' => $email]);
        if ($checkEmail->fetch() > 0) {
            echo "Email already exists";
        } else {
            try {
                $insert = $db->prepare(
                    "INSERT INTO users(name,email,password)
                    VALUES (?,?,?)"
                );
                $insert->execute([$name, $email, $password]);
                header('Location:../ok.php');
            } catch (Throwable $error) {
                echo $error->getMessage();
            }
        }
    }
};


if (isset($_POST['signInForm'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $checkEmail = $db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $checkEmail->execute(['email' => $email]);

    $user = $checkEmail->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password'])) {
        echo "User not found";
    } else {
        $container->setScope('user', $user);
        jwtService();
        header('Location:../ok.php');
        die;
    }
}





        // session_start();
        // $_SESSION['name'] = $user['name'];
        // $_SESSION['login'] = 1;
        // $_SESSION['email'] = $email;