<?php /** @var array $usuarioLogado */ ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Feed - Rede Social</title>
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

<div class="container">

    <div class="post-user">
        <div class="perfil">
            <div class="ftusuario">
                <img src="/rede-social-mvc/public/uploads/<?php echo !empty($usuarioLogado['foto']) ? $usuarioLogado['foto'] : 'padrao.png'; ?>" 
                     class="img-avatar-m" 
                     onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/149/149071.png';">
            </div>
            <div>
                <div class="username"><?php echo htmlspecialchars($usuarioLogado["nome"]); ?></div>
                <div class="arroba">@<?php echo htmlspecialchars($usuarioLogado["username"]); ?></div>
            </div>
            <div class="bnt-edit">
                <a href="/rede-social-mvc/perfil"><button>Editar perfil</button></a>
            </div>
        </div>

        <?php if (!empty($erro)): ?>
            <p class="msg-erro"><?php echo $erro; ?></p>
        <?php endif; ?>

        <form method="POST" class="post-box" action="/rede-social-mvc/feed">
            <textarea name="post" rows="3" placeholder="O que você está pensando?" required></textarea>
            <button class="post-btn" type="submit">Postar</button>
        </form>
    </div>

    <?php if (empty($posts)): ?>
        <p class="user-subtitle center-link">Nenhum post para exibir. Comece a seguir utilizadores na aba de busca!</p>
    <?php else: ?>
        <?php foreach ($posts as $p): ?>
            <div class="container2" style="background: white; padding: 20px; border-radius: 16px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #eef2f5;">
                
                <div class="post-user2" style="display: flex; gap: 12px; align-items: center; margin-bottom: 12px;">
                    <img src="/rede-social-mvc/public/uploads/<?php echo !empty($p['foto']) ? $p['foto'] : 'padrao.png'; ?>" 
                         class="img-avatar-s" style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover;"
                         onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/149/149071.png';">
                    <div class="user-info">
                        <div class="user2" style="font-weight: 600; color: #1e293b;"><?php echo htmlspecialchars($p["nome"]); ?></div>
                        <div class="user-arroba" style="color: #64748b; font-size: 13px;">@<?php echo htmlspecialchars($p["username"]); ?></div>
                    </div>
                </div>

                <div class="conteudo-post" style="font-size: 15px; color: #334155; line-height: 1.6; margin-bottom: 15px; white-space: pre-wrap;">
                    <?php echo nl2br(htmlspecialchars($p["conteudo"])); ?>
                </div>

                <div class="botoes" style="display: flex; gap: 15px; margin-bottom: 15px;">
                    <button class="btn-like <?php echo !empty($p['curtiu']) ? 'liked' : ''; ?>" data-id="<?php echo $p['id']; ?>" style="background: none; border: none; cursor: pointer; font-size: 14px; display: flex; align-items: center; gap: 5px;">
                        <span class="icone"><?php echo !empty($p['curtiu']) ? '❤️' : '🤍'; ?></span> 
                        <span class="like-count"><?php echo $p['total_curtidas']; ?></span>
                    </button>
                    <button class="btn-coment js-btn-coment" style="background: none; border: none; cursor: pointer; font-size: 14px; color: #64748b;">
                        💬 Comentários
                    </button>
                </div>

                <div class="secao-comentarios" style="font-family: 'Poppins', sans-serif; background: #f9f9f9; padding: 12px; border-radius: 12px; margin-top: 10px; display: none;">
                    <div class="lista-comentarios" id="lista-<?php echo $p['id']; ?>" style="margin-bottom: 12px;">
                        <?php if (!empty($p['comentarios'])): ?>
                            <?php foreach ($p['comentarios'] as $comentario): ?>
                                <div style="font-size: 13px; margin-bottom: 6px; line-height: 1.4; text-align: left;">
                                    <strong>@<?php echo htmlspecialchars($comentario['username'] ?? $comentario['nome'] ?? 'usuario'); ?>:</strong> 
                                    <?php echo htmlspecialchars($comentario['texto'] ?? $comentario['conteudo'] ?? ''); ?>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p style="font-size: 12px; color: #94a3b8; font-style: italic; margin-bottom: 6px; text-align: left;">Nenhum comentário ainda. Seja o primeiro a comentar!</p>
                        <?php endif; ?>
                    </div>

                    <form method="POST" action="/rede-social-mvc/comentar" style="display: flex; gap: 8px;">
                        <input type="hidden" name="post_id" value="<?php echo $p['id']; ?>">
                        <input type="text" name="comentario" placeholder="Escreve um comentário..." required 
                               style="flex: 1; padding: 8px 14px; border: 1px solid #cbd5e1; border-radius: 20px; font-size: 13px; outline: none; font-family: 'Poppins', sans-serif;">
                        <button type="submit" style="background: #2738F5; color: white; border: none; padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif;">
                            Enviar
                        </button>
                    </form>
                </div>

            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('.js-btn-coment').forEach(botao => {
        botao.addEventListener('click', function() {
            // Encontra o container do post atual
            const container = this.closest('.container2');
            // Seleciona a caixa de comentários deste post específico
            const secao = container.querySelector('.secao-comentarios');
            
            // Alterna a exibição entre bloco (visível) e nenhum (oculto)
            if (secao.style.display === 'none' || secao.style.display === '') {
                secao.style.display = 'block';
            } else {
                secao.style.display = 'none';
            }
        });
    });
});
</script>

</body>
</html>