<?php
require __DIR__ . '/config.php';
exigirLogin();

header('Content-Type: application/json; charset=utf-8');

$acao = $_GET['acao'] ?? $_POST['acao'] ?? '';

function responder($dados) {
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

function lerJson() {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

switch ($acao) {

    case 'listar':
        $arquivos = glob(PASTA_DADOS . '/*.json') ?: [];
        $lista = [];
        foreach ($arquivos as $f) {
            $dados = json_decode(file_get_contents($f), true);
            if (!$dados) continue;
            $slug = basename($f, '.json');
            $lista[] = [
                'slug' => $slug,
                'titulo' => $dados['titulo'] ?? $slug,
                'modelo' => $dados['modelo'] ?? 'presell',
                'criado' => $dados['criado'] ?? '',
                'atualizado' => $dados['atualizado'] ?? '',
                'url' => urlBase() . '/paginas/' . $slug . '.html'
            ];
        }
        usort($lista, fn($a,$b) => strcmp($b['atualizado'], $a['atualizado']));
        responder(['ok' => true, 'paginas' => $lista]);
        break;

    case 'salvar':
        $d = lerJson();
        $slugRaw = $d['slug'] ?? ($d['dados']['titulo'] ?? 'pagina');
        $slug = slugify($slugRaw);
        if (!$slug) responder(['ok' => false, 'erro' => 'Nome inválido']);

        $html = $d['html'] ?? '';
        $dados = $d['dados'] ?? [];
        $modelo = $d['modelo'] ?? 'presell';

        if (empty($html)) responder(['ok' => false, 'erro' => 'HTML vazio']);

        $arquivoJson = PASTA_DADOS . '/' . $slug . '.json';
        $criado = file_exists($arquivoJson)
            ? (json_decode(file_get_contents($arquivoJson), true)['criado'] ?? date('c'))
            : date('c');

        $meta = [
            'titulo' => $dados['titulo'] ?? $slug,
            'modelo' => $modelo,
            'dados' => $dados,
            'criado' => $criado,
            'atualizado' => date('c')
        ];

        $okHtml = file_put_contents(PASTA_PAGINAS . '/' . $slug . '.html', $html);
        $okJson = file_put_contents($arquivoJson, json_encode($meta, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        if ($okHtml === false || $okJson === false) {
            responder(['ok' => false, 'erro' => 'Erro ao salvar. Verifique as permissões das pastas paginas/ e dados/.']);
        }

        responder(['ok' => true, 'slug' => $slug, 'url' => urlBase() . '/paginas/' . $slug . '.html']);
        break;

    case 'carregar':
        $slug = slugify($_GET['slug'] ?? '');
        $arquivoJson = PASTA_DADOS . '/' . $slug . '.json';
        if (!file_exists($arquivoJson)) responder(['ok' => false, 'erro' => 'Página não encontrada']);
        $meta = json_decode(file_get_contents($arquivoJson), true);
        responder(['ok' => true, 'slug' => $slug, 'meta' => $meta]);
        break;

    case 'apagar':
        $slug = slugify($_POST['slug'] ?? '');
        if (!$slug) responder(['ok' => false, 'erro' => 'Slug inválido']);
        @unlink(PASTA_PAGINAS . '/' . $slug . '.html');
        @unlink(PASTA_DADOS . '/' . $slug . '.json');
        responder(['ok' => true]);
        break;

    case 'duplicar':
        $slug = slugify($_POST['slug'] ?? '');
        $arquivoJson = PASTA_DADOS . '/' . $slug . '.json';
        if (!file_exists($arquivoJson)) responder(['ok' => false, 'erro' => 'Página não encontrada']);
        $novoSlug = $slug . '-copia';
        $i = 2;
        while (file_exists(PASTA_DADOS . '/' . $novoSlug . '.json')) {
            $novoSlug = $slug . '-copia-' . $i++;
        }
        $meta = json_decode(file_get_contents($arquivoJson), true);
        $meta['criado'] = date('c');
        $meta['atualizado'] = date('c');
        copy(PASTA_PAGINAS . '/' . $slug . '.html', PASTA_PAGINAS . '/' . $novoSlug . '.html');
        file_put_contents(PASTA_DADOS . '/' . $novoSlug . '.json', json_encode($meta, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        responder(['ok' => true, 'slug' => $novoSlug]);
        break;

    default:
        responder(['ok' => false, 'erro' => 'Ação desconhecida']);
}
