<?php
if (!isset($url)) {
    header("Location: /");
    exit;
}

switch ($url) {
    case '/':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $controller = new AuthController($conn);
        $controller->login();
        break;

    case '/cadastro':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $controller = new AuthController($conn);
        $controller->cadastro();
        break;

    case '/feed':
        require_once __DIR__ . '/../app/controllers/PostController.php';
        $controller = new PostController($conn);
        $controller->index();
        break;

    case '/comentar':
        require_once __DIR__ . '/../app/controllers/PostController.php';
        $controller = new PostController($conn);
        $controller->comentar();
        break;

    case '/usuarios':
        require_once __DIR__ . '/../app/controllers/BuscarController.php';
        $controller = new BuscarController($conn);
        $controller->index(); 
        break;

    case '/perfil':
        require_once __DIR__ . '/../app/controllers/PerfilController.php';
        $controller = new PerfilController($conn);
        $controller->meuPerfil();
        break;

    case '/configuracoes':
        require_once __DIR__ . '/../app/controllers/PerfilController.php';
        $controller = new PerfilController($conn);
        $controller->configuracoes();
        break;

    case '/seguir':
        require_once __DIR__ . '/../app/controllers/PerfilController.php';
        $controller = new PerfilController($conn);
        $controller->processarSeguir();
        break;

    case '/usuario':
        require_once __DIR__ . '/../app/controllers/PerfilController.php';
        $controller = new PerfilController($conn);
        $controller->perfilAlheio();
        break;

    case '/logout':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        $controller = new AuthController($conn);
        $controller->logout();
        break;

    default:
        http_response_code(404);
        echo "<h3>Página não encontrada! (Erro 404)</h3><a href='/rede-social-mvc/feed'>Voltar para o Feed</a>";
        break;
}