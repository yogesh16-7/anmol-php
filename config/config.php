<?php

$dbhost = 'localhost';
$dbname = 'ecommerce2';
$dbuser = 'root';
$dbpass = '';

try {
    $pdo = new PDO("mysql:host=$dbhost;dbname=$dbname", $dbuser, $dbpass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOexception $exception) {
    echo "Connection failed: " . $exception->getMessage();
}
define("BASE_URL", "http://localhost/Anmol/ecommerce/");
define("ADMIN_URL", BASE_URL."admin/");

define("SMTP_HOST", "sandbox.smtp.mailtrap.io");
define("SMTP_PORT", "2525");
define("SMTP_USERNAME", "602b84482ec7d9");
define("SMTP_PASSWORD", "ea323761275641");
define("SMTP_ENCRYPTION", "tls");
define("SMTP_FROM", "contact@yourwebsite.com");
