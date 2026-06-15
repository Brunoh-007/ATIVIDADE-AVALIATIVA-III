<?php
class Seguidor {
    private $db;

    public function __construct($conexao) {
        $this->db = $conexao;
    }

    public function seguir($seguidorId, $seguidoId) {
        if ($this->eSeguidor($seguidorId, $seguidoId)) return false;
        
        $sql = "INSERT INTO seguidores (seguidor_id, seguido_id) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$seguidorId, $seguidoId]);
    }

    public function deixarDeSeguir($seguidorId, $seguidoId) {
        $sql = "DELETE FROM seguidores WHERE seguidor_id = ? AND seguido_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$seguidorId, $seguidoId]);
    }

    public function eSeguidor($seguidorId, $seguidoId) {
        $sql = "SELECT id FROM seguidores WHERE seguidor_id = ? AND seguido_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$seguidorId, $seguidoId]);
        return $stmt->fetch() ? true : false;
    }
}