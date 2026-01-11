<?php
session_start();

$btnLogin = filter_input(INPUT_POST, 'btnLogin', FILTER_DEFAULT);

if($btnLogin) {
    include_once 'conexao.php';
    $dados_rc = filter_input_array(INPUT_POST, FILTER_DEFAULT);
    $erro = false;
    $dados_st = array_map('strip_tags', $dados_rc);
    $dados = array_map('trim', $dados_st);

    // Verificação de campos obrigatórios
    if(in_array('', $dados)) {
        $erro = true;
        $_SESSION['msg'] = "<p style='color: #f00;'>Erro: Necessário preencher todos os campos!</p>";
    }

    // Se não houver erro, valida o login
    if(!$erro) {
        $result_aluno = "SELECT id, senha FROM alunos WHERE email='". $dados['email'] ."'";
        $resultado_aluno = mysqli_query($sql, $result_aluno);
        if($resultado_aluno && mysqli_num_rows($resultado_aluno) > 0) {
            $row = mysqli_fetch_assoc($resultado_aluno);
            if(password_verify($dados['senha'], $row['senha'])) {
                $_SESSION['aluno_id'] = $row['id'];
                header('Location: prova.php');
            } else {
                $_SESSION['msg'] = "<p style='color: #f00;'>Erro: Senha incorreta!</p>";
            }
        } else {
            $_SESSION['msg'] = "<p style='color: #f00;'>Erro: E-mail não encontrado!</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <?php
        if(isset($_SESSION['msg'])){
            echo $_SESSION['msg'];
            unset($_SESSION['msg']);
        }
    ?>
    <form action="" method="post">
        <input type="email" name="email" placeholder="Digite o e-mail" class="form-control"><br><br>
        <input type="password" name="senha" placeholder="Digite a senha" class="form-control"><br><br>
        <input type="submit" name="btnLogin" value="Entrar" class="button">
    </form>
</body>
</html>