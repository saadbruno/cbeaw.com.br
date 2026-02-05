<?php

// isso é executado em todas as páginas. Aqui a gente define locale, os segmentos da URL enviada pelo usuário, e meta tags padrão.

setlocale(LC_ALL, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');

require_once "model/directus.php";

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$segments = array_values(array_filter(explode('/', $uri)));


// define meta tags, essas infos podem mudar dependendo da pagina
$host = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];
$config['version'] = "0.1.0";
$meta['title'] = "Confederação Brasileira de Esqui Aquático e Wakeboard";
$meta['description'] = 'Informações sobre o esporte, calendário de eventos, filiação e muito mais.';
$meta['image'] = $_SERVER['REQUEST_SCHEME'] . '://' . $host . '/public/img/og-thumb.jpg';
$meta['url'] = $_SERVER['REQUEST_SCHEME'] . '://' . $host . $_SERVER['REQUEST_URI'];

// pega os itens do menu
require_once "model/menu.php";
$menuItems = getMenuData();