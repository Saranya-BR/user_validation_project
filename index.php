<?php

require_once __DIR__ . "/utils/Validator.php";
require_once __DIR__ . "/utils/FileScanner.php";
require_once __DIR__ . "/utils/helpers.php";

use Utils\Validator;
use Utils\FileScanner;

// Load user list
$users = require __DIR__ . "/data/users.php";

echo "<div style='max-width:800px; margin:0 auto; font-family:Arial, sans-serif;'>";

echo "<h1 style='text-align:center; color:#2c3e50;'>User Validation System</h1>";

foreach ($users as $user) {
    $u = $user['username'];
    $e = $user['email'];
    $p = $user['password'];

    echo "<div style='border:2px solid #3498db; padding:15px; margin:15px 0; border-radius:10px; background:#ecf0f1;'>";
    echo "<h2 style='color:#2980b9;'>Validating: $u</h2>";

    echo "<p><strong>Username:</strong> " . 
         
         pretty(Validator::validate($u, fn($v)=>Validator::isValidUsername($v))) . "</span></p>";

    echo "<p><strong>Email:</strong> " . 
         
         pretty(Validator::validate($e, fn($v)=>Validator::isValidEmail($v))) . "</span></p>";

    echo "<p><strong>Password:</strong> " . 
         
         strength(Validator::validate($p, fn($v)=>Validator::isStrongPassword($v))) . "</span></p>";

    echo "</div>";
}

echo "<hr style='border:1px solid #bdc3c7;'>";

echo "<h2 style='color:#2c3e50;'>📂 Scanning Project Directory...</h2>";

echo "<div style='padding-left:20px; font-family:monospace;'>";
FileScanner::scanFolder(__DIR__);
echo "</div>";

echo "</div>"; // container end
