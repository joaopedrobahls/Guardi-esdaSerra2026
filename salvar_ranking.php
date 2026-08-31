<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = mysqli_real_escape_string($conn, $_POST['nome']);
    $escola = mysqli_real_escape_string($conn, $_POST['escola']);
    $pontos = intval($_POST['pontos']);

    $stmt = $conn->prepare("INSERT INTO ranking_quiz (nome, escola, pontuacao) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $nome, $escola, $pontos);
    
    if ($stmt->execute()) {
        echo "<script>alert('Pontuação salva com sucesso!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "Erro ao salvar: " . $conn->error;
    }
}
?>