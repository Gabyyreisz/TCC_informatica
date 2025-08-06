<?php
include "conexao.php";

// Verificar se o formulário foi submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obter dados do formulário
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $rsenha = $_POST['rsenha'] ?? '';
    $nivel = $_POST['nivel'] ?? '';

    $cnpjcpf = $_POST['cnpj_cpf'] ?? '';
    $ierg = $_POST['ie_rg'] ?? '';

    $msg = '';

    if ($nome == '' || $email == '' || $senha == '' || $rsenha == '' || $nivel == '') {
        $msg .= 'Os campos devem ser preenchidos corretamente!<br>';
    }

    if ($nivel == 'I') {
        if ($cnpjcpf == '' || $ierg == '') {
            $msg .= 'Os campos devem ser preenchidos corretamente!<br>';
        }
    }

    if ($nivel == 'A') {
        $msg .= 'O nível Administrador não está disponível para cadastro!<br>';
    }

    if ($senha !== $rsenha) {
        $msg .= 'As senhas precisam ser iguais!<br>';
    }

    if ($msg == '') {
        // Prevenir SQL Injection
        $nome = $con->real_escape_string($nome);
        $email = $con->real_escape_string($email);
        $senha = $con->real_escape_string($senha);
        $rsenha = $con->real_escape_string($rsenha);
        $nivel = $con->real_escape_string($nivel);

        // Consultar banco de dados
        $sql = 'SELECT * FROM usuario WHERE email = ?';
        $stmt = $con->prepare($sql); // prepara e valida o comando SQL
        $stmt->bind_param('s', $email); // define o parâmetro ? no comando SQL como sendo string
        $res = $stmt->execute(); // executa o comando SQL e retorna true=OK ou false=Erro
        $dados = $stmt->get_result(); // retorna os dados da consulta SQL

        if ($res && $dados->num_rows > 0) {
            $msg = 'O e-mail já foi cadastrado!';
        } else {
            if ($nivel == 'I') {
                $sql = "INSERT INTO usuario (nome, email, senha, nivel_acesso) VALUES (?, ?, SHA1(?), ?)";
                $stmt = $con->prepare($sql);
                $stmt->bind_param('ssss', $nome, $email, $senha, $nivel);
                if ($stmt->execute()) {
                    $id = $con->insert_id;
                    $sql = "INSERT INTO instituicao (cnpj_cpf, ie_rg, fk_usuario_id) VALUES (?, ?, ?)";
                    $stmt = $con->prepare($sql);
                    $stmt->bind_param('ssi', $cnpjcpf,  $ierg, $id); // define o parâmetro ? no comando SQL como sendo string
                    if ($stmt->execute()) {
                        $_SESSION['flash_message'] = 'Seu cadastro foi bem-sucedido!';
                        header('Location: login.php');
                        exit();
                    }
                } else {
                    $msg = 'Não foi possível cadastrar o usuário';
                }
            } else {
                $sql = "INSERT INTO usuario (nome, email, senha, nivel_acesso) VALUES (?, ?, SHA1(?), ?)";
                $stmt = $con->prepare($sql);
                $stmt->bind_param('ssss', $nome, $email, $senha, $nivel);
                if ($stmt->execute()) {
                    $_SESSION['flash_message'] = 'Seu cadastro foi bem-sucedido!';
                    header('Location: login.php');
                    exit();
                } else {
                    $msg = 'Não foi possível cadastrar o usuário, tente novamente!';
                }
            }
        }
    }

    if ($msg != '') {
        $error_message = $msg;
    }
}
?>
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


    <div class="login_container" id="cad_usuario" style="padding-top: 115px">
        <form method="post">
            <h1 id="titulo">Cadastro de Usuário</h1>

            <?php if (isset($error_message)) { ?>
                <div class="error-message"><?php echo $error_message; ?></div>
            <?php } ?>

            <?php if (isset($ok_message)) { ?>
                <div class="ok-message"><?php echo $ok_message; ?></div>
            <?php } ?>

            <div class="form-group" style="border:1px solid #CCC; border-radius: 10px; padding: 10px">
                <label><input type="radio" name="nivel" id="radio_usuario" value="U" checked> Usuário</label>
                <label><input type="radio" name="nivel" id="radio_instituicao" value="I"> Instituição</label>
            </div>

            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
            </div>

            <div class="form-group">
                <label for="rsenha">Repetir Senha:</label>
                <input type="password" id="rsenha" name="rsenha" required>
            </div>

            <div class="form-group cnpjcpf">
                <label for="cnpj_cpf">CNPJ_CPF:</label>
                <input type="text" id="cnpj_cpf" name="cnpj_cpf" required>
            </div>

            <div class="form-group ierg">
                <label for="ie_rg">IE/RG:</label>
                <input type="text" id="ie_rg" name="ie_rg" required>
            </div>

            <button class="btn-login">Entrar</button>
        </form>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let radioUsuario = document.getElementById('radio_usuario')
            let radioInstituicao = document.getElementById('radio_instituicao')
            let titulo = document.getElementById('titulo')

            let cnpjcpf = document.querySelector('.cnpjcpf');
            cnpjcpf.innerHTML = '';

            let ierg = document.querySelector('.ierg');
            ierg.innerHTML = '';

            radioUsuario.addEventListener('click', function() {
                cnpjcpf.innerHTML = '';
                ierg.innerHTML = '';
                titulo.innerHTML = 'Cadastro de Usuário';
            });

            radioInstituicao.addEventListener('click', function() {
                cnpjcpf.innerHTML = `<div class="form-group inst">
                                        <label for="cnpj_cpf">CNPJ/CPF:</label>
                                        <input type="text" id="cnpj_cpf" name="cnpj_cpf" required>
                                     </div>`;

                ierg.innerHTML = `<div class="form-group inst">
                                        <label for="ie_rg">IE/RG:</label>
                                        <input type="text" id="ie_rg" name="ie_rg" required>
                                     </div>`;

                titulo.innerHTML = 'Cadastro de Instituição';
            });
        });
    </script>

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