<?php
session_start();
if (!isset($_SESSION['aluno_id'])) {
    header('Location: login.php');
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'aula_prova');
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Buscar as questões
$result = $conn->query("SELECT * FROM questoes");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Processar as respostas
    $nota = 0;
    $aluno_id = $_SESSION['aluno_id'];
    $conn->query("INSERT INTO prova (aluno_id) VALUES ($aluno_id)");
    $prova_id = $conn->insert_id;

    foreach ($_POST['resposta'] as $questao_id => $resposta_aluno) {
        $resposta_correta = $conn->query("SELECT resposta_correta FROM questoes WHERE id = $questao_id")->fetch_object()->resposta_correta;
        $correta = $resposta_aluno === $resposta_correta;
        $conn->query("INSERT INTO respostas (prova_id, questao_id, resposta_aluno, correta) VALUES ($prova_id, $questao_id, '$resposta_aluno', $correta)");
        if ($correta) $nota++;
    }

    // Atualizar nota
    $conn->query("UPDATE prova SET nota = $nota WHERE id = $prova_id");
    echo "Prova concluída! Sua nota é: $nota";
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prova</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Prova</h2>
    <form method="POST">
        <?php while ($questao = $result->fetch_assoc()): ?>
            <div class="questao">
                <p><?php echo $questao['enunciado']; ?></p>
                <input type="radio" name="resposta[<?php echo $questao['id']; ?>]" value="a"> <?php echo $questao['alternativa_a']; ?><br>
                <input type="radio" name="resposta[<?php echo $questao['id']; ?>]" value="b"> <?php echo $questao['alternativa_b']; ?><br>
                <input type="radio" name="resposta[<?php echo $questao['id']; ?>]" value="c"> <?php echo $questao['alternativa_c']; ?><br>
                <input type="radio" name="resposta[<?php echo $questao['id']; ?>]" value="d"> <?php echo $questao['alternativa_d']; ?><br>
            </div>
        <?php endwhile; ?>
        <button type="submit">Finalizar Prova</button>
    </form>
</body>
</html>