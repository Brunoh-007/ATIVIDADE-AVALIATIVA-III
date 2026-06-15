<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="/rede-social-mvc/public/css/cadastro.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>Criar conta</h2>

            <?php if (!empty($erro)): ?>
                <p style="color:red; margin-bottom:10px; text-align:center;"><?php echo $erro; ?></p>
            <?php endif; ?>

            <?php if (!empty($sucesso)): ?>
                <p style="color:green; margin-bottom:10px; text-align:center;"><?php echo $sucesso; ?></p>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="input-box">
                    <label>Nome completo</label>
                    <input type="text" name="nome" value="<?php echo isset($nome) ? $nome : ''; ?>" required>
                </div>
                <div class="input-box">
                    <label>Username</label>
                    <input type="text" name="username" value="<?php echo isset($username) ? $username : ''; ?>" required>
                </div>
                <div class="input-box">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo isset($email) ? $email : ''; ?>" required>
                </div>
                <div class="input-box">
                    <label>Senha</label>
                    <input type="password" name="senha" required>
                </div>
                <div class="input-box">
                    <label>Confirmar senha</label>
                    <input type="password" name="confirmar" required>
                </div>
                <div class="input-box">
                    <label>Data de nascimento</label>
                    <input type="date" name="data" value="<?php echo isset($data) ? $data : ''; ?>" required>
                </div>
                <div class="input-box">
                    <label>Gênero</label>
                    <select name="genero" required>
                        <option value="">Selecione</option>
                        <option value="Masculino" <?php if(isset($genero) && $genero=="Masculino") echo "selected"; ?>>Masculino</option>
                        <option value="Feminino" <?php if(isset($genero) && $genero=="Feminino") echo "selected"; ?>>Feminino</option>
                        <option value="Outro" <?php if(isset($genero) && $genero=="Outro") echo "selected"; ?>>Outro</option>
                    </select>
                </div>
                <button type="submit" class="login-btn">Cadastrar</button>
            </form>
            <p style="margin-top:15px; text-align:center;">Já tem conta? <a href="/rede-social-mvc/">Fazer Login</a></p>
        </div>
    </div>
</body>
</html>