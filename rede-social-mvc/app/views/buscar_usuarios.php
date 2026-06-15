<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar Usuários - Rede Social</title>
    <link rel="stylesheet" href="/rede-social-mvc/public/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="navega">
    <a href="/rede-social-mvc/feed"><button title="Feed"><span>🏠</span></button></a>
    <a href="/rede-social-mvc/usuarios"><button title="Buscar Usuários"><span style="color:#007bff;">🔍</span></button></a>
    <a href="/rede-social-mvc/perfil"><button title="Meu Perfil"><span>👤</span></button></a>
    <a href="/rede-social-mvc/logout"><button title="Sair"><i class="fa-solid fa-arrow-right-from-bracket"></i></button></a>
</div>

<div class="container" style="margin: 0 auto; padding: 20px; width: 100%; max-width: 600px;">

    <form method="GET" action="/rede-social-mvc/usuarios" style="display: flex; gap: 10px; margin-bottom: 20px;">
        <input type="text" name="q" placeholder="Buscar persoas por nome ou @username..." 
               value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>"
               style="flex: 1; padding: 12px; border-radius: 8px; border: 1px solid #ccc; font-family: 'Poppins', sans-serif; font-size: 15px;">
        <button type="submit" style="background: #007bff; color: white; border: none; padding: 0 20px; border-radius: 8px; cursor: pointer;">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
    </form>

    <h3 style="font-family:'Poppins', sans-serif; color:#444; margin-bottom: 15px;">Membros da Rede</h3>

    <div style="display: flex; flex-direction: column; gap: 15px;">
        <?php if (empty($usuarios)): ?>
            <p style="font-family:'Poppins',sans-serif; color: #666;">Ningún usuario atopado.</p>
        <?php else: ?>
            <?php foreach ($usuarios as $u): ?>
                <div style="background: white; padding: 15px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between;">
                    
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <img src="/rede-social-mvc/public/uploads/<?php echo !empty($u['foto']) ? $u['foto'] : 'padrao.png'; ?>" 
                             style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;"
                             onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/149/149071.png';">
                        <div>
                            <div style="font-weight: bold; color: #333; font-family:'Poppins',sans-serif;"><?php echo htmlspecialchars($u["nome"]); ?></div>
                            <div style="color: #888; font-size: 14px;">@<?php echo htmlspecialchars($u["username"]); ?></div>
                        </div>
                    </div>

                    <div>
                        <a href="/rede-social-mvc/usuario?id=<?php echo $u['id']; ?>">
                            <button style="background: #e9ecef; color: #333; border: none; padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: bold; font-family:'Poppins',sans-serif; cursor: pointer;">
                                Ver Perfil
                            </button>
                        </a>
                    </div>

                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>
</body>
</html>