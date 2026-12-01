
<?php
require_once 'estado_app.php';

if (!isset($_SESSION['pontos'])) {
    $_SESSION['pontos'] = 0;
}

if (!isset($_SESSION['historico_pontos'])) {
    $_SESSION['historico_pontos'] = [];
}

if (!isset($recompensas) || !is_array($recompensas)) {
    $recompensas = [];
}

$mensagem_resgate = '';
$erro_resgate = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resgatar_id'])) {

    $id_rec = filter_input(INPUT_POST, 'resgatar_id', FILTER_VALIDATE_INT);

    if ($id_rec === false || $id_rec === null || $id_rec <= 0) {

        $erro_resgate = 'Benefício inválido.';

    } else {

        $recompensa_encontrada = false;

        foreach ($recompensas as $rec) {

            if ((int)$rec['id'] === $id_rec) {

                $recompensa_encontrada = true;

                if ($_SESSION['pontos'] >= (int)$rec['custo']) {

                    $_SESSION['pontos'] -= (int)$rec['custo'];

                    array_unshift($_SESSION['historico_pontos'], [
                        'data' => date('d/m/Y'),
                        'descricao' => 'Resgate: ' . $rec['titulo'],
                        'pontos' => '-' . (int)$rec['custo'],
                        'tipo' => 'resgate'
                    ]);
                    header('Location: historico.php?resgatado=1');
                    exit;

                } else {

                    $erro_resgate = 'Pontos insuficientes para este benefício.';

                }

                break;
            }
        }

        if (!$recompensa_encontrada) {
            $erro_resgate = 'Benefício não encontrado.';
        }
    }
}

if (isset($_GET['resgatado']) && $_GET['resgatado'] == '1') {
    $mensagem_resgate = 'Benefício resgatado com sucesso! Seu saldo foi atualizado.';
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="/app/css/configuracao-historico.css">

    <title>Histórico de Pontos |BeautySchedule</title>
</head>

<body class="<?= htmlspecialchars($attr_body_class ?? '') ?>">

 <?php require_once __DIR__ . "/../nav-cli.php" ?>

<main>

    <div class="coluna-esquerda">

        <section class="perfil-section">

            <div class="avatar">
                <?= htmlspecialchars($iniciais ?? '') ?>
            </div>

            <h4><?= htmlspecialchars($nome_cartao ?? '') ?></h4>

            <h6><?= htmlspecialchars($email_cartao ?? '') ?></h6>

            <div class="stats-box">

                <div class="stat-item">
                    <span class="stat-num">12</span>
                    <span class="stat-desc">Cuidados realizados</span>
                </div>

                <div class="stat-divider"></div>

                <div class="stat-item">
                    <span class="stat-num">4.9</span>
                    <span class="stat-desc">Sua avaliação média</span>
                </div>

            </div>

        </section>

        <section class="nav-perfil">

            <a href="configuracao-dados-pessoais.php">
                <span>Dados pessoais</span>
                <span>&gt;</span>
            </a>

            <a href="configuracao-enderecos.php">
                <span>Endereços</span>
                <span>&gt;</span>
            </a>

            <a href="cartoes.php">
                <span>Meus cartões</span>
                <span>&gt;</span>
            </a>

            <a href="configuracao.php">
                <span>Configurações</span>
                <span>&gt;</span>
            </a>

            <a href="historico.php" class="ativo">
                <span>Histórico de pontos</span>
                <span>&gt;</span>
            </a>

        </section>

        <section class="club-card">

            <h4 class="club-title">Beauty club</h4>

            <div class="club-points-box">
                <span class="club-num"><?= (int)$_SESSION['pontos'] ?></span>
                <span class="club-label">Pontos</span>
            </div>

            <p class="club-desc">
                Você pode trocar seus pontos por até R$40 de desconto
            </p>

            <a href="#recompensas" class="club-link">
                Resgatar benefício &rarr;
            </a>

        </section>

    </div>

    <section class="dados-section">

        <p class="subtitulo">Beauty Club</p>

        <h2>Histórico de pontos</h2>

        <?php if ($mensagem_resgate !== ''): ?>

            <p class="msg-sucesso">
                <?= htmlspecialchars($mensagem_resgate) ?>
            </p>

        <?php endif; ?>

        <?php if ($erro_resgate !== ''): ?>

            <p class="msg-erro">
                <?= htmlspecialchars($erro_resgate) ?>
            </p>

        <?php endif; ?>

        <!-- Resumo de Saldo -->

        <div class="card-saldo-destaque">

            <div>
                <span>Saldo disponível</span>

                <h3>
                    <?= (int)$_SESSION['pontos'] ?> Pontos
                </h3>
            </div>

            <p>
                A cada R$ 1,00 em cuidados, você acumula 2 pontos no Beauty Club.
            </p>

        </div>

        <!-- Recompensas para Resgate -->

        <h5 class="categoria-titulo" id="recompensas">
            Trocar pontos por benefícios
        </h5>

        <div class="lista-recompensas">

            <?php foreach ($recompensas as $rec): ?>

                <div class="card-recompensa">

                    <div>

                        <h4>
                            <?= htmlspecialchars($rec['titulo']) ?>
                        </h4>

                        <span>
                            <?= (int)$rec['custo'] ?> pontos
                        </span>

                    </div>

                    <?php if ($_SESSION['pontos'] >= (int)$rec['custo']): ?>

                        <form method="POST" action="historico.php">

                            <input
                                type="hidden"
                                name="resgatar_id"
                                value="<?= (int)$rec['id'] ?>"
                            >

                            <button type="submit" class="btn-resgatar">
                                Resgatar
                            </button>

                        </form>

                    <?php else: ?>

                        <span class="btn-indisponivel">
                            Pontos insuficientes
                        </span>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

            <?php if (empty($recompensas)): ?>

                <p>Nenhum benefício disponível no momento.</p>

            <?php endif; ?>

        </div>

        <!-- Extrato de Movimentações -->

        <h5 class="categoria-titulo">
            Extrato de movimentações
        </h5>

        <div class="grupo-cards">

            <?php if (!empty($_SESSION['historico_pontos'])): ?>

                <?php foreach ($_SESSION['historico_pontos'] as $mov): ?>

                    <div class="item-movimento">

                        <div>

                            <h4>
                                <?= htmlspecialchars($mov['descricao'] ?? '') ?>
                            </h4>

                            <p>
                                <?= htmlspecialchars($mov['data'] ?? '') ?>
                            </p>

                        </div>

                        <?php
                        $tipo_movimento = $mov['tipo'] ?? 'ganho';
                        $classe_pontos = $tipo_movimento === 'ganho' ? 'positivo' : 'negativo';
                        ?>

                        <span class="pontos-badge <?= $classe_pontos ?>">

                            <?= htmlspecialchars((string)($mov['pontos'] ?? 0)) ?> pts

                        </span>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="historico-vazio">
                    Você ainda não possui movimentações de pontos.
                </p>

            <?php endif; ?>

        </div>

    </section>

</main>

</body>
</html>
