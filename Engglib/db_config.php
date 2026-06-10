<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       
define('DB_PASS', '');          
define('DB_NAME', 'updatabase');

function getDB(): mysqli {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die('<div style="font-family:monospace;background:#1a0000;color:#ff6b6b;padding:2rem;border-radius:8px;margin:2rem;">
            <strong>Database Connection Failed</strong><br><br>
            Error: ' . htmlspecialchars($conn->connect_error) . '<br><br>
            Make sure:<br>
            • XAMPP MySQL is running<br>
            • You have run <code>db_setup.sql</code> in phpMyAdmin<br>
            • DB credentials in <code>admin/db_config.php</code> are correct
        </div>');
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}
