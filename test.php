<?php
$host = '147.93.98.25';
$port = 887;
$user = 'sql_vidyaschool';
$pass = 'imawmxAwGCLspnWt';
$db = 'sql_vidyaschool';

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
echo "✅ Connected to remote MySQL!";
?>