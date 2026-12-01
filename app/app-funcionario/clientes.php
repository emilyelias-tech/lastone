<?php
declare(strict_types=1);
require_once __DIR__ . '/../init.php';

$busca = trim($_GET['busca'] ?? '');
if ($busca !== '') {
    $stmt = $pdo->prepare("
        SELECT id, nome, telefone, email, data_cadastro
        FROM clientes
        WHERE nome LIKE :b1 OR email LIKE :b2 OR telefone LIKE :b3
        ORDER BY nome ASC
    ");
    $termo = '%' . $busca . '%';
    $stmt->execute(['b1' => $termo, 'b2' => $termo, 'b3' => $termo]);
    $clientes = $stmt->fetchAll();
} else {
    $clientes = $pdo->query("SELECT id, nome, telefone, email, data_cadastro FROM clientes ORDER BY nome ASC")->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes - Beauty Schedule</title>
    <link rel="stylesheet" href="/app/css/css-func/funcionario-agenda.css">
</head>
<body>
<div class="layout-funcionario">
    <?php require_once __DIR__ . '/../nav-fun.php'; ?>

    <main class="conteudo-principal">
        <header class="topo-pagina">
            <div>
                <h1>Clientes</h1>
                <p>Base de clientes cadastrados no salão.</p>
            </div>
            <div class="acoes-topo">
                <form method="GET" class="filtro-inline">
                    <input type="text" name="busca" placeholder="Buscar por nome, e-mail ou telefone..." value="<?= htmlspecialchars($busca, ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="btn-secundario">Buscar</button>
                </form>
                <a href="novo-cliente.php" class="btn-primario"><i class="fa-solid fa-user-plus"></i> Novo Cliente</a>
            </div>
        </header>

        <section class="painel-card">
            <table class="tabela-padrao">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Telefone</th>
                        <th>E-mail</th>
                        <th>Cadastro</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clientes as $cli): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($cli['nome'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td><?= htmlspecialchars($cli['telefone'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($cli['email'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= !empty($cli['data_cadastro']) ? date('d/m/Y', strtotime($cli['data_cadastro'])) : '-' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</div>
</body>
</html>