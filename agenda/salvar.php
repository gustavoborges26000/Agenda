<html>
<head>
    <title>Contatos - Turma 31</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
<div class="container">
<?php 

include ('conexao.php');

$nome = $_POST['nome'];
$endereco = $_POST['endereco'];
$fone = $_POST['fone'];

$sql = "INSERT INTO contatos (nome, endereco, telefone) 
VALUES ('$nome', '$endereco', '$fone')"; 

if (mysqli_query($conexao,$sql)){
    echo '<div class="mensagem sucesso"><h2> Cadastro realizado com sucesso </h2></div>';
    echo '<div class="voltar"><a href ="index.php">Voltar</a></div>';
} else {
    echo '<div class="mensagem sucesso"><h2>Erro ao salvar o contato!</h2></div>' . mysqli_error($conexao);
}

?>
</div>
</body>
</html>   