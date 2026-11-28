<?php
require_once('./data/DI-container/di-container.php');


$db = new PDO('sqlite:data/db.db');

$container->setSingleton('DB', $db);

const SECRET_KEY = 'My$ecretKey';

$container->setSingleton('KEY', SECRET_KEY);

function createdb($db)
{
    $stmt = $db->prepare(
        'CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT,
        email TEXT,
        password TEXT
    )'
    );

    $stmt->execute();
}


function createRefreshDB($db)
{
    $stmt = $db->prepare(
        'CREATE TABLE IF NOT EXISTS refreshTokens (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        token TEXT NOT NULL,
        endTime INTEGER NOT NULL,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )'
    );

    $stmt->execute();
}
