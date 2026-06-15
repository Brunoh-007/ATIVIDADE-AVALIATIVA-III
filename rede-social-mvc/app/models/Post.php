<?php

class Post {
    private $db;

    public function __construct($conexao) {
        $this->db = $conexao;
    }

    // 📝 Função para criar e salvar uma nova publicação no banco
    public function criar($usuario_id, $conteudo) {
        $usuario_id = (int)$usuario_id;
        $conteudo = trim($conteudo);

        $sql = "INSERT INTO posts (usuario_id, conteudo, created_at) VALUES (?, ?, NOW())";
        
        if ($stmt = $this->db->prepare($sql)) {
            $stmt->bind_param("is", $usuario_id, $conteudo);
            $sucesso = $stmt->execute();
            $stmt->close();
            return $sucesso;
        }
        return false;
    }

    // 🏠 Função do Feed: Puxa todos os posts e também os seus respectivos comentários
    public function listarFeed($usuario_logado_id) {
        $usuario_logado_id = (int)$usuario_logado_id;
        
        $sql = "SELECT p.*, u.nome, u.username, u.foto,
                (SELECT COUNT(*) FROM curtidas WHERE post_id = p.id) AS total_curtidas,
                (SELECT COUNT(*) FROM curtidas WHERE post_id = p.id AND usuario_id = $usuario_logado_id) AS curtiu
                FROM posts p
                JOIN usuarios u ON p.usuario_id = u.id
                ORDER BY p.created_at DESC";
        
        $resultado = $this->db->query($sql);
        
        $posts = [];
        if ($resultado) {
            while ($linha = $resultado->fetch_assoc()) {
                // 💬 BUSCA AUTOMÁTICA: Pega os comentários deste post específico e anexa a ele
                $linha['comentarios'] = $this->buscarComentariosPorPost($linha['id']);
                $posts[] = $linha;
            }
        }
        return $posts;
    }

    // 👤 Função do Perfil: Puxa apenas os posts de um usuário específico (com comentários inclusos)
    public function listarPorUsuario($perfil_usuario_id, $usuario_logado_id) {
        $perfil_usuario_id = (int)$perfil_usuario_id;
        $usuario_logado_id = (int)$usuario_logado_id;
        
        $sql = "SELECT p.*, u.nome, u.username, u.foto,
                (SELECT COUNT(*) FROM curtidas WHERE post_id = p.id) AS total_curtidas,
                (SELECT COUNT(*) FROM curtidas WHERE post_id = p.id AND usuario_id = $usuario_logado_id) AS curtiu
                FROM posts p
                JOIN usuarios u ON p.usuario_id = u.id
                WHERE p.usuario_id = $perfil_usuario_id
                ORDER BY p.created_at DESC";
        
        $resultado = $this->db->query($sql);
        
        $posts = [];
        if ($resultado) {
            while ($linha = $resultado->fetch_assoc()) {
                // 💬 Anexa os comentários do post no perfil do usuário também
                $linha['comentarios'] = $this->buscarComentariosPorPost($linha['id']);
                $posts[] = $linha;
            }
        }
        return $posts;
    }

    // ✨ NOVA FUNÇÃO: Salva o comentário enviado pelo usuário no banco de dados (Padrão MySQLi)
    // ✨ FUNÇÃO ATUALIZADA: Utilizando 'conteudo' em vez de 'texto'
    public function adicionarComentario($usuario_id, $post_id, $texto) {
        $usuario_id = (int)$usuario_id;
        $post_id = (int)$post_id;
        $texto = trim($texto);

        // Alterado de 'texto' para 'conteudo' no comando SQL
        $sql = "INSERT INTO comentarios (usuario_id, post_id, conteudo, created_at) VALUES (?, ?, ?, NOW())";
        
        if ($stmt = $this->db->prepare($sql)) {
            $stmt->bind_param("iis", $usuario_id, $post_id, $texto);
            $sucesso = $stmt->execute();
            $stmt->close();
            return $sucesso;
        }
        return false;
    }

    // ✨ FUNÇÃO ATUALIZADA: Utilizando 'conteudo' em vez de 'texto'
    private function buscarComentariosPorPost($post_id) {
        $post_id = (int)$post_id;
        
        // Alterado c.texto para c.conteudo no comando SQL
        $sql = "SELECT c.id, c.usuario_id, c.post_id, c.conteudo, c.created_at, u.username, u.nome 
                FROM comentarios c 
                JOIN usuarios u ON c.usuario_id = u.id 
                WHERE c.post_id = $post_id 
                ORDER BY c.created_at ASC";
                
        $resultado = $this->db->query($sql);
        $comentarios = [];
        
        if ($resultado) {
            while ($linha = $resultado->fetch_assoc()) {
                $comentarios[] = $linha;
            }
        }
        return $comentarios;
    }
}