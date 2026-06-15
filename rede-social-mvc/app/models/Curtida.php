<?php
class Curtida {
    private $db;

    public function __construct($conexao) {
        $this->db = $conexao;
    }

    // Alterna o estado da curtida de forma dinâmica
    public function alternarCurtida($usuario_id, $post_id) {
        $usuario_id = (int)$usuario_id;
        $post_id = (int)$post_id;

        // Verifica se o registro já existe
        $sql_verificar = "SELECT id FROM curtidas WHERE usuario_id = $usuario_id AND post_id = $post_id";
        $resultado = $this->db->query($sql_verificar);

        if ($resultado && $resultado->num_rows > 0) {
            // Se já existir, remove (Decrementar)
            $sql_deletar = "DELETE FROM curtidas WHERE usuario_id = $usuario_id AND post_id = $post_id";
            $this->db->query($sql_deletar);
            return ['status' => 'descurtido'];
        } else {
            // Se não existir, adiciona (Incrementar)
            $sql_inserir = "INSERT INTO curtidas (usuario_id, post_id) VALUES ($usuario_id, $post_id)";
            $this->db->query($sql_inserir);
            return ['status' => 'curtido'];
        }
    }

    // Devolve a quantidade em tempo real para o AJAX
    public function contarCurtidas($post_id) {
        $post_id = (int)$post_id;
        $sql = "SELECT COUNT(*) as total FROM curtidas WHERE post_id = $post_id";
        $res = $this->db->query($sql);
        $dados = $res->fetch_assoc();
        return $dados['total'] ?? 0;
    }
}