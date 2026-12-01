<?php
declare(strict_types=1);
require_once __DIR__ . '/../init.php';

if (empty($_SESSION['id_funcionario'])) {
    $_SESSION['id_funcionario'] = 1;
    $_SESSION['funcionario_nome'] = 'Fernanda Lima';
    $_SESSION['funcionario_cargo'] = 'Cabeleireira';
}

$idFuncionario = (int) $_SESSION['id_funcionario'];
$hoje = date('Y-m-d');

$stmtHoje = $pdo->prepare("
    SELECT a.id_agendamento, a.data, a.horario, a.status, a.duracao_minutos,
           c.nome AS cliente_nome, c.telefone AS cliente_telefone,
           p.nome AS procedimento_nome, p.valor AS procedimento_valor
    FROM agendamentos a
    INNER JOIN clientes c ON c.id = a.id_cliente
    INNER JOIN procedimentos p ON p.id_procedimento = a.id_procedimento
    WHERE a.id_funcionario = :id_func AND a.data = :hoje
    ORDER BY a.horario ASC
");
$stmtHoje->execute(['id_func' => $idFuncionario, 'hoje' => $hoje]);
$agendamentosHoje = $stmtHoje->fetchAll();

$stmtProximos = $pdo->prepare("
    SELECT a.id_agendamento, a.data, a.horario, a.status,
           c.nome AS cliente_nome, p.nome AS procedimento_nome, p.valor
    FROM agendamentos a
    INNER JOIN clientes c ON c.id = a.id_cliente
    INNER JOIN procedimentos p ON p.id_procedimento = a.id_procedimento
    WHERE a.id_funcionario = :id_func AND a.data >= :hoje AND a.status <> 'Cancelado'
    ORDER BY a.data ASC, a.horario ASC
    LIMIT 6
");
$stmtProximos->execute(['id_func' => $idFuncionario, 'hoje' => $hoje]);
$proximosAtendimentos = $stmtProximos->fetchAll();

$totalClientes = (int) $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
$totalServicos = (int) $pdo->query("SELECT COUNT(*) FROM procedimentos")->fetchColumn();

$stmtFaturamento = $pdo->prepare("
    SELECT COALESCE(SUM(p.valor), 0)
    FROM agendamentos a
    INNER JOIN procedimentos p ON p.id_procedimento = a.id_procedimento
    WHERE a.id_funcionario = :id_func AND a.status IN ('Confirmado', 'Concluído')
");
$stmtFaturamento->execute(['id_func' => $idFuncionario]);
$faturamentoEstimado = (float) $stmtFaturamento->fetchColumn();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Profissional - Beauty Schedule</title>
   <link rel="stylesheet" href="/app/css/css-func/funcionario-agenda.css">
</head>
<body>
<div class="layout-funcionario">
    <?php require_once __DIR__ . '/../nav-fun.php'; ?>

    <main class="conteudo-principal">
        <header class="topo-pagina">
            <div>
                <h1>Olá, <?= htmlspecialchars($_SESSION['funcionario_nome'] ?? 'Profissional', ENT_QUOTES, 'UTF-8') ?></h1>
                <p>Resumo da sua rotina e atendimentos no Beauty Schedule.</p>
            </div>
            <div class="acoes-topo">
                <a href="novo-horario.php" class="btn-primario"><i class="fa-solid fa-plus"></i> Novo Agendamento</a>
            </div>
        </header>

        <section class="cards-resumo">
            <article class="card-metrica">
                <span>Atendimentos Hoje</span>
                <strong><?= count($agendamentosHoje) ?></strong>
            </article>
            <article class="card-metrica">
                <span>Clientes Cadastrados</span>
                <strong><?= $totalClientes ?></strong>
            </article>
            <article class="card-metrica">
                <span>Serviços Ativos</span>
                <strong><?= $totalServicos ?></strong>
            </article>
            <article class="card-metrica">
                <span>Receita Confirmada</span>
                <strong>R$ <?= number_format($faturamentoEstimado, 2, ',', '.') ?></strong>
            </article>
        </section>

        <section class="painel-card">
            <div class="painel-header">
                <h2>Próximos Atendimentos</h2>
                <a href="agenda.php" class="link-acao">Ver agenda completa</a>
            </div>

            <?php if (empty($proximosAtendimentos)): ?>
                <p class="estado-vazio">Nenhum atendimento futuro agendado.</p>
            <?php else: ?>
                <table class="tabela-padrao">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Horário</th>
                            <th>Cliente</th>
                            <th>Procedimento</th>
                            <th>Valor</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($proximosAtendimentos as $item): ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($item['data'])) ?></td>
                                <td><?= substr($item['horario'], 0, 5) ?></td>
                                <td><?= htmlspecialchars($item['cliente_nome'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($item['procedimento_nome'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>R$ <?= number_format((float) $item['valor'], 2, ',', '.') ?></td>
                                <td><span class="badge status-<?= strtolower($item['status']) ?>"><?= htmlspecialchars($item['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
</div>
</body>
</html>