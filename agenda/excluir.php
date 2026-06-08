<html>
<head>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
<?php  

include('conexao.php');

if(isset($_GET['id'])){

    $id = $_GET['id'];

   

    $sql = "DELETE FROM contatos WHERE id = $id";

    if (mysqli_query($conexao,$sql)){         
        echo '<div class="mensagem"><h2>Contato excluido com sucesso!</h2></div';         
        echo '<div class="voltar"><a href="index.php">VOLTAR</a></div>';         
        exit;
    } else {  
        echo '<div class="mensagem"><h2>Erro ao excluir o contato.</h2></div>' . mysqli_error($conexao);  
        echo '<div class="voltar"><a href="index.php">VOLTAR</a></div>';         
        exit;
}}
?>  
</div>
</body>
</html>   