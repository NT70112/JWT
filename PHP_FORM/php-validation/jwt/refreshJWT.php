<?php
require_once('jwt.php');
require_once('./php-validation/db.php');
require_once('./data/DI-container/di-container.php');
// function refreshJWT($endTime, $id, $bodyDecode)

function refreshJWT($endTime)
{
    global $container;
    $db = $container->getSingleton('DB');
    $user = $container->getScope('jwtPayload');
    $refreshToken = $_COOKIE['refreshToken'];
    try {
        $db->beginTransaction();
        $stmt = $db->prepare(
            'SELECT * FROM refreshTokens WHERE token = :token'
        );
        $stmt->execute([
            'token' => $refreshToken
        ]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result && $refreshToken === $result['token'] && $result['endTime'] > time()) {
            $stmt = $db->prepare(
                'DELETE FROM refreshTokens WHERE token = :token'
            );
            $stmt->execute([
                'token' => $refreshToken
            ]);
            jwtService();
            $db->commit();
        } else {
            $db->rollBack();
            return false;
        }
    } catch (Throwable $error) {
        $db->rollBack();
        return false;
    };
    return $user;
}
