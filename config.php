<?php
// ====================================================
// CONFIGURAÇÕES DO CRIADOR DE PÁGINAS
// ====================================================
// Edite os valores abaixo conforme sua preferência.
// ====================================================

// 1. SENHA DE ACESSO
// Troque "minhasenha123" pela senha que você quiser usar para entrar no painel.
define('SENHA_ACESSO', 'minhasenha123');

// 2. NOME DO PAINEL (aparece no topo)
define('NOME_PAINEL', 'Meu Criador de Páginas');

// 3. PASTA ONDE AS PÁGINAS SERÃO SALVAS (não mexa se não souber)
define('PASTA_PAGINAS', __DIR__ . '/paginas');
define('PASTA_DADOS', __DIR__ . '/dados');

// 4. URL BASE (deixe vazio para detectar automaticamente)
// Se quiser forçar, coloque algo como: 'https://seudominio.com'
define('URL_BASE', '');

// 5. CHAVE DA API OPENAI (para gerar conteúdo com IA)
// Pegue em: https://platform.openai.com/api-keys
// Cadastre US$ 5 de crédito e dá pra gerar centenas de páginas.
// Se deixar vazio, as funções de IA ficam desativadas.
define('OPENAI_API_KEY', '');

// Modelo da OpenAI (gpt-4o-mini é o mais barato e bom o suficiente)
define('OPENAI_MODEL', 'gpt-4o-mini');

// ====================================================
// NÃO MEXA DAQUI PARA BAIXO
// ====================================================
session_start();

function urlBase() {
    if (URL_BASE !== '') return rtrim(URL_BASE, '/');
    $proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $dir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    return $proto . '://' . $host . $dir;
}

function exigirLogin() {
    if (empty($_SESSION['logado'])) {
        header('Location: login.php');
        exit;
    }
}

function slugify($txt) {
    $txt = mb_strtolower($txt, 'UTF-8');
    $txt = preg_replace('/[áàãâä]/u', 'a', $txt);
    $txt = preg_replace('/[éèêë]/u', 'e', $txt);
    $txt = preg_replace('/[íìîï]/u', 'i', $txt);
    $txt = preg_replace('/[óòõôö]/u', 'o', $txt);
    $txt = preg_replace('/[úùûü]/u', 'u', $txt);
    $txt = preg_replace('/[ç]/u', 'c', $txt);
    $txt = preg_replace('/[^a-z0-9]+/', '-', $txt);
    $txt = trim($txt, '-');
    return $txt ?: 'pagina';
}

if (!is_dir(PASTA_PAGINAS)) @mkdir(PASTA_PAGINAS, 0755, true);
if (!is_dir(PASTA_DADOS)) @mkdir(PASTA_DADOS, 0755, true);
