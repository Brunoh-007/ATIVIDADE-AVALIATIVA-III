<?php
require_once __DIR__ . '/../models/Usuario.php';

class AuthController {
    private $db;
    private $usuarioModel;

    public function __construct($conexao) {
        $this->db = $conexao;
        $this->usuarioModel = new Usuario($conexao);
    }

    // Rota: / (Login)
    public function login() {
        $erro = "";

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
            $senha = $_POST["senha"] ?? "";

            if (empty($email) || empty($senha)) {
                $erro = "Preencha todos os campos!";
            } else {
                $usuario = $this->usuarioModel->buscarPorEmail($email);

                if ($usuario && password_verify($senha, $usuario["senha"])) {
                    $_SESSION["usuario_logado"] = $usuario;
                    header("Location: /rede-social-mvc/feed");
                    exit;
                } else {
                    $erro = "E-mail ou senha incorretos!";
                }
            }
        }

        require_once __DIR__ . '/../views/auth/login.php';
    }

    // Rota: /cadastro
    public function cadastro() {
        $erro = "";
        $sucesso = "";

        $nome = $_POST["nome"] ?? "";
        $username = $_POST["username"] ?? "";
        $email = $_POST["email"] ?? "";
        $data = $_POST["data"] ?? "";
        $genero = $_POST["genero"] ?? "";

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nome = htmlspecialchars(trim($nome));
            $username = htmlspecialchars(trim($username));
            $email = filter_var(trim($email), FILTER_SANITIZE_EMAIL);
            $senha = $_POST["senha"] ?? "";
            $confirmar = $_POST["confirmar"] ?? "";
            $data = htmlspecialchars(trim($data));
            $genero = htmlspecialchars(trim($genero));

            if (empty($nome) || empty($username) || empty($email) || empty($senha) || empty($confirmar) || empty($data) || empty($genero)) {
                $erro = "Todos os campos devem ser preenchidos!";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erro = "Email inválido!";
            } elseif (strlen($senha) < 6) {
                $erro = "A senha deve ter no mínimo 6 caracteres!";
            } elseif (!preg_match("/[A-Z]/", $senha)) {
                $erro = "A senha precisa de pelo menos 1 letra maiúscula!";
            } elseif (!preg_match("/[0-9]/", $senha)) {
                $erro = "A senha precisa de pelo menos 1 número!";
            } elseif ($senha !== $confirmar) {
                $erro = "As senhas não coincidem!";
            } else {
                if ($this->usuarioModel->buscarPorEmail($email)) {
                    $erro = "Esse email já está cadastrado!";
                } elseif ($this->usuarioModel->buscarPorUsername($username)) {
                    $erro = "Esse usuário já existe!";
                } else {
                    if ($this->usuarioModel->cadastrar($nome, $username, $email, $senha, $data, $genero)) {
                        $sucesso = "Conta criada com sucesso! Redirecionando...";
                        $nome = $username = $email = $data = $genero = ""; 
                        header("Refresh: 2; URL=/rede-social-mvc/");
                        exit; // CORRIGIDO: Importante para parar a execução aqui!
                    } else {
                        $erro = "Erro ao salvar no banco de dados.";
                    }
                }
            }
        }

        require_once __DIR__ . '/../views/auth/cadastro.php';
    }

    // Rota: /logout
    public function logout() {
        unset($_SESSION["usuario_logado"]);
        session_destroy();
        header("Location: /rede-social-mvc/");
        exit;
    }
}