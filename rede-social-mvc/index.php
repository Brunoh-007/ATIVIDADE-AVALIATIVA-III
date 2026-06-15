<?php
session_start();

// Carrega a conexão com o banco de dados
require_once __DIR__ . '/config/database.php';

// Captura a URL digitada. Se for vazia, assume a rota raiz '/'
$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Ajuste para ignorar a pasta do projeto caso não esteja usando VirtualHost do Laragon
// Exemplo: se a url for "/rede-social-mvc/feed", vira apenas "/feed"
$script_name = str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']);
if (strpos($url, $script_name) === 0) {
    $url = substr($url, strlen($script_name));
}
if (empty($url)) {
    $url = '/';
}

// Carrega o sistema de rotas passando a URL atual e a conexão do banco
require_once __DIR__ . '/routes/web.php';

