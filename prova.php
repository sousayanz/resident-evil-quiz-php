<?php
session_start();
if (!isset($_SESSION['aluno_id'])) {
    header('Location: login.php');
    exit();
}

include_once 'conexao.php';

// Buscar as questões da prova
$query = "SELECT * FROM questoes";
$resultado_questoes = mysqli_query($sql, $query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nota = 0;
    $aluno_id = $_SESSION['aluno_id'];
    
    // Inserir dados da prova
    $result_prova = "INSERT INTO prova (aluno_id) VALUES ($aluno_id)";
    mysqli_query($sql, $result_prova);
    $prova_id = mysqli_insert_id($sql);

    foreach ($_POST['resposta'] as $questao_id => $resposta_aluno) {
        $result_questao = "SELECT resposta_correta FROM questoes WHERE id = $questao_id";
        $resposta_correta = mysqli_query($sql, $result_questao);
        $row = mysqli_fetch_assoc($resposta_correta);

        $correta = ($resposta_aluno === $row['resposta_correta']) ? 1 : 0;
        if ($correta) $nota++;

        // Salvar resposta
        $result_resposta = "INSERT INTO respostas (prova_id, questao_id, resposta_aluno, correta) VALUES ($prova_id, $questao_id, '$resposta_aluno', $correta)";
        mysqli_query($sql, $result_resposta);
    }

    // Atualizar a nota da prova
    $result_update_nota = "UPDATE prova SET nota = $nota WHERE id = $prova_id";
    mysqli_query($sql, $result_update_nota);

    $_SESSION['msg'] = "Prova concluída! Sua nota é: $nota";
    header('Location: resultado.php');
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prova</title>
</head>
<body>
    <h2>Prova</h2>
    <form method="POST">
        <?php while ($questao = mysqli_fetch_assoc($resultado_questoes)): ?>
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