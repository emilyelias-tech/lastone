
<?php
require_once __DIR__ . "/../init.php";

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
$procedimentosFiltrados = [];

try {
    $pdo = database();

    if ($busca !== '') {

        $stmt = $pdo->prepare("
            SELECT *
            FROM procedimentos
            WHERE nome LIKE :nome
            OR categoria LIKE :categoria
            ORDER BY id_procedimento DESC
        ");

        $termo = '%' . $busca . '%';

        $stmt->execute([
            'nome' => $termo,
            'categoria' => $termo
        ]);

    } else {

        $stmt = $pdo->query("
            SELECT *
            FROM procedimentos
            ORDER BY id_procedimento DESC
        ");

    }

    $procedimentosFiltrados = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die("Erro ao pesquisar procedimentos: " . $e->getMessage());

}
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beauty Schedule - Procedimentos</title>
    <link rel="stylesheet" href="../css/produtos.css">
</head>
<body>

    <?php require_once __DIR__ . "/../nav-cli.php"; ?>

    <main class="secao-produtos">

        <h1 class="titulo">Nossos <span class="verde-claro">procedimentos</span><br>para a sua beleza.</h1>

        <div class="fundo">

            <form method="GET" action="procedimentos.php" class="barra-pesquisa-container">

                <input
                    type="text"
                    name="busca"
                    id="inputBusca"
                    placeholder="Pesquisar procedimento..."
                    value="<?php echo htmlspecialchars($busca ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                >

                <button type="submit" class="btn-buscar">Buscar</button>

                <?php if (!empty($busca)): ?>
                    <a href="procedimentos.php" class="btn-limpar">Limpar</a>
                <?php endif; ?>

            </form>

            <div class="lista-cards">

                <?php if (count($procedimentosFiltrados) > 0): ?>

                    <?php foreach ($procedimentosFiltrados as $item): ?>

                        <?php
                            $arquivoImagem = basename(str_replace('\\', '/', $item['imagem'] ?? ''));

                            $imagemProcedimentos = !empty($arquivoImagem)
                                ? '../imagens/procedimentos/' . $arquivoImagem
                                : '../imagens/procedimentos/corte-de-cabelo.jpg';
                        ?>

                        <div class="card">

                            <a href="detalhes-procedimentos.php?id=<?php echo (int)$item['id_procedimento']; ?>" class="card-link">

                                <img
                                    src="<?php echo htmlspecialchars($imagemProcedimentos, ENT_QUOTES, 'UTF-8'); ?>"
                                    alt="<?php echo htmlspecialchars($item['nome'] ?? 'Procedimento', ENT_QUOTES, 'UTF-8'); ?>"
                                    class="card-imagem"
                                >

                                <div class="faixa-verde"></div>

                                <div class="card-info">

                                    <p class="nome-produto">
                                        <?php echo htmlspecialchars($item['nome'] ?? 'Sem nome', ENT_QUOTES, 'UTF-8'); ?>
                                    </p>

                                    <div class="card-rodape">

                                        <span class="preco">
                                            R$ <?php echo number_format((float)($item['valor'] ?? 0), 2, ',', '.'); ?>
                                        </span>

                                        <span class="botao-seta">➔</span>

                                    </div>

                                </div>

                            </a>

                            <div class="adicionar">

                                <a href="agendar-procedimento.php?cat=<?php echo urlencode($item['categoria'] ?? ''); ?>&id_procedimento=<?php echo (int)$item['id_procedimento']; ?>">
                                    Agendar
                                </a>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p class="sem-resultados">
                        Nenhum procedimento encontrado para "<?php echo htmlspecialchars($busca, ENT_QUOTES, 'UTF-8'); ?>".
                    </p>

                <?php endif; ?>

            </div>

        </div>

    </main>

</body>
</html>
