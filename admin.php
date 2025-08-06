 <?php
    session_start();
    if (!$_SESSION['nivel_acesso']) {
        header("Location: login.php");
        exit;
    } else if ($_SESSION['nivel_acesso'] != 'A') {
        $_SESSION['negado'] = '<div style="background-color: yellow; color: red; text-align: center; padding: 10px; margin-bottom: 10px">Nível de acesso não permitido</div>';
        header("Location: login.php?");
        exit;
    } 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área Administrativa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="administrador">
        <a href="usuario.php">Cadastro de Usuário</a>
        <a href="instituicao.php">Cadastro de Instituição</a>
        <a href="sair.php">Sair</a>
    </div>

</body>
</html>