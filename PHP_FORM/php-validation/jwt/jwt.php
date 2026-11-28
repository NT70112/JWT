<?php
require_once('./php-validation/db.php');
require_once('./data/DI-container/di-container.php');

function base64UrlEncode(string $data)
{
    return rtrim(
        strtr(base64_encode($data), '+/', '-_'),
        '='
    );
};

function jwtService()
{
    global $container;
    $db = $container->getSingleton('DB');
    $user = $container->getScope('user');
    $id = $user['id'];
    $createTime = time();
    $timeLimit = time() + 3600; # 60 минут

    $header  = [
        'type' => "JWT",
        'alg' => "HS256"
    ];

    $payload = [
        'data' => $id,
        'startTime' => $createTime,
        'endTime' => $timeLimit
    ];

    $headerEncode = base64UrlEncode(json_encode($header));
    $payloadEncode = base64UrlEncode(json_encode($payload));

    $signature = hash_hmac(
        'sha256',
        $headerEncode . '.' . $payloadEncode,
        SECRET_KEY,
        true
    );

    $signatureEncode = base64UrlEncode($signature);

    $jwt = $headerEncode . '.' . $payloadEncode . '.' . $signatureEncode;
    setcookie('jwt', $jwt, [
        'expires' => $timeLimit,
        'path' => '/',
        'httponly' => true,
        'secure' => false,
        'samesite' => 'Lax'
    ]);

    // ------------------------------------refreshToken----------------------------------------

    $refreshTimeLimit = time() + 604800; # 7 дней

    $refreshPayload = [
        'data' => $id,
        'startTime' => $createTime,
        'endTime' => $refreshTimeLimit
    ];

    $refreshPayloadEncode = base64UrlEncode(json_encode($refreshPayload));

    $refreshSignature = hash_hmac(
        'sha256',
        $headerEncode . '.' . $refreshPayloadEncode,
        SECRET_KEY,
        true
    );

    $refreshSignatureEncode = base64UrlEncode($refreshSignature);

    $refreshToken = $headerEncode . '.' . $refreshPayloadEncode . '.' . $refreshSignatureEncode;

    $stmt = $db->prepare(
        'INSERT INTO refreshTokens (user_id,token,endTime)
        VALUES (?,?,?)'
    );
    $stmt->execute([$id, $refreshToken, $refreshTimeLimit]);

    setcookie('refreshToken', $refreshToken, [
        'expires' => $refreshTimeLimit,
        'path' => '/',
        'httponly' => true,
        'secure' => false,
        'samesite' => 'Lax'
    ]);
}
