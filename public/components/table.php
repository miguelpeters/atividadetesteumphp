<!-- tabela de usuarios cadastrados -->

<h3>Usuários Cadastrados</h3>


<table border="1" cellpadding="3">

    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Senha</th>
    </tr>

    <?php
    // conecta com o banco para informar os cadastrados
    $sqlUsuarios = "SELECT * FROM users";
    $resultadoUsuarios = $conn->query($sqlUsuarios);
    
    // atualiza a lista de linha em linha
    while($linha = $resultadoUsuarios->fetch_assoc()){

        // tabela com as linhas de id,usuarios e password
        echo "
        <tr>
            <td>" . $linha["id"]."</td>
            <td>" . $linha["username"]."</td>
            <td>" . $linha["password"]."</td>
        </tr>
        ";

    }


    ?>

</table>