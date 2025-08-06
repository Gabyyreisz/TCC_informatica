<?php
include 'conexao.php';

$tipo = $_POST['tipo'];
$titulo = $_POST['titulo'];
$texto = $_POST['texto'];
$situacao = $_POST['situacao'];
$anonimo = isset($_POST['anonimo']) ? 'S' : 'N';
$fk_usuario = $_POST['fk_usuario_id'];
$fk_detalhe = $_POST['fk_detalhe_categoria_id'];
$foto = $_FILES['foto']??'sem_foto.jpg';

$stmt = $con->prepare("INSERT INTO doacao (tipo, situacao, anonimo, fk_usuario_id, fk_detalhe_categoria_id, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
if ($stmt->execute([$tipo, $titulo, $texto, $situacao, $anonimo, $fk_usuario, $fk_detalhe, $foto['name']])) {
  if (file_exists($foto['tmp_name'])){
    move_uploaded_file($foto['tmp_name'], 'images/'.$foto['name']);
  }
  echo "Doação cadastrada com sucesso!";
} else {
  http_response_code(500);
  echo "Erro ao salvar doação.";
}
