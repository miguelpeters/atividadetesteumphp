<?php

    // checar se está logado
    session_start();
    if(!isset($_SESSION["usuario"])){
        header("Location: ../index.php");
        exit();
    }
    // incluir o banco de dados 
    include("../infra/db/connect.php");

    // cadastrar usuarios
    if($_SERVER["REQUEST_METHOD"] == "POST"){

        $novoUsuario = $_POST["usuario"];
        $novaSenha = $_POST["senha"];

        $sql = "INSERT INTO users(username, password) VALUES ('$novoUsuario','$novaSenha')";
        // mostrar se o usuario foi cadastrado 
        if($conn->query($sql) === TRUE){

            echo "<script> alert('Usuário Cadastrado com Sucesso!');</script>";

        }else{
            echo "<script> alert('Erro: Usuário Não Cadastrado!');</script>";  
        }

    }

?>

<!-- parte visual do cadastro de usuarios -->
<html lang="en">
<head>
    <!-- conectar com o css e nomear a página -->
    <title>Home</title>
    <link rel="stylesheet" href="../styles/style.css">
</head>
<body>


    <?php
    // incluir o componente navbar a página
    include("components/navbar.php")
    ?>
    <!-- Titulo da página para dar boas vindas ao usuario -->
    <h1>Bem vindo, <?php echo $_SESSION["usuario"]; ?> </h1>

    <a href="logout.php">Sair</a>

    <hr>
    <!-- uma area para adicionar a credencias de outros funcionarios e cadastralos -->
    <h3>Cadastrar Novos Usuários</h3>
    <form method="POST">
        <label>Usuario</label>
        <input type="text" name="usuario"> <br>
        <label>Senha</label>
        <input type="password" name="senha"> <br>
        <br>
        <button type="submit">cadastrar</button>
    </form>

    <hr>

    <?php
    // incluir a table na pagina
    include("components/table.php")
    ?>


</body>
</html>