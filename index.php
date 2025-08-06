<?php
include 'conexao.php';
$sql = 'select * from doacao';
$res = $con->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comunidade Pinhal</title>
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
</head>

<body>

    <div class="menu">
        <div class="menu_interno">
            <img src="images/Tcc.png" alt="tcc.png" height="100">
            <div class="navegadores">
                <a href="#conteudo">Home</a>
                <a href="#conteudo2">Quem somos</a>
                <a href="#instituicoes">Instituições</a>
                <a href="#doacoes">Doações</a>
                <a href="#contatos">Contatos</a>
                <a href="login.php" title="Login">
                    <i class="fa-solid fa-key"></i>
                </a>
            </div>
        </div>
    </div>

    <body>
        <script>
            window.addEventListener('scroll', function() {
                const menu = document.querySelector('.menu');

                if (window.scrollY > 100) { // Após rolar 100 pixels
                    menu.classList.add('scrolled');
                } else {
                    menu.classList.remove('scrolled');
                }
            });
        </script>
    </body>

    <div class="imagem_fundo">
        <div class="transparencia">
            <div class="conteudo" id="conteudo">

                <h1>Comunidade Pinhal</h1>
                <p>Doe com Amor !<br>Faça a Diferença</p>
                <a href="doacoes.php"><button class="botao_login">Login</button></a>
            </div>
        </div>
    </div>

    <div class="conteudo2" id="conteudo2">
        <div class="conteudo2_esquerda">
            <img src="images/Tcc.png" alt="Tcc.png">
        </div>
        <div class="conteudo2_direita">
            <h1>Quem Somos</h1>
            <h2>Comunidade Pinhal</h2>
            <div class="horizontal"></div>
            </p>
            <p>Esta é uma Comunidade fundada com base na dificuldade dos cidadões em ter acesso a uma plataforma fixa, que as ajudem com necessidades básicas e intermediarias em suas vidas. Então viemos por após elas com o objetivo de mudar essa visão, e mostrar que através de pequenos gestos podemos fazer a diferença.
            </p>
            <br>
        </div>
    </div>

    <div class="instituicoes" id="instituicoes">
        <h1>Instituições</h1>

        <div class="instituicao_container">
            <div class="instituicoes_item">
                <img src="images/instituto.jpg" alt="instituto.jpg">
                <div class="detalhes">
                    <p class="titulo">Instituto Bezerra de Menezes</p>
                    <p>O Instituto Bezerra de Menezes mantido pela Associação Espírita “Vicente de Paulo”, inaugurado em 14 de agosto de 1955, é uma entidade hospitalar filantrópica, destinada ao tratamento de pessoas com distúrbios psiquiátricos e também dependentes químicos, sem distinção de origem, raça, sexo, cor, idade (dentro do permitido por lei), religião ou quaisquer outras formas de discriminação, obrigando-se a manter os serviços hospitalares para uso público, com atendimento 100% SUS.</p>
                    <button>Leia Mais</button>
                </div>
            </div>

            <div class="instituicoes_item">
                <img src="images/educandario.jpg" alt="educandario.jpg">
                <div class="detalhes">
                    <p class="titulo">Educandário de Pinhal</p>
                    <p>O Educandário de Pinhal é uma Entidade de Assistência Social fundada em 17/11/1948. As autoridades da época sentiram necessidade de se construir uma casa onde pudesse cuidar de crianças e adolescentes do sexo masculino e feminino. O projeto foi elaborado, discutido e iniciou-se a construção. O terreno localizado na área central da cidade foi doado por uma família de grande expressão local.</p>
                    <button>Leia Mais</button>
                </div>
            </div>
        </div>

        <div class="instituicao_container">
            <div class="instituicoes_item">
                <img src="images/Lar.png" alt="Lar.png">
                <div class="detalhes">
                    <p class="titulo">Lar da Terceira Idade</p>
                    <p>O Lar da Terceira Idade da Assistência Vicentina, Obra Unida a Sociedade de São Vicente de Paulo, é uma associação de direito privado, filantrópica, beneficente, sem fins lucrativos, de assistência social, fundada em 19 de junho de 1927.
                        O Lar acolhe idosos de ambos em sexos, com 60 anos ou mais, que vivem em situação vulnerável, sem condição digna para permanecer com a família ou que tem seu vínculo familiar rompido, muitas vezes vítima de violência ou em situação de abandono.</p>
                    <button>Leia Mais</button>
                </div>
            </div>

            <div class="instituicoes_item">
                <img src="images/hospital.png" alt="hospital.png">
                <div class="detalhes">
                    <p class="titulo">Hospital Francisco Rosas</p>
                    <p>O Hospital Francisco Rosas, também conhecido como Santa Casa de Misericórdia de Pinhal, é uma entidade filantrópica com 127 anos de história. Fundado em 8 de dezembro de 1892, o hospital é a única unidade hospitalar geral em funcionamento nos municípios de Espírito Santo do Pinhal e Santo Antônio do Jardim</p>
                    <button>Leia Mais</button>
                </div>
            </div>
        </div>
    </div>

    <div class="separacao"></div>

    <div class="doacoes" id="doacoes">
        <h1>Doações</h1>

        <?php
        $i = 0;
        while ($row = $res->fetch_assoc()) {
            if ($i == 0) {
                echo '<div class="doacoes_container">';
            }
        ?>
            <div class="doacoes_item">
                <img src="images/<?= $row['foto'] ?>" alt="" class="imagem_postagem">
                <div class="detalhes_doacoes">
                    <p class="titulo"><?= $row['titulo'] ?></p>
                    <p>
                        <?= $row['texto'] ?>
                    </p>
                    <button>Leia Mais</button>
                </div>
            </div>
        <?php
            $i++;
            if ($i == 2) {
                echo '</div>';
                $i = 0;
            }
        }
        ?>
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