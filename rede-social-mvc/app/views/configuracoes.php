<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações de Segurança</title>
    <link rel="stylesheet" href="/rede-social-mvc/public/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="navega">
    <a href="/rede-social-mvc/feed"><button title="Feed"><span>🏠</span></button></a>
    <a href="/rede-social-mvc/usuarios"><button title="Buscar Usuários"><span>🔍</span></button></a>
    <a href="/rede-social-mvc/perfil"><button title="Meu Perfil"><span>👤</span></button></a>
    <a href="/rede-social-mvc/logout"><button title="Sair"><i class="fa-solid fa-arrow-right-from-bracket"></i></button></a>
</div>

<div class="container" style="margin: 0 auto; padding: 20px; width: 100%; max-width: 600px;">
    <h2 style="font-family:'Poppins',sans-serif; margin-bottom: 20px;">Configurações do Sistema</h2>

    <?php if (!empty($erro)): ?>
        <p style="color:red; font-family:'Poppins',sans-serif; margin-bottom: 15px;"><?php echo $erro; ?></p>
    <?php endif; ?>

    <?php if (!empty($sucesso)): ?>
        <p style="color:green; font-family:'Poppins',sans-serif; margin-bottom: 15px;"><?php echo $sucesso; ?></p>
    <?php endif; ?>

    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
        <h4 style="font-family:'Poppins', sans-serif; margin-bottom: 15px; color:#333;">Alterar Senha de Acesso</h4>
        
        <form method="POST" action="/rede-social-mvc/configuracoes" style="display:flex; flex-direction:column; gap:12px;">
            <input type="hidden" name="atualizar_senha" value="1">
            
            <label style="font-family:'Poppins',sans-serif; font-size:14px; color:#555;">Senha Atual:</label>
            <input type="password" name="senha_atual" required style="padding:10px; border-radius:6px; border:1px solid #ccc;">

            <label style="font-family:'Poppins',sans-serif; font-size:14px; color:#555;">Nova Senha:</label>
            <input type="password" name="nova_senha" required style="padding:10px; border-radius:6px; border:1px solid #ccc;">

            <label style="font-family:'Poppins',sans-serif; font-size:14px; color:#555;">Confirmar Nova Senha:</label>
            <input type="password" name="confirmar_nova" required style="padding:10px; border-radius:6px; border:1px solid #ccc;">

            <button type="submit" style="background:#28a745; color:white; border:none; padding:10px; border-radius:6px; font-weight:bold; cursor:pointer; font-family:'Poppins',sans-serif;">Atualizar Senha</button>
        </form>
    </div>
    
    <p style="margin-top: 20px;"><a href="/rede-social-mvc/perfil" style="color: #007bff; font-family:'Poppins',sans-serif; text-decoration: none;">← Voltar para o Meu Perfil</a></p>
</div>

</body>
</html>