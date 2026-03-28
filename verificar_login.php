<?php
session_start();
include 'conexao.php';

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

if (!$email || !$senha) {
    $_SESSION['erro_login'] = "Preencha todos os campos!";
    header("Location: login.php");
    exit();
}

$stmt = $conn->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $usuario = $result->fetch_assoc();

    if (password_verify($senha, $usuario['senha'])) {

        $_SESSION['user_id'] = $usuario['id'];
        $_SESSION['user_nome'] = $usuario['nome'];

        header("Location: index.php");
        exit();

    } else {
        $_SESSION['erro_login'] = "Senha incorreta!";
        header("Location: login.php");
        exit();
    }

} else {
    $_SESSION['erro_login'] = "Usuário não encontrado!";
    header("Location: login.php");
    exit();
}
?>