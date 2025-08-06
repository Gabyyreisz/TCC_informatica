<?php
session_start();
if (!$_SESSION['nivel_acesso']) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doações</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
</head>

<body>
    <div class="menu_doacoes">
        <div class="container_menu">
            <h1 class="titulo_pagina"> Doações Disponíveis</h1>
            <div class="menu_interno_doacoes">
                <?php
                $menu = '
                     <div class="navegadores_doacoes">
                        <a href="index.php">Home</a>
                        <a href="">Instituições</a>
                        <a href="">Meu Perfil</a>
                        <a href="sair.php" title="Sair">
                            <i class="fa-solid fa-door-open"></i>
                        </a>
                    </div>
                    ';
                if (isset($_SESSION['nivel_acesso'])) {
                    if ($_SESSION['nivel_acesso'] == 'A') {
                        $menu = '
                     <div class="navegadores_doacoes">
                        <a href="index.php">Home</a>
                        <a href="">Instituições</a>
                        <a href="">Doações</a>
                        <a href="">Meu Perfil</a>
                        <a href="sair.php" title="Sair">
                            <i class="fa-solid fa-door-open"></i>
                        </a>
                    </div>
                    ';
                    } else if ($_SESSION['nivel_acesso'] == 'I') {
                        $menu = '
                     <div class="navegadores_doacoes">
                        <a href="index.php">Home</a>
                        <a href="">Solicitar Doações</a>
                        <a href="perfil.php">Meu Perfil</a>
                        <a href="sair.php" title="Sair">
                            <i class="fa-solid fa-door-open"></i>
                        </a>
                    </div>
                    ';
                    } else if ($_SESSION['nivel_acesso'] == 'U') {
                        $menu = '
                     <div class="navegadores_doacoes">
                        <a href="index.php">Home</a>
                        <a href="">Doações</a>
                        <a href="perfil.php">Meu Perfil</a>
                        <a href="sair.php" title="Sair">
                            <i class="fa-solid fa-door-open"></i>
                        </a>
                    </div>
                    ';
                    }
                }
                echo $menu;
                ?>
            </div>
        </div>
    </div>

    <div class="margin_top_colapse">
        <div class="container_doacoes">


            <div class="grid_postagens">
                <!-- Exemplo de postagem 1 -->
                <div class="card_postagem">
                    <img src="images/roupas.jpg" alt="Roupas para doação" class="imagem_postagem">
                    <div class="conteudo_postagem">
                        <div class="perfil_doador">
                            <div class="avatar_doador">M</div>
                            <span class="nome_doador">Maria Silva</span>
                        </div>
                        <h3 class="titulo_postagem">Roupas Infantis em Ótimo Estado</h3>
                        <p class="descricao_postagem">Lote de roupas infantis tamanhos 2 a 6 anos, incluindo casacos, calças, vestidos e camisetas. Todas as peças estão em excelente estado de conservação e foram pouco usadas.</p>
                        <div class="info_postagem">
                            <span class="categoria_postagem">Roupas</span>
                            <span class="data_postagem">Há 2 dias</span>
                        </div>
                        <div class="acoes_postagem">
                            <button class="btn_acao btn_primario">💬 Conversar</button>
                            <button class="btn_acao btn_secundario">❤️ Salvar</button>
                        </div>
                    </div>
                </div>

                <!-- Exemplo de postagem 2 -->
                <div class="card_postagem">
                    <img src="images/cesta.jpg" alt="Alimentos para doação" class="imagem_postagem">
                    <div class="conteudo_postagem">
                        <div class="perfil_doador">
                            <div class="avatar_doador">J</div>
                            <span class="nome_doador">João Santos</span>
                        </div>
                        <h3 class="titulo_postagem">Cestas Básicas Completas</h3>
                        <p class="descricao_postagem">10 cestas básicas completas com arroz, feijão, óleo, açúcar, sal, macarrão e outros itens essenciais. Válidos por mais 6 meses. Ideal para famílias em situação de vulnerabilidade.</p>
                        <div class="info_postagem">
                            <span class="categoria_postagem">Alimentos</span>
                            <span class="data_postagem">Há 1 dia</span>
                        </div>
                        <div class="acoes_postagem">
                            <button class="btn_acao btn_primario">💬 Conversar</button>
                            <button class="btn_acao btn_secundario">❤️ Salvar</button>
                        </div>
                    </div>
                </div>

                <!-- Exemplo de postagem 3 -->
                <div class="card_postagem">
                    <img src="images/livros.jpg" alt="Livros para doação" class="imagem_postagem">
                    <div class="conteudo_postagem">
                        <div class="perfil_doador">
                            <div class="avatar_doador">A</div>
                            <span class="nome_doador">Ana Costa</span>
                        </div>
                        <h3 class="titulo_postagem">Coleção de Livros Didáticos</h3>
                        <p class="descricao_postagem">Mais de 50 livros didáticos do ensino fundamental e médio, incluindo matemática, português, ciências e história. Todos em bom estado, alguns com anotações a lápis.</p>
                        <div class="info_postagem">
                            <span class="categoria_postagem">Educação</span>
                            <span class="data_postagem">Há 3 dias</span>
                        </div>
                        <div class="acoes_postagem">
                            <button class="btn_acao btn_primario">💬 Conversar</button>
                            <button class="btn_acao btn_secundario">❤️ Salvar</button>
                        </div>
                    </div>
                </div>

                <!-- Exemplo de postagem 4 -->
                <div class="card_postagem">
                    <img src="images/mesa.jpg" alt="Móveis para doação" class="imagem_postagem">
                    <div class="conteudo_postagem">
                        <div class="perfil_doador">
                            <div class="avatar_doador">C</div>
                            <span class="nome_doador">Carlos Oliveira</span>
                        </div>
                        <h3 class="titulo_postagem">Mesa e Cadeiras de Madeira</h3>
                        <p class="descricao_postagem">Mesa redonda de madeira maciça com 4 cadeiras. Perfeita para uma família pequena. Apenas alguns riscos superficiais, mas muito resistente e funcional.</p>
                        <div class="info_postagem">
                            <span class="categoria_postagem">Móveis</span>
                            <span class="data_postagem">Há 5 dias</span>
                        </div>
                        <div class="acoes_postagem">
                            <button class="btn_acao btn_primario">💬 Conversar</button>
                            <button class="btn_acao btn_secundario">❤️ Salvar</button>
                        </div>
                    </div>
                </div>

                <!-- Exemplo de postagem 5 -->
                <div class="card_postagem">
                    <img src="images/jogo.jpg" alt="Brinquedos para doação" class="imagem_postagem">
                    <div class="conteudo_postagem">
                        <div class="perfil_doador">
                            <div class="avatar_doador">L</div>
                            <span class="nome_doador">Lucia Ferreira</span>
                        </div>
                        <h3 class="titulo_postagem">Brinquedos Educativos</h3>
                        <p class="descricao_postagem">Coleção de brinquedos educativos para crianças de 3 a 8 anos. Inclui quebra-cabeças, jogos de memória, blocos de montar e bonecos. Todos higienizados e em perfeito estado.</p>
                        <div class="info_postagem">
                            <span class="categoria_postagem">Brinquedos</span>
                            <span class="data_postagem">Há 1 semana</span>
                        </div>
                        <div class="acoes_postagem">
                            <button class="btn_acao btn_primario">💬 Conversar</button>
                            <button class="btn_acao btn_secundario">❤️ Salvar</button>
                        </div>
                    </div>
                </div>

                <!-- Exemplo de postagem 6 -->
                <div class="card_postagem">
                    <img src="images/computador.jpg" alt="Eletrônicos para doação" class="imagem_postagem">
                    <div class="conteudo_postagem">
                        <div class="perfil_doador">
                            <div class="avatar_doador">R</div>
                            <span class="nome_doador">Ricardo Lima</span>
                        </div>
                        <h3 class="titulo_postagem">Computador Desktop Funcional</h3>
                        <p class="descricao_postagem">Computador desktop básico, ideal para estudos e trabalhos simples. Inclui monitor, teclado e mouse. Funcionando perfeitamente, apenas um pouco antigo mas muito útil.</p>
                        <div class="info_postagem">
                            <span class="categoria_postagem">Eletrônicos</span>
                            <span class="data_postagem">Há 4 dias</span>
                        </div>
                        <div class="acoes_postagem">
                            <button class="btn_acao btn_primario">💬 Conversar</button>
                            <button class="btn_acao btn_secundario">❤️ Salvar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>