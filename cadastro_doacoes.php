<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>Cadastro de Doação</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body class="container mt-5">

  <h2>Cadastro de Doação</h2>
  <form id="formDoacao" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="tipo" class="form-label">Tipo</label>
      <select class="form-select" name="tipo" id="tipo" required>
        <option value="B">Bem</option>
      </select>
    </div>
    <div class="mb-3">
      <label for="titulo" class="form-label">Título</label>
      <input type="text" class="form-control" name="titulo" id="titulo" required></select>
    </div>
    <div class="mb-3">
      <label for="texto" class="form-label">Texto</label>
      <textarea class="form-control" name="texto" id="texto" rows="5" cols="40" required></textarea>
    </div>
    <div class="mb-3">
      <label for="usuario" class="form-label">Usuário</label>
      <select class="form-control bg-light" name="fk_usuario_id" id="usuario"></select>
    </div>
    <div class="mb-3">
      <label for="categoria" class="form-label">Categoria</label>
      <select class="form-select" name="fk_detalhe_categoria_id" id="categoria" required></select>
    </div>
    <div class="mb-3">
      <label for="situacao" class="form-label">Situação</label>
      <select class="form-select" name="situacao" id="situacao" required>
        <option value="1">Ativa</option>
        <option value="0">Inativa</option>
      </select>
    </div>
    <div class="form-check mb-3">
      <input class="form-check-input" type="checkbox" name="anonimo" id="anonimo" value="S">
      <label class="form-check-label" for="anonimo">Doação anônima</label>
    </div>
    <div class="mb-3">
      <label for="foto" class="form-label">Foto</label>
      <input type="file" class="form-control" name="foto" id="foto" accept=".jpg, .jpeg, .png">
    </div>
    <button type="submit" class="btn btn-primary">Cadastrar</button>
  </form>

  <div id="mensagem" class="mt-3"></div>

  <script>
    $(document).ready(function() {
      // Carregar usuários
      $.getJSON('api/usuarios.php', function(data) {
        data.forEach(u => $('#usuario').append(`<option value="${u.id}">${u.nome}</option>`));
      });

      // Carregar categorias
      $.getJSON('api/detalhes_categoria.php', function(data) {
        data.forEach(d => $('#categoria').append(`<option value="${d.id}">${d.descricao}</option>`));
      });

      // Envio do formulário
      $('#formDoacao').submit(function(e) {
        e.preventDefault();

        const form = $('#formDoacao')[0];
        const formData = new FormData(form); // coleta dados, incluindo arquivos

        $.ajax({
          url: 'api/salvar_doacao.php',
          type: 'POST',
          data: formData,
          contentType: false, // necessário para enviar multipart/form-data
          processData: false, // impede o jQuery de transformar os dados em string
          success: function(resp) {
            $('#mensagem').html(`<div class="alert alert-success">${resp}</div>`);
            $('#formDoacao')[0].reset();
          },
          error: function() {
            $('#mensagem').html(`<div class="alert alert-danger">Erro ao cadastrar!</div>`);
          }
        });
      });
    });
  </script>

</body>

</html>