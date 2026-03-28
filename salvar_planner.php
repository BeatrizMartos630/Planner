<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$rotina = $_POST['rotina'] ?? '';

$conn = new mysqli("localhost", "root", "", "planner_db");
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$stmt = $conn->prepare("INSERT INTO rotinas (user_id, descricao) VALUES (?, ?)");
$stmt->bind_param("is", $user_id, $rotina);

$mensagem = "";

if ($stmt->execute()) {
    $mensagem = "Planner salvo com sucesso!";
} else {
    $mensagem = "Erro ao salvar planner: " . $stmt->error;
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Atualização</title>
    <link rel="stylesheet" href="atualizar_planner.css">
</head>
<body>

<div class="container">
    <h1 class="mensagem"><?php echo $mensagem; ?></h1><br>
    <a href="meus_planners.php"><button>Voltar</button></a>
</div>

</body>
</html>