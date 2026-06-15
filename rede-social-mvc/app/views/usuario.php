<?php
// 🛡️ TRAVA DE SEGURANÇA: Se o Controller não enviou os dados do usuário,
// a página não carrega e manda o navegador direto para o feed, evitando o erro na tela.
if (!isset($usuarioPerfil) || empty($usuarioPerfil)) {
    header("Location: /rede-social-mvc/feed");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de <?php echo htmlspecialchars($usuarioPerfil['nome'] ?? 'Usuário'); ?> - Rede Social</title>
    <link rel="stylesheet" href="/rede-social-mvc/public/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="/rede-social-mvc/public/js/script.js" defer></script>
</head>
<body>

<div class="navega">
    <a href="/rede-social-mvc/feed"><button title="Feed"><span>🏠</span></button></a>
    <a href="/rede-social-mvc/usuarios"><button title="Buscar Usuários"><span>🔍</span></button></a>
    <a href="/rede-social-mvc/perfil"><button title="Meu Perfil"><span>👤</span></button></a>
    <a href="/rede-social-mvc/logout"><button title="Sair"><i class="fa-solid fa-arrow-right-from-bracket"></i></button></a>
</div>

<div class="container" style="margin: 0 auto; padding: 20px; width: 600px; max-width: 100%; flex-shrink: 0;">
    
    <div style="background: white; padding: 35px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); text-align: center; margin-bottom: 25px;">
        <img src="/rede-social-mvc/public/uploads/<?php echo !empty($usuarioPerfil['foto']) ? $usuarioPerfil['foto'] : 'padrao.png'; ?>" 
             style="width: 130px; height: 130px; border-radius: 50%; object-fit: cover; border: 3px solid #ccc;"
             onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/149/149071.png';">
        
        <h2 style="font-family:'Poppins',sans-serif; margin: 15px 0 5px 0;"><?php echo htmlspecialchars($usuarioPerfil['nome']); ?></h2>
        <p style="color:#888; font-size:15px; margin-bottom: 15px;">@<?php echo htmlspecialchars($usuarioPerfil['username']); ?></p>

        <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 25px; max-width: 400px; margin-left: auto; margin-right: auto;">
            <p style="font-family:'Poppins',sans-serif; font-size: 14px; color: #555; font-style: italic; white-space: pre-wrap;"><?php echo !empty($usuarioPerfil['bio']) ? htmlspecialchars($usuarioPerfil['bio']) : 'Sem biografia disponível.'; ?></p>
        </div>

        <form method="POST" action="/rede-social-mvc/seguir">
            <input type="hidden" name="usuario_id" value="<?php echo $usuarioPerfil['id']; ?>">
            <?php if (isset($jaSegue) && $jaSegue): ?>
                <button type="submit" name="acao" value="unfollow" style="background: #dc3545; color: white; border: none; padding: 10px 25px; border-radius: 20px; font-weight: bold; cursor: pointer; font-family:'Poppins',sans-serif;">
                    Deixar de Seguir
                </button>
            <?php else: ?>
                <button type="submit" name="acao" value="follow" style="background: #007bff; color: white; border: none; padding: 10px 25px; border-radius: 20px; font-weight: bold; cursor: pointer; font-family:'Poppins',sans-serif;">
                    Seguir
                </button>
            <?php endif; ?>
        </form>
    </div>

    <h3 style="font-family:'Poppins', sans-serif; margin-bottom: 15px; color: #333;">Publicações</h3>
    
    <?php if (empty($postsPerfil)): ?>
        <p style="text-align: center; color: #777; font-family:'Poppins', sans-serif; margin-top: 20px;">Este usuário ainda não fez nenhuma publicação.</p>
    <?php else: ?>
        <?php foreach ($postsPerfil as $p): ?>
            <div class="post" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 15px;">
                <div class="topo-post" style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                    <img src="/rede-social-mvc/public/uploads/<?php echo !empty($p['foto']) ? $p['foto'] : 'padrao.png'; ?>" 
                         style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover;"
                         onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/149/149071.png';">
                    <div style="text-align: left;">
                        <div style="font-weight: bold; color: #333; font-family:'Poppins',sans-serif;"><?php echo htmlspecialchars($p["nome"]); ?></div>
                        <div style="color: #888; font-size: 13px;">@<?php echo htmlspecialchars($p["username"]); ?></div>
                    </div>
                </div>

                <div class="conteudo-post" style="font-family: 'Poppins', sans-serif; margin-bottom: 15px; color: #444; white-space: pre-wrap; text-align: left;"><?php echo htmlspecialchars($p["conteudo"]); ?></div>

                <div class="botoes" style="text-align: left; margin-bottom: 15px;">
                    <button class="btn-like <?php echo !empty($p['curtiu']) ? 'liked' : ''; ?>" data-id="<?php echo $p['id']; ?>" style="border:none; background:none; cursor:pointer; font-size:16px;">
                        <span class="icone"><?php echo !empty($p['curtiu']) ? '❤️' : '🤍'; ?></span> 
                        <span class="like-count" style="font-family:'Poppins',sans-serif; font-size:14px; color:#555;"><?php echo $p['total_curtidas']; ?></span>
                    </button>
                </div>

                <div class="secao-comentarios" style="border-top: 1px solid #f1f5f9; padding-top: 12px; margin-top: 10px;">
                    <div class="lista-comentarios" style="margin-bottom: 12px; max-height: 200px; overflow-y: auto;">
                        <?php if (!empty($p['comentarios'])): ?>
                            <?php foreach ($p['comentarios'] as $c): ?>
                                <div class="item-comentario" style="display: flex; gap: 10px; margin-bottom: 8px; background: #f8fafc; padding: 8px 12px; border-radius: 12px; align-items: flex-start; text-align: left;">
                                    <img src="/rede-social-mvc/public/uploads/<?php echo !empty($c['foto']) ? $c['foto'] : 'padrao.png'; ?>" 
                                         style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover;"
                                         onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/149/149071.png';">
                                    <div style="flex: 1;">
                                        <span style="font-weight: 600; font-size: 12px; color: #1e293b; font-family:'Poppins',sans-serif;"><?php echo htmlspecialchars($c['nome']); ?></span>
                                        <p style="font-size: 13px; color: #334155; margin: 2px 0 0 0; font-family:'Poppins',sans-serif; line-height: 1.4;"><?php echo htmlspecialchars($c['conteudo']); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p style="font-size: 12px; color: #94a3b8; font-style: italic; margin-bottom: 8px; font-family:'Poppins',sans-serif; text-align: left; padding-left: 5px;">Nenhum comentário ainda. Seja o primeiro a comentar!</p>
                        <?php endif; ?>
                    </div>

                    <form method="POST" action="/rede-social-mvc/comentar" style="display: flex; gap: 8px;">
                        <input type="hidden" name="post_id" value="<?php echo $p['id']; ?>">
                        <input type="text" name="comentario" placeholder="Escreve um comentário..." required 
                               style="flex: 1; padding: 8px 14px; border: 1px solid #cbd5e1; border-radius: 20px; font-size: 13px; font-family:'Poppins',sans-serif; outline: none; transition: 0.2s;"
                               onfocus="this.style.borderColor='#007bff'">
                        <button type="submit" style="background: #007bff; color: white; border: none; padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: bold; cursor: pointer; font-family:'Poppins',sans-serif; transition: 0.2s;">
                            Enviar
                        </button>
                    </form>
                </div>

            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <p style="margin-top: 25px; text-align: center;"><a href="/rede-social-mvc/usuarios" style="color: #007bff; font-family:'Poppins',sans-serif; text-decoration: none;">← Voltar para a Busca</a></p>
</div>

</body>
</html>