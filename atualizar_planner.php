<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$conn = new mysqli("localhost", "root", "", "planner_db");
if ($conn->connect_error) die("Erro: " . $conn->connect_error);

$user_id = $_SESSION['user_id'];


if (!isset($_POST['id'], $_POST['rotina'])) {
    die("Dados do planner não enviados!");
}

$planner_id = $_POST['id'];
$rotina = $_POST['rotina'];

$stmt = $conn->prepare("UPDATE rotinas SET descricao = ? WHERE id = ? AND user_id = ?");
$stmt->bind_param("sii", $rotina, $planner_id, $user_id);

if ($stmt->execute()) {
    $mensagem = "Planner atualizado com sucesso!";
} else {
    $mensagem = "Erro ao atualizar: " . $stmt->error;
}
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