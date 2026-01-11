<?php
session_start();

$btnCadastroAluno = filter_input(INPUT_POST, 'btnCadAluno', FILTER_DEFAULT);

if($btnCadastroAluno) {
    include_once 'conexao.php';
    $dados_rc = filter_input_array(INPUT_POST, FILTER_DEFAULT);
    $erro = false;
    $dados_st = array_map('strip_tags', $dados_rc);
    $dados = array_map('trim', $dados_st);

    // Verificação de campos obrigatórios
    if(in_array('', $dados)) {
        $erro = true;
        $_SESSION['msg'] = "<p style='color: #f00;'>Erro: Necessário preencher todos os campos!</p>";
    } elseif((strlen($dados['senha'])) < 6) {
        $erro = true;
        $_SESSION['msg'] = "<p style='color: #f00;'>Erro: A senha deve ter no mínimo 6 caracteres!</p>";
    } elseif(stristr($dados['senha'], "&")) {
        $erro = true;
        $_SESSION['msg'] = "<p style='color: #f00;'>Erro: Caracter & utilizado na senha é inválido!</p>";
    } else {
        // Verificando se o e-mail já existe no banco
        $result_aluno = "SELECT id FROM alunos WHERE email='". $dados['email'] ."'";
        $resultado_aluno = mysqli_query($sql, $result_aluno);
        if(($resultado_aluno) AND ($resultado_aluno->num_rows != 0)) {
            $erro = true;
            $_SESSION['msg'] = "<p style='color: #f00;'>Erro: Este e-mail já está cadastrado!</p>";
        }
    }

    // Se não houver erro, insere os dados no banco
    if(!$erro) {
        $dados['senha'] = password_hash($dados['senha'], PASSWORD_DEFAULT);
        $result_aluno = "INSERT INTO alunos (nome, email, senha) VALUES (
            '" .$dados['nome']. "',
            '" .$dados['email']. "',
            '" .$dados['senha']. "'
            )";
        $resultado_aluno = mysqli_query($sql, $result_aluno);
        
        if(mysqli_insert_id($sql)) {
            $_SESSION['msgcad'] = "Aluno cadastrado com sucesso";
        } else {
            $_SESSION['msg'] = "Erro ao cadastrar o aluno";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Aluno</title>
</head>
<body>
    <h2>Cadastrar Aluno</h2>
    <?php
        if(isset($_SESSION['msg'])){
            echo $_SESSION['msg'];
            unset($_SESSION['msg']);
        }
    ?>
    <form action="" method="post">
        <input type="text" name="nome" placeholder="Digite o nome completo" class="form-control"><br><br>
        <input type="email" name="email" placeholder="Digite o e-mail" class="form-control"><br><br>
        <input type="password" name="senha" placeholder="Digite a senha" class="form-control"><br><br>
        <input type="submit" name="btnCadAluno" value="Cadastrar" class="button">
    </form>
</body>
</html>