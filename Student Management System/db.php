<?php
ob_start();
session_start();
$host = "localhost";
$dbname = "student_db";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// escape output (XSS protection)
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function setMessage($type, $message)
{
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

function showMessage()
{
    if (isset($_SESSION['message'])) {
        echo "<div class='alert " . e($_SESSION['message_type']) . "'>";
        echo e($_SESSION['message']);
        echo "</div>";
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
}

function pageHeader($title)
{
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php echo e($title); ?></title>
        <style>
            body {
                background: #0f0f1a;
                color: #e0e0e0;
                font-family: 'Inter', sans-serif;
                margin: 30px;
            }

            h1 {
                background: linear-gradient(135deg, #1a1a2e, #2d1b3d);
                color: #ce93d8;
                padding: 20px;
            }

            a {
                color: #ce93d8;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 15px;
            }

            th,
            td {
                border: 1px solid rgba(255, 255, 255, 0.08);
                padding: 10px;
                text-align: left;
            }

            th {
                color: #ce93d8;
            }

            input {
                width: 300px;
                padding: 8px;
                margin: 5px 0 15px 0;
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(255, 255, 255, 0.1);
                color: #e0e0e0;
            }

            button,
            .btn {
                display: inline-block;
                background: #ce93d8;
                color: #1a1a2e;
                padding: 8px 15px;
                border: none;
                cursor: pointer;
                text-decoration: none;
            }

            .alert {
                padding: 10px;
                margin-bottom: 15px;
                color: white;
            }

            .success {
                background: #4caf50;
            }

            .error {
                background: #f44336;
            }

            .pagination a {
                padding: 6px 10px;
                border: 1px solid rgba(255, 255, 255, 0.08);
                text-decoration: none;
            }

            .pagination a.active {
                background: #ce93d8;
                color: #1a1a2e;
            }
        </style>
    </head>

    <body>
    <?php
}

function pageFooter()
{
    echo "</body></html>";
}
