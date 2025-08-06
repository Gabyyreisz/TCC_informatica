<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Listar Doações</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body class="container mt-5">

  <h2>Doações Cadastradas</h2>
  <table class="table table-bordered" id="tabelaDoacoes">
    <thead>
      <tr>
        <th>ID</th>
        <th>Tipo</th>
        <th>Usuário</th>
        <th>Categoria</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>

  <!-- Modal para edição -->
  <div class="modal fade" id="modalEdicao" tabindex="-1">
    <div class="modal-dialog">
      <form id="formEditar" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Editar Doação</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="editId">
          <div class="mb-3">
            <label>Tipo</label>
            <select name="tipo" id="editTipo" class="form-select">
              <option value="D">Dinheiro</option>
              <option value="B">Bem</option>
            </select>
          </div>
          <div class="mb-3">
            <label>Situação</label>
            <select name="situacao" id="editSituacao" class="form-select">
              <option value="A">Ativa</option>
              <option value="I">Inativa</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Salvar</button>
          <button type="button" class="btn btn-danger" id="btnDeletar">Excluir</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const modal = new bootstrap.Modal(document.getElementById('modalEdicao'));

    function carregarDoacoes() {
      $.getJSON('api/listar_doacoes.php', function (dados) {
        let linhas = '';
        dados.forEach(d => {
          linhas += `<tr>
            <td>${d.id}</td>
            <td>${d.tipo}</td>
            <td>${d.nome}</td>
            <td>${d.descricao}</td>
            <td>
              <button class="btn btn-sm btn-primary editar" data-id="${d.id}">Editar</button>
            </td>
          </tr>`;
        });
        $('#tabelaDoacoes tbody').html(linhas);
      });
    }

    $(document).on('click', '.editar', function () {
      const id = $(this).data('id');
      $.getJSON(`api/get_doacao.php?id=${id}`, function (d) {
        $('#editId').val(d.id);
        $('#editTipo').val(d.tipo);
        $('#editSituacao').val(d.situacao);
        modal.show();
      });
    });

    $('#formEditar').submit(function (e) {
      e.preventDefault();
      $.post('api/editar_doacao.php', $(this).serialize(), function () {
        modal.hide();
        carregarDoacoes();
      });
    });

    $('#btnDeletar').click(function () {
      const id = $('#editId').val();
      if (confirm("Deseja realmente excluir?")) {
        $.post('api/deletar_doacao.php', { id }, function () {
          modal.hide();
          carregarDoacoes();
        });
      }
    });

    $(document).ready(carregarDoacoes);
  </script>

</body>
</html>
