<?php
require_once('./php-validation/db.php');
require_once('./data/DI-container/di-container.php');

function base64UrlDecode(string $data)
{
    return base64_decode(
        strtr($data, '-_', '+/'),
        true
    );
};

function jwtValidate()
{
    global $container;
    $db = $container->getSingleton('DB');
    if (isset($_COOKIE['jwt'])) {
        [$header, $body, $signature] = explode('.', $_COOKIE['jwt']);
        $headerDecode = base64UrlDecode($header);
        $bodyDecode = json_decode(base64UrlDecode($body));
        $signatureDecode = base64UrlDecode($signature);
        $expectedSignature = hash_hmac(
            'sha256',
            $header . '.' . $body,
            SECRET_KEY,
            true
        );

        if (!hash_equals($signatureDecode, $expectedSignature)) {
            return false;
        }

        $endTime = $bodyDecode->endTime;
        $container->setScope('jwtPayload', $bodyDecode);

        if ($endTime <= time()) {
            $refreshToken = $_COOKIE['refreshToken'];
            $stmt = $db->prepare(
                'SELECT * FROM refreshTokens WHERE token = :token'
            );
            $stmt->execute([
                'token' => $refreshToken
            ]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$result || $result['endTime'] <= time()) {
                return false;
            }
            return refreshJWT($endTime);
        }
        return $bodyDecode;
    } else {
        return false;
    }
}
