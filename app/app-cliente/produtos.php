
<?php
require_once __DIR__ . "/../init.php";

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
$produtosFiltrados = [];

try {
    $pdo = database();

    if ($busca !== '') {

        $stmt = $pdo->prepare("
            SELECT *
            FROM produtos
            WHERE nome LIKE :nome
               OR materiais LIKE :materiais
            ORDER BY id DESC
        ");

        $termo = '%' . $busca . '%';

        $stmt->execute([
            'nome' => $termo,
            'materiais' => $termo
        ]);

    } else {

        $stmt = $pdo->query("
            SELECT *
            FROM produtos
            ORDER BY id DESC
        ");

    }

    $produtosFiltrados = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die("Erro na pesquisa de produtos: " . $e->getMessage());

}
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beauty Schedule - Produtos</title>
    <link rel="stylesheet" href="../css/produtos.css">
</head>
<body>

    <?php require_once __DIR__ . "/../nav-cli.php"; ?>

    <main class="secao-produtos">

        <h1 class="titulo">Nossos <span class="verde-claro">produtos</span><br>para a sua beleza.</h1>

        <div class="fundo">

            <form method="GET" action="produtos.php" class="barra-pesquisa-container">

                <input type="text" name="busca" id="inputBusca" placeholder="Pesquisar produto..." value="<?php echo htmlspecialchars($busca ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                <button type="submit" class="btn-buscar">Buscar</button>

                <?php if (!empty($busca)): ?>
                    <a href="produtos.php" class="btn-limpar">Limpar</a>
                <?php endif; ?>

            </form>

            <div class="lista-cards">

                <?php if (count($produtosFiltrados) > 0): ?>

                    <?php foreach ($produtosFiltrados as $item): ?>

                        <?php
                            $arquivoImagem = basename(str_replace('\\', '/', $item['imagem'] ?? ''));

                            $imagemProduto = !empty($arquivoImagem)
                                ? '../imagens/produtos/' . $arquivoImagem
                                : '../imagens/produtos/shampoo-profissional.jpg';
                        ?>

                        <div class="card">

                            <a href="detalhes-produto.php?id=<?php echo (int)$item['id']; ?>" class="card-link">

                                <img
                                    src="<?php echo htmlspecialchars($imagemProduto, ENT_QUOTES, 'UTF-8'); ?>"
                                    alt="<?php echo htmlspecialchars($item['nome'] ?? 'Produto', ENT_QUOTES, 'UTF-8'); ?>"
                                    class="card-imagem"
                                >

                                <div class="faixa-verde"></div>

                                <div class="card-info">

                                    <p class="nome-produto">
                                        <?php echo htmlspecialchars($item['nome'] ?? 'Sem nome', ENT_QUOTES, 'UTF-8'); ?>
                                    </p>

                                    <div class="card-rodape">

                                        <span class="preco">
                                            R$ <?php echo number_format((float)($item['preco'] ?? 0), 2, ',', '.'); ?>
                                        </span>

                                        <span class="botao-seta">➔</span>

                                    </div>

                                </div>

                            </a>

                            <div class="adicionar">

                                <a href="adicionar-carrinho.php?id=<?php echo (int)$item['id']; ?>">
                                    + Adicionar
                                </a>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p class="sem-resultados">
                        Nenhum produto encontrado para "<?php echo htmlspecialchars($busca, ENT_QUOTES, 'UTF-8'); ?>".
                    </p>

                <?php endif; ?>

            </div>

        </div>

    </main>

</body>
</html>
