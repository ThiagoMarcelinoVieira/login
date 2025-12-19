<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LoginDoZero</title>
    <link rel="stylesheet" href="style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <?php
        $emailCadastrado = "thiagomarcelino897@gmail.com";
        $senhaCadastrada = "123";
        $erro = "";

        if(isset($_POST['btnAcessar'])){
            $emailUsuario = $_POST['emailDigitado'];
            $senhaUsuario = $_POST['senhaDigitada'];
            if($emailUsuario == $emailCadastrado && $senhaUsuario == $senhaCadastrada){
                header('Location: https://informaticaparanegocios.com.br/sites/camisa-da-vez/index.php#ultimas-camisas');
                exit;
            }else{
                $erro = "E-mail ou senha inválidos!";
            }
        }
    ?>
    <div class="login">
        <form method="post" action="">
            <h2>Login</h2>
            <div class="emailesenha">
                <label class="label" for="email">E-mail</label>
                <br>
                <input type="text" placeholder="Digite seu E-mail" name="emailDigitado">
                <i class='bx bx-user'></i> 
                <br>
                <label class="label" for="password">Senha</label>
                <br>
                <input type="password" placeholder="Digite sua Senha" name="senhaDigitada">
                <i class='bx bx-key'></i> 
                <br>
            </div>
            <div class="btn">
                <button type="submit" name="btnAcessar">Entrar</button>
                            <?php if(!empty($erro)): ?>
                <p class="erro"><?= $erro ?></p>
            <?php endif; ?>
            </div>
        </form>
    </div>
</body>
</html>
