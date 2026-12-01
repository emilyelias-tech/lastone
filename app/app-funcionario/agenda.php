<?php
declare(strict_types=1);
require_once __DIR__ . '/../init.php';

if (empty($_SESSION['id_funcionario'])) {
    $_SESSION['id_funcionario'] = 1;
}
$idFuncionario = (int) $_SESSION['id_funcionario'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_agendamento'], $_POST['novo_status'])) {
    $idAgendamento = (int) $_POST['id_agendamento'];
    $novoStatus = trim($_POST['novo_status']);
    $permitidos = ['Pendente', 'Confirmado', 'Concluído', 'Cancelado'];

    if (in_array($novoStatus, $permitidos, true)) {
        $stmtUpd = $pdo->prepare("UPDATE agendamentos SET status = :status WHERE id_agendamento = :id AND id_funcionario = :id_func");
        $stmtUpd->execute([
            'status' => $novoStatus,
            'id' => $idAgendamento,
            'id_func' => $idFuncionario,
        ]);
    }
    header('Location: agenda.php' . (!empty($_GET['data']) ? '?data=' . urlencode($_GET['data']) : ''));
    exit;
}

$dataFiltro = trim($_GET['data'] ?? '');
$params = ['id_func' => $idFuncionario];
$whereData = '';

if ($dataFiltro !== '') {
    $whereData = ' AND a.data = :data';
    $params['data'] = $dataFiltro;
}

$stmt = $pdo->prepare("
    SELECT a.id_agendamento, a.data, a.horario, a.duracao_minutos, a.status, a.observacao,
           c.nome AS cliente_nome, c.telefone AS cliente_telefone,
           p.nome AS procedimento_nome, p.valor
    FROM agendamentos a
    INNER JOIN clientes c ON c.id = a.id_cliente
    INNER JOIN procedimentos p ON p.id_procedimento = a.id_procedimento
    WHERE a.id_funcionario = :id_func {$whereData}
    ORDER BY a.data DESC, a.horario ASC
");
$stmt->execute($params);
$agendamentos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda - Beauty Schedule</title>
    <link rel="stylesheet" href="/app/css/css-func/funcionario-agenda.css">
</head>
<body>
<div class="layout-funcionario">
    <?php require_once __DIR__ . '/../nav-fun.php'; ?>

    <main class="conteudo-principal">
        <header class="topo-pagina">
            <div>
                <h1>Minha Agenda</h1>
                <p>Gerencie horários marcados e atualize o status dos atendimentos.</p>
            </div>
            <div class="acoes-topo">
                <form method="GET" class="filtro-inline">
                    <input type="date" name="data" value="<?= htmlspecialchars($dataFiltro, ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="btn-secundario">Filtrar</button>
                    <?php if ($dataFiltro !== ''): ?>
                        <a href="agenda.php" class="btn-secundario">Limpar</a>
                    <?php endif; ?>
                </form>
                <a href="novo-horario.php" class="btn-primario"><i class="fa-solid fa-plus"></i> Novo Horário</a>
            </div>
        </header>

        <section class="painel-card">
            <?php if (empty($agendamentos)): ?>
                <p class="estado-vazio">Nenhum agendamento encontrado para o filtro selecionado.</p>
            <?php else: ?>
                <table class="tabela-padrao">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Horário</th>
                            <th>Duração</th>
                            <th>Cliente</th>
                            <th>Procedimento</th>
                            <th>Valor</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($agendamentos as $ag): ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($ag['data'])) ?></td>
                                <td><?= substr($ag['horario'], 0, 5) ?></td>
                                <td><?= (int) $ag['duracao_minutos'] ?> min</td>
                                <td>
                                    <strong><?= htmlspecialchars($ag['cliente_nome'], ENT_QUOTES, 'UTF-8') ?></strong><br>
                                    <small><?= htmlspecialchars($ag['cliente_telefone'] ?? '', ENT_QUOTES, 'UTF-8') ?></small>
                                </td>
                                <td><?= htmlspecialchars($ag['procedimento_nome'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>R$ <?= number_format((float) $ag['valor'], 2, ',', '.') ?></td>
                                <td><span class="badge status-<?= strtolower($ag['status']) ?>"><?= htmlspecialchars($ag['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td>
                                    <form method="POST" class="acoes-status">
                                        <input type="hidden" name="id_agendamento" value="<?= (int) $ag['id_agendamento'] ?>">
                                        <select name="novo_status" onchange="this.form.submit()">
                                            <?php foreach (['Pendente', 'Confirmado', 'Concluído', 'Cancelado'] as $st): ?>
                                                <option value="<?= $st ?>" <?= $ag['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </form>
                                </td>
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