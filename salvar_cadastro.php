<?php
session_start();
include 'conexao.php';

$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';
$confirma_senha = $_POST['confirma_senha'] ?? '';


function redirecionar_com_erro($mensagem) {
    $_SESSION['erro_cadastro'] = $mensagem;
    header("Location: cadastre-se.php"); 
    exit();
}


if ($senha !== $confirma_senha) {
    redirecionar_com_erro("As senhas não conferem!");
}


$stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    redirecionar_com_erro("Email já cadastrado!");
}


$senha_hash = password_hash($senha, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nome, $email, $senha_hash);

if ($stmt->execute()) {
    $_SESSION['user_id'] = $conn->insert_id;
    $_SESSION['user_nome'] = $nome;
    $_SESSION['user_email'] = $email;

    header("Location: index.php");
    exit();
} else {
    redirecionar_com_erro("Erro ao cadastrar: " . $stmt->error);
}
?>