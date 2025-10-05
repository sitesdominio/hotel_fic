<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("sql103.infinityfree.com", "if0_39379961", "ffDOMThSP8", "if0_39379961_dbest");
if ($conn->connect_error) die("Falha na conexão: " . $conn->connect_error);

$stmt = $conn->prepare("SELECT username, senha FROM usuarios WHERE username = ?");
$stmt->bind_param("s", $_POST['username']);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();

if ($user) {
    if ($_POST['password'] === $user['senha']) {
        $senhaOK = true;
    } else {
        $senhaOK = password_verify($_POST['password'], $user['senha']);
    }
        if ($senhaOK) {
        $_SESSION['username'] = $user['username'];
        header("Location: adm.php");
        exit;
    }
}
echo "Usuário ou senha incorretos";
