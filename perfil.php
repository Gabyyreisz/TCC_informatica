<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style1.css">
</head>

<body>
    <?php
    include "conexao.php";
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();

    function getUsuario($con) {
        $sql = "SELECT * FROM usuario WHERE id=" . $_SESSION['user_id'];
        $result = $con->query($sql);

        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return [];
    }

    // Verificar se o formulário foi submetido
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Obter dados do formulário
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];

        // Prevenir SQL Injection
        $nome = $con->real_escape_string($nome);
        $email = $con->real_escape_string($email);
        $senha = $con->real_escape_string($senha);

        if ($senha != '') {
            $sql = "UPDATE usuario SET nome='$nome', email='$email', senha=SHA1('$senha') WHERE id=" . $_SESSION['user_id'];
        } else {
            $sql = "UPDATE usuario SET nome='$nome', email='$email' WHERE id=" . $_SESSION['user_id'];
        }

        $result = $con->query($sql);

        if ($result) {
            $row = getUsuario($con);
            // Armazenar dados na sessão
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['nome'];
            $error_message = 'Dados Alterados com Sucesso!';
        } else {
            $error_message = 'Erro ao Alterar os Dados do Perfil!';
        }
    }
    $row = getUsuario($con);
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="style1.css">
    </head>

    <body>
        <div class="menu-login">
            <div class="menu_interno">
                <img src="images/Tcc.png" alt="tcc.png" height="100">
                <div class="navegadores">
                    <a href="index.php#conteudo">Home</a>
                    <a href="cadastro_doacoes.php">Cadastro de Doações</a>
                    <a href="index.php#doacoes">Doações</a>
                </div>
            </div>
        </div>

        <div class="login_container">
            <form method="post">

                <?php if (isset($error_message)) { ?>
                    <div class="error-message"><?php echo $error_message; ?></div>
                <?php } ?>

                <h1>Perfil do Usuário</h1>
                <div class="form-group">
                    <label for="nome">Nome:</label>
                    <input type="text" id="nome" name="nome" value="<?= $row['nome'] ?? '' ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?= $row['email'] ?? '' ?>" required>
                </div>

                <div class="form-group">
                    <label for="senha">Senha:</label>
                    <input type="password" id="senha" name="senha" placeholder="Em branco não altera a Senha">
                </div>

                <button class="btn-login">Alterar</button>
            </form>
        </div>

    </body>

    </html>