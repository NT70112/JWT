<?php
require_once('./php-validation/jwt/jwt-validate.php');
require_once('./php-validation/db.php');

function jwtScan()
{
    global $container;
    $db = $container->getSingleton('DB');
    $jwtScan = jwtValidate();

    if ($jwtScan === false) {
        header('Location: sign-in.php');
        die;
    } else {
        $index = $jwtScan->data;

        $stmt = $db->prepare(
            'SELECT * FROM users WHERE id = :id LIMIT 1'
        );

        $stmt->execute([
            'id' => $index
        ]);

        return $user = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

function cookieDie()
{
    setcookie('jwt', '', [
        'expires' => time() - 3600,
    ]);
    setcookie('refreshToken', '', [
        'expires' => time() - 3600,
    ]);
}

function refreshTokenDie()
{
    global $container;
    $db = $container->getSingleton('DB');
    $refreshToken = $_COOKIE['refreshToken'];
    $stmt = $db->prepare(
        'DELETE FROM refreshTokens WHERE token = :token'
    );

    $stmt->execute([
        'token' => $refreshToken
    ]);
}
