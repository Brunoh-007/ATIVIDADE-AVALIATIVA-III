<?php
class Comentario {
    private $db;

    public function __construct($conexao) {
        $this->db = $conexao;
    }

    // Salva o comentário no banco de dados
    public function criar($post_id, $usuario_id, $conteudo) {
        $sql = "INSERT INTO comentarios (post_id, usuario_id, conteudo) VALUES (?, ?, ?)";
        if ($stmt = $this->db->prepare($sql)) {
            $stmt->bind_param("iis", $post_id, $usuario_id, $conteudo);
            $resultado = $stmt->execute();
            $stmt->close();
            return $resultado;
        }
        return false;
    }

    // Lista os comentários de um post específico trazendo os dados de quem comentou
    public function listarPorPost($post_id) {
        $sql = "SELECT c.*, u.nome, u.username, u.foto 
                FROM comentarios c 
                JOIN usuarios u ON c.usuario_id = u.id 
                WHERE c.post_id = ? 
                ORDER BY c.created_at ASC";
        
        $comentarios = [];
        if ($stmt = $this->db->prepare($sql)) {
            $stmt->bind_param("i", $post_id);
            $stmt->execute();
            $resultado = $stmt->get_result();
            while ($linha = $resultado->fetch_assoc()) {
                $comentarios[] = $linha;
            }
            $stmt->close();
        }
        return $comentarios;
    }
}