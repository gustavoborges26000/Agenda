<html>
<head>
    <title>Contatos - Turma 31</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
<div class="container"> 
    <div class="topo">
        <h1>Agenda - Turma 31</h1> 
    </div>
    <div class="formulario">
        <h2> Cadastro de contatos </h2>
        <form action="salvar.php" method="POST">
            Nome: <input type="text" name="nome"> <br><br>
            Endereço: <input type="text" name="endereco"> <br><br>
            Telefone: <input type="text" name="fone"> <br><br>
            <input type="submit" value="Cadastrar"> <br>
        </form>
    </div>
    <div class="lista">
        <h2>Lista de contatos</h2>
        <?php 
            include ('conexao.php');
            $sql = "SELECT * FROM contatos";

            $resultado = mysqli_query($conexao, $sql);

            if (mysqli_num_rows($resultado) > 0) {
                echo "<table border=2> <th>Nome</th> <th>Endereço</th> <th>Telefone</th>
                <th>Ação</th><th>Ação</th></tr>";
                while ($linha = mysqli_fetch_assoc($resultado)){
                    echo "<tr><td>" . $linha['nome'] . "</td><td>" . 
                    $linha['endereco'] . "</td><td>" . $linha['telefone'] .  "</td>
                    <td> <a href = 'editar.php?id=" . $linha['id']. "'>Editar</a> </td>
                    <td> <a href = 'excluir.php?id=" . $linha['id']. "'
                    onclick='return confirm(\"Tem certeza que deseja excluir este contato?\")'>
                    Excluir </a></td></tr>";
                }
                echo "</table>";
            } else {
                echo "<h3> Nenhum contato encontrado! </h3>";
            }

        ?>
    </div>
</div>
</body>
</html>
