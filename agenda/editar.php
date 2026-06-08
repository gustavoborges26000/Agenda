<?php 
include('conexao.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
} else {
    echo "<div class='mensagem erro'>ID não informado.</div>";
    exit;
}

$sql = "SELECT * FROM contatos WHERE id = $id";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) == 1){
    $contato = mysqli_fetch_assoc($resultado);
} else {
    echo "<div class='mensagem erro'>Contato não encontrado.</div>";
    exit;
}

if (isset($_POST['atualizar'])){

    $novo_nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $novo_endereco = mysqli_real_escape_string($conexao, $_POST['endereco']);
    $novo_fone = mysqli_real_escape_string($conexao, $_POST['fone']);

    $sql2 = "UPDATE contatos SET 
        nome = '$novo_nome',
        endereco = '$novo_endereco',
        telefone = '$novo_fone' 
        WHERE id = $id";

    if (mysqli_query($conexao,$sql2)){
        echo "<div class='mensagem sucesso'>Contato atualizado com sucesso!</div>";
    } else {
        echo "<div class='mensagem erro'>Erro ao atualizar: " . mysqli_error($conexao) . "</div>";
        exit;
    }
}
?>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
<div class="container">
    <div class="topo">
        <h2>Editar Contato</h2>
    </div>
    <div class="formulario">
        <form method="POST">
            Nome:<br>
            <input type="text" name="nome" value="<?php echo $contato['nome']; ?>"><br><br>
            Endereço:<br>
            <input type="text" name="endereco" value="<?php echo $contato['endereco']; ?>"><br><br>
            Telefone:<br>
            <input type="text" name="fone" value="<?php echo $contato['telefone']; ?>"><br><br>
            <input type="submit" name="atualizar" value="Atualizar">
        </form>
        <div class="voltar">
            <a href="index.php">Voltar</a>
        </div>
    </div>
</div>
</body>
</html>