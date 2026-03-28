<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$conn = new mysqli("localhost", "root", "", "planner_db");
if ($conn->connect_error) die("Erro: " . $conn->connect_error);

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) die("Planner não especificado");
$planner_id = $_GET['id'];

$stmt = $conn->prepare("SELECT descricao FROM rotinas WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $planner_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) die("Planner não encontrado!");
$planner = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="editar_planner.css">
    <title>Editar Planner</title>
</head>
<body>
    <h1>Editar Planner</h1>
    <form action="atualizar_planner.php" method="POST">
        <input type="hidden" name="id" value="<?= $planner_id ?>">
        <textarea name="rotina" required><?= htmlspecialchars($planner['descricao']) ?></textarea>
        <br><br>
        <button type="submit">Salvar Alterações</button>
    </form>
    <br>
    <a href="meus_planners.php"><button>Cancelar</button></a>
</body>
</html>