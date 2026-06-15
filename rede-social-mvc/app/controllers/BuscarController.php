<?php
require_once __DIR__ . '/../models/Usuario.php';

class BuscarController {
    private $db;
    private $usuarioModel;

    public function __construct($conexao) {
        $this->db = $conexao;
        $this->usuarioModel = new Usuario($conexao);
    }

    public function index() {
        // 🔒 Proteção de sessão
        if (!isset($_SESSION["usuario_logado"])) {
            header("Location: /rede-social-mvc/");
            exit;
        }

        $usuarioLogado = $_SESSION["usuario_logado"];
        $termoBusca = isset($_GET['q']) ? trim($_GET['q']) : '';
        $usuarios = [];

        if (!empty($termoBusca)) {
            // Sintaxe MySQLi com Prepared Statements
            $sql = "SELECT id, nome, username, foto FROM usuarios WHERE id != ? AND (nome LIKE ? OR username LIKE ?) ORDER BY nome ASC";
            if ($stmt = $this->db->prepare($sql)) {
                $likeTermo = "%" . $termoBusca . "%";
                // 'i' para inteiro (id), 's' para string (nome e username)
                $stmt->bind_param("iss", $usuarioLogado['id'], $likeTermo, $likeTermo);
                $stmt->execute();
                
                // Pega o resultado do MySQLi
                $resultado = $stmt->get_result();
                $usuarios = $resultado->fetch_all(MYSQLI_ASSOC);
                $stmt->close();
            }
        } else {
            $sql = "SELECT id, nome, username, foto FROM usuarios WHERE id != ? ORDER BY nome ASC";
            if ($stmt = $this->db->prepare($sql)) {
                $stmt->bind_param("i", $usuarioLogado['id']);
                $stmt->execute();
                
                $resultado = $stmt->get_result();
                $usuarios = $resultado->fetch_all(MYSQLI_ASSOC);
                $stmt->close();
            }
        }

        // Renderiza a view correta
        // Remova o "usuarios/" do caminho se o arquivo estiver direto na raiz de views
require_once __DIR__ . '/../views/buscar_usuarios.php'; 
    }
}