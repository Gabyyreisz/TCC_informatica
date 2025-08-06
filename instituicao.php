<?php
include_once 'conexao.php';

if (session_status() !== PHP_SESSION_ACTIVE) session_start();

if (!isset($_SESSION['nivel_acesso'])) {
    header('Location: login.php');
    exit;
} else if (isset($_SESSION['nivel_acesso']) && $_SESSION['nivel_acesso'] !== 'A') {
    header('Location: login.php');
    exit;
}

$sql = 'SELECT instituicao.*, usuario.nome FROM instituicao, usuario WHERE instituicao.fk_usuario_id = usuario.id';
$res = $con->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Instituição</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h3>Cadastro de Instituição</h3>

    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>CNPJ/CPF</th>
                <th>IE/RG</th>
                <th>Razão Social</th>
                <th>Usuário</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($res && $res->num_rows > 0) {
                $a = 0;
                $i = 0;
                $u = 0;

                while ($row = $res->fetch_assoc()) {
                    $id = $row['id'];
                    $cnpj_cpf = $row['cnpj_cpf'];
                    $ie_rg = $row['ie_rg'];
                    $razao_social = $row['razao_social'];
                    $nome_usuario = $row['nome'];
            ?>
                    <tr>
                        <td><?= $id ?></td>
                        <td><?= $cnpj_cpf ?></td>
                        <td><?= $ie_rg ?></td>
                        <td><?= $razao_social ?></td>
                        <td><?= $nome_usuario ?></td>
                        <td>
                            <a href="instituicao.php?id=<?= $id ?>&act=E" class="editar">Editar</a>
                            <a href="instituicao.php?id=<?= $id ?>&act=D" class="deletar">Deletar</a>
                        </td>
                    </tr>
                <?php }
            } else { ?>
                <tr>
                    <td colspan="6">Não há dados para serem exibidos</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <div style="text-align: center; margin-top: 20px">
        <a href="admin.php" 
            style="background: blue; color: white; padding: 10px; 
                   text-align: center; border-radius: 5px">Voltar</a>
    </div>
</body>

</html>