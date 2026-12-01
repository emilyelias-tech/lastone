<?php
declare(strict_types=1);
require_once __DIR__ . '/../init.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senhaTemporaria = password_hash('123456', PASSWORD_DEFAULT);

    if ($nome !== '' && $email !== '') {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO clientes (nome, telefone, email, senha)
                VALUES (:nome, :telefone, :email, :senha)
            ");
            $stmt->execute([
                'nome' => $nome,
                'telefone' => $telefone !== '' ? $telefone : null,
                'email' => $email,
                'senha' => $senhaTemporaria,
            ]);
            header('Location: clientes.php');
            exit;
        } catch (PDOException $e) {
            $erro = 'Não foi possível cadastrar. Verifique se o e-mail já está em uso.';
        }
    } else {
        $erro = 'Nome e e-mail são obrigatórios.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Cliente - Beauty Schedule</title>
    <link rel="stylesheet" href="/app/css/css-func/funcionario-agenda.css">
</head>
<body>
<div class="layout-funcionario">
    <?php require_once __DIR__ . '/../nav-fun.php'; ?>

    <main class="conteudo-principal">
        <header class="topo-pagina">
            <div>
                <h1>Cadastrar Cliente</h1>
                <p>Adicione um novo cliente para realizar agendamentos.</p>
            </div>
            <a href="clientes.php" class="btn-secundario">Voltar</a>
        </header>

        <section class="painel-card form-container">
            <?php if ($erro !== ''): ?>
                <div class="alerta-erro"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="POST" class="form-padrao">
                <div class="campo">
                    <label for="nome">Nome Completo *</label>
                    <input type="text" id="nome" name="nome" required>
                </div>

                <div class="linha-dupla">
                    <div class="campo">
                        <label for="telefone">Telefone</label>
                        <input type="text" id="telefone" name="telefone" placeholder="(11) 99999-9999">
                    </div>
                    <div class="campo">
                        <label for="email">E-mail *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>

                <button type="submit" class="btn-primario">Salvar Cliente</button>
            </form>
        </section>
    </main>
</div>
</body>
</html>