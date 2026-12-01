<?php
declare(strict_types=1);
require_once __DIR__ . '/../init.php';

if (empty($_SESSION['id_funcionario'])) {
    $_SESSION['id_funcionario'] = 1;
}
$idFuncionario = (int) $_SESSION['id_funcionario'];
$erro = '';

$clientes = $pdo->query("SELECT id, nome FROM clientes ORDER BY nome ASC")->fetchAll();
$procedimentos = $pdo->query("SELECT id_procedimento, nome, duracao_minutos, valor FROM procedimentos ORDER BY nome ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idCliente = (int) ($_POST['id_cliente'] ?? 0);
    $idProcedimento = (int) ($_POST['id_procedimento'] ?? 0);
    $data = trim($_POST['data'] ?? '');
    $horario = trim($_POST['horario'] ?? '');
    $observacao = trim($_POST['observacao'] ?? '');

    if ($idCliente > 0 && $idProcedimento > 0 && $data !== '' && $horario !== '') {
        $stmtProc = $pdo->prepare("SELECT duracao_minutos FROM procedimentos WHERE id_procedimento = :id");
        $stmtProc->execute(['id' => $idProcedimento]);
        $duracao = (int) ($stmtProc->fetchColumn() ?: 60);

        $horarioFormatado = strlen($horario) === 5 ? $horario . ':00' : $horario;

        try {
            $stmtIns = $pdo->prepare("
                INSERT INTO agendamentos (data, horario, duracao_minutos, id_funcionario, id_cliente, id_procedimento, status, observacao)
                VALUES (:data, :horario, :duracao, :id_func, :id_cli, :id_proc, 'Confirmado', :obs)
            ");
            $stmtIns->execute([
                'data' => $data,
                'horario' => $horarioFormatado,
                'duracao' => $duracao,
                'id_func' => $idFuncionario,
                'id_cli' => $idCliente,
                'id_proc' => $idProcedimento,
                'obs' => $observacao !== '' ? $observacao : null,
            ]);
            header('Location: agenda.php');
            exit;
        } catch (PDOException $e) {
            if ((int) $e->getCode() === 23000) {
                $erro = 'Já existe um agendamento para você nesta data e horário.';
            } else {
                $erro = 'Erro ao salvar agendamento.';
            }
        }
    } else {
        $erro = 'Preencha todos os campos obrigatórios.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Agendamento - Beauty Schedule</title>
    <link rel="stylesheet" href="/app/css/css-func/funcionario-agenda.css">
</head>
<body>
<div class="layout-funcionario">
    <?php require_once __DIR__ . '/../nav-fun.php'; ?>

    <main class="conteudo-principal">
        <header class="topo-pagina">
            <div>
                <h1>Novo Agendamento</h1>
                <p>Cadastre um horário diretamente na sua agenda.</p>
            </div>
            <a href="agenda.php" class="btn-secundario">Voltar</a>
        </header>

        <section class="painel-card form-container">
            <?php if ($erro !== ''): ?>
                <div class="alerta-erro"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="POST" class="form-padrao">
                <div class="campo">
                    <label for="id_cliente">Cliente *</label>
                    <select id="id_cliente" name="id_cliente" required>
                        <option value="">Selecione um cliente</option>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?= (int) $c['id'] ?>"><?= htmlspecialchars($c['nome'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo">
                    <label for="id_procedimento">Procedimento *</label>
                    <select id="id_procedimento" name="id_procedimento" required>
                        <option value="">Selecione um serviço</option>
                        <?php foreach ($procedimentos as $p): ?>
                            <option value="<?= (int) $p['id_procedimento'] ?>">
                                <?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?> (<?= (int) $p['duracao_minutos'] ?> min - R$ <?= number_format((float) $p['valor'], 2, ',', '.') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="linha-dupla">
                    <div class="campo">
                        <label for="data">Data *</label>
                        <input type="date" id="data" name="data" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="campo">
                        <label for="horario">Horário *</label>
                        <input type="time" id="horario" name="horario" required>
                    </div>
                </div>

                <div class="campo">
                    <label for="observacao">Observações</label>
                    <textarea id="observacao" name="observacao" rows="3" placeholder="Detalhes adicionais do atendimento..."></textarea>
                </div>

                <button type="submit" class="btn-primario">Salvar Agendamento</button>
            </form>
        </section>
    </main>
</div>
</body>
</html>