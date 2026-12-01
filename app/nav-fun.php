<?php
declare(strict_types=1);

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$isInFuncionario = str_ends_with($scriptDir, '/app-funcionario');
$baseApp = $isInFuncionario ? '..' : '.';
$baseFuncionario = $isInFuncionario ? '.' : 'app-funcionario';
$paginaAtual = basename($_SERVER['PHP_SELF'] ?? '');

$nomePerfilNav = $_SESSION['funcionario_nome'] ?? ($_SESSION['perfil']['nome'] ?? 'Profissional');
$cargoPerfilNav = $_SESSION['funcionario_cargo'] ?? 'Especialista';
$fotoPerfilNav = $_SESSION['perfil']['foto'] ?? 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=200&q=80';
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="<?= $baseApp ?>/css/css-func/funcionario.css">

<aside class="navbar">
    <div>
        <div class="brand">
            <a href="<?= $baseFuncionario ?>/index.php">
                <img class="img" src="<?= $baseApp ?>/imagens/Logotipo Botânico BS Beauty Schedule.png" alt="Beauty Schedule">
            </a>
        </div>

        <nav class="nav-links">
            <a href="<?= $baseFuncionario ?>/index.php" class="<?= $paginaAtual === 'index.php' ? 'ativo' : '' ?>">
                <i class="fa-solid fa-house"></i>
                Início
            </a>

            <a href="<?= $baseFuncionario ?>/agenda.php" class="<?= in_array($paginaAtual, ['agenda.php', 'novo-horario.php'], true) ? 'ativo' : '' ?>">
                <i class="fa-regular fa-calendar"></i>
                Agenda
            </a>

            <a href="<?= $baseFuncionario ?>/clientes.php" class="<?= in_array($paginaAtual, ['clientes.php', 'novo-cliente.php'], true) ? 'ativo' : '' ?>">
                <i class="fa-solid fa-user-group"></i>
                Clientes
            </a>

            <a href="<?= $baseFuncionario ?>/servicos.php" class="<?= in_array($paginaAtual, ['servicos.php', 'novo-servico.php'], true) ? 'ativo' : '' ?>">
                <i class="fa-solid fa-scissors"></i>
                Serviços
            </a>

            <a href="<?= $baseFuncionario ?>/perfil.php" class="<?= in_array($paginaAtual, ['perfil.php', 'perfi-profissional.php'], true) ? 'ativo' : '' ?>">
                <i class="fa-regular fa-id-badge"></i>
                Perfil Profissional
            </a>
        </nav>
    </div>

    <div class="sidebar-footer">
        <a href="<?= $baseFuncionario ?>/perfil.php" class="perfil-mini">
            <img src="<?= htmlspecialchars($fotoPerfilNav, ENT_QUOTES, 'UTF-8') ?>" alt="Foto do profissional">
            <div>
                <strong><?= htmlspecialchars($nomePerfilNav, ENT_QUOTES, 'UTF-8') ?></strong>
                <span><?= htmlspecialchars($cargoPerfilNav, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        </a>
        <a href="<?= $baseApp ?>/app-cliente/sair.php" class="btn-sair">
            <i class="fa-solid fa-right-from-bracket"></i> Sair
        </a>
    </div>
</aside>