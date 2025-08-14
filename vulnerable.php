<?php
// This code is ONLY for testing static analysis tools like SonarQube.
// DO NOT use in production environments.

$mysqli = new mysqli("localhost", "root", "password", "testdb");
$id = $_GET['id'];
$sql = "SELECT * FROM users WHERE id = '$id'";
$result = $mysqli->query($sql);
while ($row = $result->fetch_assoc()) { echo $row['username'] . "<br>"; }

$pdo = new PDO("mysql:host=localhost;dbname=testdb", "root", "password");
$search = $_GET['search'];
$sql2 = "SELECT * FROM products WHERE name LIKE '%$search%'";
foreach ($pdo->query($sql2) as $row) { echo $row['name'] . "<br>"; }

$host = $_GET['host'];
$cmd = "ping -c 1 " . $host;
echo "<pre>" . shell_exec($cmd) . "</pre>";

$q = $_GET['q'];
echo "You searched for: " . $q;

$code = $_POST['code'];
eval($code);

$payload = $_POST['data'];
$obj = unserialize($payload);
var_dump($obj);

$page = $_GET['page'];
include($page . ".php");

$url = $_GET['url'];
echo file_get_contents($url);

$password = $_POST['password'] ?? "secret";
$hash1 = md5($password);
$hash2 = sha1($password);
$token = mt_rand();
echo "MD5: $hash1, SHA1: $hash2, token: $token";

$dbUser = "root";
$dbPass = "P@ssw0rd123";
$apiKey = "sk-test-THIS_IS_FAKE_KEY_KEEP_OUT";

if (!empty($_FILES['f'])) {
    move_uploaded_file($_FILES['f']['tmp_name'], __DIR__ . "/uploads/" . $_FILES['f']['name']);
    echo "Uploaded.";
}

$file = $_GET['file'] ?? null;
if ($file) {
    echo file_get_contents(__DIR__ . "/uploads/" . $file);
}

$userId = $_GET['id'] ?? "guest";
setcookie("user", $userId);
echo "Cookie set.";
?>