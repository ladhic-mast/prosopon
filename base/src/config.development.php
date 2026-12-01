<?php

/**
 * PHPMaker 2022 configuration file (Development)
 */

$SEGREDOS = require __DIR__ . "/segredos.php";

return [
    "Databases" => [
        "DB" => ["id" => "DB", "type" => "MYSQL", "qs" => "`", "qe" => "`", "host" => "localhost", "port" => "3306", "user" => "root", "password" => "", "dbname" => "prosoponf"]
    ],
    "SMTP" => [
        "PHPMAILER_MAILER" => "smtp", // PHPMailer mailer
        "SERVER" => "email-ssl.com.br", // SMTP server
        "SERVER_PORT" => 465, // SMTP server port
        "SECURE_OPTION" => "ssl",
        "SERVER_USERNAME" => $SEGREDOS["config.development.php.SERVER_USERNAME"], // SMTP server user name
        "SERVER_PASSWORD" => $SEGREDOS["config.development.php.SERVER_PASSWORD"], // SMTP server password
    ],
    "JWT" => [
        "SECRET_KEY" => $SEGREDOS["config.development.php.SECRET_KEY"], // API Secret Key
        "ALGORITHM" => "HS512", // API Algorithm
        "AUTH_HEADER" => "X-Authorization", // API Auth Header (Note: The "Authorization" header is removed by IIS, use "X-Authorization" instead.)
        "NOT_BEFORE_TIME" => 0, // API access time before login
        "EXPIRE_TIME" => 600 // API expire time
    ]
];
