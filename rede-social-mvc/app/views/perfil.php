<?php /** @var array $usuarioLogado */ ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - Rede Social</title>
    <link rel="stylesheet" href="/rede-social-mvc/public/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="navega">
    <a href="/rede-social-mvc/feed"><button title="Feed"><span>🏠</span></button></a>
    <a href="/rede-social-mvc/usuarios"><button title="Buscar Usuários"><span>🔍</span></button></a>
    <a href="/rede-social-mvc/perfil"><button title="Meu Perfil"><span style="color:#2738F5;">👤</span></button></a>
    <a href="/rede-social-mvc/logout"><button title="Sair"><i class="fa-solid fa-arrow-right-from-bracket"></i></button></a>
</div>

<div class="container">
    
    <div style="width:100%; background: white; padding: 35px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); text-align: center; margin-bottom: 20px; border: 1px solid #eef2f5;">
        
        <?php if (!empty($erro)): ?>
            <p style="color:#ef4444; margin-bottom: 15px; font-size:14px; font-weight:500;"><?php echo $erro; ?></p>
        <?php endif; ?>

        <?php if (!empty($sucesso)): ?>
            <p style="color:#22c55e; margin-bottom: 15px; font-size:14px; font-weight:500;"><?php echo $sucesso; ?></p>
        <?php endif; ?>

        <div style="position: relative; display: inline-block;">
            <img src="/rede-social-mvc/public/uploads/<?php echo !empty($usuarioLogado['foto']) ? $usuarioLogado['foto'] : 'padrao.png'; ?>" 
                 style="width: 125px; height: 125px; border-radius: 50%; object-fit: cover; border: 3px solid #2738F5; box-shadow: 0 4px 10px rgba(0,0,0,0.1);"
                 onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/149/149071.png';">
            
            <form method="POST" enctype="multipart/form-data" style="position: absolute; bottom: 0; right: 0;">
                <label for="foto" style="background: #2738F5; color: white; width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.2); transition: 0.2s;">
                    <i class="fa-solid fa-camera" style="font-size: 14px;"></i>
                </label>
                <input type="file" id="foto" name="foto" accept="image/*" style="display: none;" onchange="this.form.submit()">
            </form>
        </div>

        <h2 style="margin-top:15px; font-weight: 600; color:#222;"><?php echo htmlspecialchars($usuarioLogado['nome']); ?></h2>
        <p style="color:#888; font-size:14px; margin-bottom: 5px;">@<?php echo htmlspecialchars($usuarioLogado['username']); ?></p>
    </div>

    <div style="width:100%; background: white; padding: 25px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-bottom: 20px; border: 1px solid #eef2f5;">
        <h4 style="margin-bottom: 12px; color:#222; font-weight:600;">Minha Biografia</h4>
        <form method="POST" action="/rede-social-mvc/perfil">
            <textarea name="bio" rows="3" placeholder="Escreva algo sobre você..." style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #e2e8f0; background:#f8fafc; resize: none; outline:none; font-size:14px; transition:0.2s;" onfocus="this.style.borderColor='#2738F5'; this.style.backgroundColor='white';"><?php echo htmlspecialchars($usuarioLogado['bio'] ?? ''); ?></textarea>
            <button type="submit" name="atualizar_bio" style="margin-top: 12px; background: #22c55e; color: white; border: none; padding: 10px 20px; border-radius: 25px; font-weight: 600; cursor: pointer; transition: 0.2s; font-size:13px; float:right;">
                Salvar Biografia
            </button>
        </form>
        <div style="clear: both;"></div>
    </div>

    <div style="width:100%; text-align: center; background: white; padding: 25px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #eef2f5; margin-bottom: 25px;">
        <p style="color: #666; font-size:14px; margin-bottom: 12px;">Segurança e Privacidade</p>
        <a href="/rede-social-mvc/configuracoes" style="display: inline-block; background: #2738F5; color: white; text-decoration: none; padding: 10px 24px; border-radius: 25px; font-weight: 600; font-size:14px; transition: 0.2s; box-shadow: 0 4px 12px rgba(39, 56, 245, 0.15);">
            ⚙️ Ir para Configurações
        </a>
    </div>

    <h3 style="text-align: left; margin-bottom: 15px; color: #1e293b; font-weight: 600;">Minhas Publicações</h3>

    <?php if (!empty($meusPosts)): ?>
        <?php foreach ($meusPosts as $p): ?>
            <div class="container2" style="background: white; padding: 20px; border-radius: 16px; margin-bottom: 20px; border: 1px solid #eef2f5; text-align: left; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
                
                <div class="post-user2" style="display: flex; gap: 12px; align-items: center; margin-bottom: 12px;">
                    <img src="/rede-social-mvc/public/uploads/<?php echo !empty($usuarioLogado['foto']) ? $usuarioLogado['foto'] : 'padrao.png'; ?>" 
                         style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover;"
                         onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/149/149071.png';">
                    <div class="user-info">
                        <div class="user2" style="font-weight: 600; color: #1e293b;"><?php echo htmlspecialchars($usuarioLogado["nome"]); ?></div>
                        <div class="user-arroba" style="color: #64748b; font-size: 13px;">@<?php echo htmlspecialchars($usuarioLogado["username"]); ?></div>
                    </div>
                </div>

                <div class="conteudo-post" style="font-size: 15px; color: #334155; margin-bottom: 15px; white-space: pre-wrap; line-height: 1.6;">
                    <?php echo nl2br(htmlspecialchars($p["conteudo"])); ?>
                </div>

                <div class="secao-comentarios" style="border-top: 1px solid #f1f5f9; padding-top: 12px; margin-top: 15px;">
                    <div class="lista-comentarios" style="margin-bottom: 12px; max-height: 200px; overflow-y: auto;">
                        <?php if (!empty($p['comentarios'])): ?>
                            <?php foreach ($p['comentarios'] as $c): ?>
                                <div class="item-comentario" style="display: flex; gap: 10px; margin-bottom: 8px; background: #f8fafc; padding: 8px 12px; border-radius: 12px; align-items: flex-start;">
                                    <img src="/rede-social-mvc/public/uploads/<?php echo !empty($c['foto']) ? $c['foto'] : 'padrao.png'; ?>" 
                                         style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover;"
                                         onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/149/149071.png';">
                                    <div style="flex: 1;">
                                        <span style="font-weight: 600; font-size: 12px; color: #1e293b;"><?php echo htmlspecialchars($c['nome']); ?></span>
                                        <p style="font-size: 13px; color: #334155; margin: 2px 0 0 0; line-height: 1.4;"><?php echo htmlspecialchars($c['conteudo']); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p style="font-size: 12px; color: #94a3b8; font-style: italic; margin-bottom: 8px; padding-left: 5px;">Nenhum comentário publicado nesta postagem.</p>
                        <?php endif; ?>
                    </div>

                    <form method="POST" action="/rede-social-mvc/comentar" style="display: flex; gap: 8px;">
                        <input type="hidden" name="post_id" value="<?php echo $p['id']; ?>">
                        <input type="text" name="comentario" placeholder="Escreva um comentário..." required 
                               style="flex: 1; padding: 8px 14px; border: 1px solid #cbd5e1; border-radius: 20px; font-size: 13px; outline: none; transition: 0.2s;"
                               onfocus="this.style.borderColor='#2738F5'">
                        <button type="submit" style="background: #2738F5; color: white; border: none; padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: 600; cursor: pointer; transition: 0.2s;">
                            Enviar
                        </button>
                    </form>
                </div>

            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align: center; color: #94a3b8; font-style: italic; margin-top: 20px;">Você ainda não fez nenhuma publicação.</p>
    <?php endif; ?>
    </div>

</body>
</html>