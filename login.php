<?php
require __DIR__ . '/config.php';

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['senha']) && hash_equals(SENHA_ACESSO, $_POST['senha'])) {
        $_SESSION['logado'] = true;
        header('Location: index.php');
        exit;
    } else {
        $erro = 'Senha incorreta.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — <?= htmlspecialchars(NOME_PAINEL) ?></title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: linear-gradient(135deg, #6366f1, #8b5cf6); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
  .card { background: #fff; padding: 40px 32px; border-radius: 14px; box-shadow: 0 20px 50px rgba(0,0,0,.2); max-width: 380px; width: 100%; }
  h1 { font-size: 22px; margin-bottom: 6px; color: #111827; }
  .sub { color: #6b7280; font-size: 14px; margin-bottom: 24px; }
  label { display: block; font-size: 13px; color: #374151; margin-bottom: 6px; font-weight: 600; }
  input { width: 100%; padding: 12px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 15px; margin-bottom: 16px; }
  input:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,.15); }
  button { width: 100%; background: #6366f1; color: #fff; border: none; padding: 13px; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; }
  button:hover { background: #4f46e5; }
  .erro { background: #fee2e2; color: #991b1b; padding: 10px 12px; border-radius: 6px; font-size: 13px; margin-bottom: 14px; }
</style>
</head>
<body>
  <form class="card" method="POST">
    <h1>🔒 <?= htmlspecialchars(NOME_PAINEL) ?></h1>
    <div class="sub">Digite a senha para acessar o painel.</div>
    <?php if ($erro): ?><div class="erro"><?= htmlspecialchars($erro) ?></div><?php endif; ?>
    <label>Senha</label>
    <input type="password" name="senha" autofocus required>
    <button type="submit">Entrar</button>
  </form>
</body>
</html>
