<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="/rede-social-mvc/public/css/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="/rede-social-mvc/public/js/script.js" defer></script>
</head>
<body>
<form method="POST" action="">
    <div class="login-container">
        <h1>Login</h1>
        <?php if (!empty($erro)): ?>
            <p style="color:red; margin-bottom:10px; text-align:center;"><?php echo $erro; ?></p>
        <?php endif; ?>

        <div class="input-box">
            <label>Email:</label>
            <input type="email" name="email" placeholder="Digite seu email" required>
            <i class="fa-solid fa-envelope"></i>
        </div>
        <div class="input-box">
            <label>Senha:</label>
            <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>
            <i class="fa-solid fa-eye" id="toggleSenha" style="cursor:pointer;"></i>
        </div>
        <div class="button-box">
            <button type="submit">Login</button>
        </div>
        <div class="register-box">
            <p>Não tem conta? <a href="/rede-social-mvc/cadastro">Cadastrar-se</a></p>
        </div>
    </div>
</form>
</body>
</html>