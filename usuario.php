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

$sql = 'SELECT * FROM usuario';
$res = $con->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuário</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h3>Cadastro de Usuário</h3>

    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Nível de Acesso</th>
                <th>Situação</th>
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
                    $nome = $row['nome'];
                    $email = $row['email'];
                    if ($row['nivel_acesso']=='A') {
                        $nivel = 'Administrador(a)';
                        $a++;
                    } else if ($row['nivel_acesso']=='I') {
                        $nivel = 'Instituição';
                        $i++;
                    } else {
                        $nivel = 'Usuário';
                        $u++;
                    }
                    $situacao = $row['situacao'] ? 'Sim' : 'Não';
            ?>
                    <tr>
                        <td><?= $id ?></td>
                        <td><?= $nome ?></td>
                        <td><?= $email ?></td>
                        <td><?= $nivel ?></td>
                        <td><?= $situacao ?></td>
                        <td>
                            <a href="usuario.php?id=<?= $id ?>&act=E" class="editar">Editar</a>
                            <a href="usuario.php?id=<?= $id ?>&act=D" class="deletar">Deletar</a>
                        </td>
                    </tr>
            <?php }
            } else { ?>
                <tr><td colspan="6">Não há dados para serem exibidos</td></tr>   
            <?php } ?>
        </tbody>
        <tfoot>
            <tr><td colspan="6"><b>Total de Admin:</b> <?=$a?> - <b>Instituições:</b> <?=$i?> - <b>Usuários:</b> <?=$u?></td></tr>
        </tfoot>
    </table>

    <div style="text-align: center; margin-top: 20px">
        <a href="admin.php" 
            style="background: blue; color: white; padding: 10px; 
                   text-align: center; border-radius: 5px">Voltar</a>
    </div>
</body>

</html>