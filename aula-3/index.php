<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de alunos</title>
</head>
<body>
    <h1>Cadastre-se aqui.</h1>
    <form action="" method="post">
        <div>
            <label for="nome">Nome: </label>
            <input type="text" name="nome" id="nome">
        </div> <br>
        <div>
            <label for="email">Email: </label>
            <input type="email" name="email" id="email">
        </div> <br>
        <div>
            <label for="senha">Senha: </label>
            <input type="password" name="senha" id="senha">
        </div> <br>

        <input type="submit" value="Cadastrar">
    </form>

    <div>
        
            <?php 
    
                

                $nome  = $_POST['nome'];
                $email = $_POST['email'];
                
                $senha = $_POST['senha'];
                $hash = password_hash($senha, PASSWORD_DEFAULT);
         
                echo "Olá $nome, Seja muito bem-vindo oa nosso sistema. Por favor, confirme o seu email : $email
                <br> 
                Isso: $hash é o que sera salvo no banco";

            ?>
        
    </div>

</body>
</html>

