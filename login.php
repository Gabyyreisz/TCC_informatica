<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style1.css">
</head>

<body>
    <div class="menu-login">
        <div class="menu_interno">
            <img src="images/Tcc.png" alt="tcc.png" height="100">
            <div class="navegadores">
                <a href="index.php#conteudo">Home</a>
                <a href="index.php#conteudo2">Quem somos</a>
                <a href="index.php#instituicoes">Instituições</a>
                <a href="index.php#doacoes">Doações</a>
                <a href="index.php#contatos">Contatos</a>
            </div>
        </div>
    </div>

    <?php

    include "conexao.php";
    // session_start();
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        echo '<div class="flash-message">' . $message . '</div>';
    }
    // Verificar se o formulário foi submetido
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Obter dados do formulário
        $email = $_POST['email'];
        $senha = $_POST['senha'];

        // Prevenir SQL Injection
        $email = $con->real_escape_string($email);
        $senha = $con->real_escape_string($senha);

        // Consultar banco de dados
        $sql = "SELECT id, nome, nivel_acesso FROM usuario WHERE email = '$email' AND senha = SHA1('$senha')";
        $result = $con->query($sql);

        if ($result->num_rows == 1) {
            // Login bem-sucedido
            $row = $result->fetch_assoc();

            if (!$row['situacao']) {
                $error_message = 'Ativação do login em análise, aguarde o contato por e-mail liberando o acesso ao site!';
            }

            // Armazenar dados na sessão
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['nome'];
            $_SESSION['nivel_acesso'] = $row['nivel_acesso'];

            if ($row['nivel_acesso'] === 'A') {
                header('Location: admin.php');
            } else if ($row['nivel_acesso'] === 'I') {
                header('Location: instituicao.php');
            } else {
                header('Location: doacoes.php');
            }
        } else {
            // Login falhou
            $error_message = 'E-mail ou senha incorretos!';
        }
    }
    ?>

    <div class="login_container">
        <form method="post">
            <h1>Login</h1>

            <?php

            if (@$_SESSION['negado'])
                echo  $_SESSION['negado'];
            ?>


            <?php if (isset($error_message)) { ?>
                <div class="error-message"><?php echo $error_message; ?></div>
            <?php } ?>


            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
            </div>

            <button class="btn-login">Entrar</button>
            <div class="inscrever">
                <a href="cadastro.php">Não tenho cadastro !</a>
            </div>
        </form>
    </div>

    <footer class="site-footer">
        <div class="footer-container" id="contatos">
            <div class="footer-info">
                <h4>Contato</h4>
                <p>Telefone: (11) 91234-5678</p>
                <p>Email: contato@seudominio.com</p>
            </div>
            <div class="footer-rights">
                <p>&copy; <?php echo date("Y"); ?> Comunidade Pinhal.</p>
            </div>
        </div>
    </footer>
</body>

</html>