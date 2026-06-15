<?php
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/Curtida.php';

class PostController {
    private $db;
    private $postModel;
    private $curtidaModel;

    public function __construct($conexao) {
        $this->db = $conexao;
        $this->postModel = new Post($conexao);
        $this->curtidaModel = new Curtida($conexao);
    }

    public function index() {
        if (!isset($_SESSION["usuario_logado"])) {
            header("Location: /rede-social-mvc/");
            exit;
        }

        $usuarioLogado = $_SESSION["usuario_logado"];

        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ajax_action']) && $_POST['ajax_action'] == 'curtir') {
            header('Content-Type: application/json');
            $post_id = (int)($_POST['post_id'] ?? 0);
            
            if ($post_id > 0) {
                $retorno = $this->curtidaModel->alternarCurtida($usuarioLogado['id'], $post_id);
                $totalLikes = $this->curtidaModel->contarCurtidas($post_id);
                
                echo json_encode([
                    'status' => $retorno['status'],
                    'total_curtidas' => $totalLikes
                ]);
            }
            exit;
        }

        $erro = "";
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['post'])) {
            $conteudo = trim($_POST['post']);
            if (!empty($conteudo)) {
                $this->postModel->criar($usuarioLogado['id'], $conteudo);
                header("Location: /rede-social-mvc/feed");
                exit;
            } else {
                $erro = "O campo de post não pode estar vazio.";
            }
        }

        $posts = $this->postModel->listarFeed($usuarioLogado['id']);
        
        require_once __DIR__ . '/../views/feed/feed.php';
    }

    public function comentar() {
        if (!isset($_SESSION["usuario_logado"])) {
            header("Location: /rede-social-mvc/");
            exit;
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['post_id']) && isset($_POST['comentario'])) {
            $usuarioLogado = $_SESSION["usuario_logado"];
            $postId = (int)$_POST['post_id'];
            $texto = trim($_POST['comentario']);

            if ($postId > 0 && !empty($texto)) {
                
                $this->postModel->adicionarComentario($usuarioLogado['id'], $postId, $texto);
            }
        }

        header("Location: /rede-social-mvc/feed");
        exit;
    }
}