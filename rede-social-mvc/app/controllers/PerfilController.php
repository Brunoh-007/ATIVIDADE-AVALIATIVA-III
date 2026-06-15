<?php
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/Comentario.php'; // Adicionado o Model de comentário

class PerfilController {
    private $db;
    private $usuarioModel;
    private $postModel;
    private $comentarioModel;

    public function __construct($conexao) {
        $this->db = $conexao;
        $this->usuarioModel = new Usuario($conexao);
        $this->postModel = new Post($conexao);
        $this->comentarioModel = new Comentario($conexao); // Instanciado
    }

    // Rota: /perfil (Meu Perfil)
    public function meuPerfil() {
        if (!isset($_SESSION["usuario_logado"])) {
            header("Location: /rede-social-mvc/");
            exit;
        }

        $usuarioLogado = $_SESSION["usuario_logado"];
        $erro = "";
        $sucesso = "";

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
                $arquivo = $_FILES['foto'];
                $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
                if (in_array($extensao, ['jpg', 'jpeg', 'png'])) {
                    $novoNomeFoto = uniqid() . "." . $extensao;
                    if (move_uploaded_file($arquivo['tmp_name'], __DIR__ . '/../../public/uploads/' . $novoNomeFoto)) {
                        $sql = "UPDATE usuarios SET foto = ? WHERE id = ?";
                        if ($stmt = $this->db->prepare($sql)) {
                            $stmt->bind_param("si", $novoNomeFoto, $usuarioLogado['id']);
                            $stmt->execute();
                            $_SESSION["usuario_logado"]['foto'] = $novoNomeFoto;
                            $usuarioLogado['foto'] = $novoNomeFoto;
                            $sucesso = "Foto atualizada com sucesso!";
                            $stmt->close();
                        }
                    }
                }
            }

            if (isset($_POST['atualizar_bio'])) {
                $bio = trim($_POST['bio'] ?? '');
                $sql = "UPDATE usuarios SET bio = ? WHERE id = ?";
                if ($stmt = $this->db->prepare($sql)) {
                    $stmt->bind_param("si", $bio, $usuarioLogado['id']);
                    $stmt->execute();
                    $_SESSION["usuario_logado"]['bio'] = $bio;
                    $usuarioLogado['bio'] = $bio;
                    $sucesso = "Biografia atualizada!";
                    $stmt->close();
                }
            }
        }

        $meusPosts = $this->postModel->listarPorUsuario($usuarioLogado['id'], $usuarioLogado['id']);

        // 💬 INJEÇÃO DE COMENTÁRIOS: Carrega comentários dos posts no meu perfil
        foreach ($meusPosts as &$p) {
            $p['comentarios'] = $this->comentarioModel->listarPorPost($p['id']);
        }

        require_once __DIR__ . '/../views/perfil.php';
    }

    // Rota: /configuracoes
    public function configuracoes() {
        if (!isset($_SESSION["usuario_logado"])) {
            header("Location: /rede-social-mvc/");
            exit;
        }

        $usuarioLogado = $_SESSION["usuario_logado"];
        $erro = "";
        $sucesso = "";

        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['atualizar_senha'])) {
            $senhaAtual = $_POST['senha_atual'] ?? '';
            $novaSenha = $_POST['nova_senha'] ?? '';
            $confirmar = $_POST['confirmar_nova'] ?? '';

            $dadosUser = $this->usuarioModel->buscarPorEmail($usuarioLogado['email']);
            if (!$dadosUser || !password_verify($senhaAtual, $dadosUser['senha'])) {
                $erro = "A senha atual está incorreta!";
            } elseif (strlen($novaSenha) < 6) {
                $erro = "A nova senha deve ter no mínimo 6 caracteres!";
            } elseif ($novaSenha !== $confirmar) {
                $erro = "As senhas não coincidem!";
            } else {
                $novaSenhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);
                $sql = "UPDATE usuarios SET senha = ? WHERE id = ?";
                if ($stmt = $this->db->prepare($sql)) {
                    $stmt->bind_param("si", $novaSenhaHash, $usuarioLogado['id']);
                    if ($stmt->execute()) {
                        $sucesso = "Senha updated com sucesso!";
                    } else {
                        $erro = "Erro ao atualizar a senha.";
                    }
                    $stmt->close();
                }
            }
        }

        require_once __DIR__ . '/../views/configuracoes.php';
    }

    // Rota: /seguir
    public function processarSeguir() {
        if (!isset($_SESSION["usuario_logado"]) || $_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: /rede-social-mvc/");
            exit;
        }

        $usuarioLogado = $_SESSION["usuario_logado"];
        $idPerfilVisitado = isset($_POST['usuario_id']) ? (int)$_POST['usuario_id'] : 0;
        $acao = $_POST['acao'] ?? '';

        if ($idPerfilVisitado > 0 && $idPerfilVisitado !== (int)$usuarioLogado['id']) {
            if ($acao === 'follow') {
                $sql = "INSERT IGNORE INTO seguidores (seguidor_id, seguindo_id) VALUES (?, ?)";
                if ($stmt = $this->db->prepare($sql)) {
                    $stmt->bind_param("ii", $usuarioLogado['id'], $idPerfilVisitado);
                    $stmt->execute();
                    $stmt->close();
                }
            } elseif ($acao === 'unfollow') {
                $sql = "DELETE FROM seguidores WHERE seguidor_id = ? AND seguindo_id = ?";
                if ($stmt = $this->db->prepare($sql)) {
                    $stmt->bind_param("ii", $usuarioLogado['id'], $idPerfilVisitado);
                    $stmt->execute();
                    $stmt->close();
                }
            }
        }

        header("Location: /rede-social-mvc/usuario?id=" . $idPerfilVisitado);
        exit;
    }

    // Rota: /usuario?id=X (Perfil de Outros Usuários)
    public function perfilAlheio() {
        if (!isset($_SESSION["usuario_logado"])) {
            header("Location: /rede-social-mvc/");
            exit;
        }

        $usuarioLogado = $_SESSION["usuario_logado"];
        $idPerfil = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($idPerfil === (int)$usuarioLogado['id']) {
            header("Location: /rede-social-mvc/perfil");
            exit;
        }

        $usuarioPerfil = null;
        $sql = "SELECT id, nome, username, foto, genero, bio, created_at FROM usuarios WHERE id = ?";
        if ($stmt = $this->db->prepare($sql)) {
            $stmt->bind_param("i", $idPerfil);
            $stmt->execute();
            $resultado = $stmt->get_result();
            if ($resultado->num_rows > 0) {
                $usuarioPerfil = $resultado->fetch_assoc();
            }
            $stmt->close();
        }

        if (!$usuarioPerfil) {
            header("Location: /rede-social-mvc/feed");
            exit;
        }

        $jaSegue = false;
        $sqlSeguindo = "SELECT id FROM seguidores WHERE seguidor_id = ? AND seguindo_id = ?";
        if ($stmt = $this->db->prepare($sqlSeguindo)) {
            $stmt->bind_param("ii", $usuarioLogado['id'], $idPerfil);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                $jaSegue = true;
            }
            $stmt->close();
        }

        $postsPerfil = $this->postModel->listarPorUsuario($idPerfil, $usuarioLogado['id']);

        // 💬 INJEÇÃO DE COMENTÁRIOS: Carrega comentários dos posts do perfil alheio visitado
        foreach ($postsPerfil as &$p) {
            $p['comentarios'] = $this->comentarioModel->listarPorPost($p['id']);
        }

        require_once __DIR__ . '/../views/usuario.php';
    }
}