<?php
declare(strict_types=1);
require_once __DIR__ . '/../init.php';

$servicos = $pdo->query("SELECT id_procedimento, nome, categoria, valor, duracao_minutos, descricao FROM procedimentos ORDER BY categoria ASC, nome ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serviços - Beauty Schedule</title>
    <link rel="stylesheet" href="/app/css/css-func/funcionario-agenda.css">
</head>
<body>
<div class="layout-funcionario">
    <?php require_once __DIR__ . '/../nav-fun.php'; ?>

    <main class="conteudo-principal">
        <header class="topo-pagina">
            <div>
                <h1>Serviços e Procedimentos</h1>
                <p>Catálogo de procedimentos disponíveis para agendamento.</p>
            </div>
            <a href="novo-servico.php" class="btn-primario"><i class="fa-solid fa-plus"></i> Novo Serviço</a>
        </header>

        <section class="painel-card">
            <table class="tabela-padrao">
                <thead>
                    <tr>
                        <th>Serviço</th>
                        <th>Categoria</th>
                        <th>Duração</th>
                        <th>Valor</th>
                        <th>Descrição</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($servicos as $s): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($s['nome'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td><?= htmlspecialchars($s['categoria'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int) $s['duracao_minutos'] ?> min</td>
                            <td>R$ <?= number_format((float) $s['valor'], 2, ',', '.') ?></td>
                            <td><?= htmlspecialchars($s['descricao'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</div>
</body>
</html>