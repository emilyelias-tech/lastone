<?php
declare(strict_types=1);
require_once __DIR__ . '/../init.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $valor = (float) str_replace(',', '.', $_POST['valor'] ?? '0');
    $duracao = (int) ($_POST['duracao_minutos'] ?? 60);
    $descricao = trim($_POST['descricao'] ?? '');

    if ($nome !== '' && $categoria !== '' && $valor > 0 && $duracao > 0) {
        $stmt = $pdo->prepare("
            INSERT INTO procedimentos (nome, categoria, valor, duracao_minutos, descricao)
            VALUES (:nome, :categoria, :valor, :duracao, :descricao)
        ");
        $stmt->execute([
            'nome' => $nome,
            'categoria' => $categoria,
            'valor' => $valor,
            'duracao' => $duracao,
            'descricao' => $descricao !== '' ? $descricao : null,
        ]);

        if (!empty($_SESSION['id_funcionario'])) {
            $idProc = (int) $pdo->lastInsertId();
            $stmtVinc = $pdo->prepare("INSERT IGNORE INTO funcionario_procedimentos (id_funcionario, id_procedimento) VALUES (:f, :p)");
            $stmtVinc->execute(['f' => (int) $_SESSION['id_funcionario'], 'p' => $idProc]);
        }

        header('Location: servicos.php');
        exit;
    } else {
        $erro = 'Preencha todos os campos obrigatórios com valores válidos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Serviço - Beauty Schedule</title>
    <link rel="stylesheet" href="/app/css/css-func/funcionario-agenda.css">
</head>
<body>
<div class="layout-funcionario">
    <?php require_once __DIR__ . '/../nav-fun.php'; ?>

    <main class="conteudo-principal">
        <header class="topo-pagina">
            <div>
                <h1>Novo Serviço</h1>
                <p>Cadastre um novo procedimento no catálogo.</p>
            </div>
            <a href="servicos.php" class="btn-secundario">Voltar</a>
        </header>

        <section class="painel-card form-container">
            <?php if ($erro !== ''): ?>
                <div class="alerta-erro"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="POST" class="form-padrao">
                <div class="linha-dupla">
                    <div class="campo">
                        <label for="nome">Nome do Serviço *</label>
                        <input type="text" id="nome" name="nome" required>
                    </div>
                    <div class="campo">
                        <label for="categoria">Categoria *</label>
                        <select id="categoria" name="categoria" required>
                            <option value="Cabelo">Cabelo</option>
                            <option value="Unhas">Unhas</option>
                            <option value="Pele">Pele</option>
                            <option value="Corporais">Corporais</option>
                        </select>
                    </div>
                </div>

                <div class="linha-dupla">
                    <div class="campo">
                        <label for="valor">Valor (R$) *</label>
                        <input type="number" step="0.01" id="valor" name="valor" required>
                    </div>
                    <div class="campo">
                        <label for="duracao_minutos">Duração (minutos) *</label>
                        <input type="number" id="duracao_minutos" name="duracao_minutos" value="60" required>
                    </div>
                </div>

                <div class="campo">
                    <label for="descricao">Descrição</label>
                    <textarea id="descricao" name="descricao" rows="3"></textarea>
                </div>

                <button type="submit" class="btn-primario">Salvar Serviço</button>
            </form>
        </section>
    </main>
</div>
</body>
</html>