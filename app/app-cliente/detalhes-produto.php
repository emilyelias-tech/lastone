
<?php
require_once __DIR__ . "/../init.php";

$pdo = database();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = :id");
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();

$produto = $stmt->fetch();

if (!$produto) {
    header("Location: produtos.php");
    exit;
}

$arquivoImagem = basename(str_replace('\\', '/', $produto['imagem'] ?? ''));

$imagemProduto = !empty($arquivoImagem)
    ? '../imagens/produtos/' . $arquivoImagem
    : '../imagens/produtos/shampoo-profissional.jpg';

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($produto['nome']); ?> - Beauty Schedule</title>
    <title>Detalhes do Produto | BeautySchedule</title>
    <link rel="stylesheet" href="../css/produtos.css">
    <link rel="stylesheet" href="../css/detalhes-produtos.css">
</head>

<body>

    <?php require_once __DIR__ . "/../nav-cli.php"; ?>

    <section class="secao-produtos">

        <div class="detalhes-container">

            <div class="detalhes-imagem-box">

                <img
                    src="<?php echo htmlspecialchars($imagemProduto, ENT_QUOTES, 'UTF-8'); ?>"
                    alt="<?php echo htmlspecialchars($produto['nome'], ENT_QUOTES, 'UTF-8'); ?>"
                    class="detalhes-img"
                >

            </div>

            <div class="detalhes-info-box">

                <h1 class="detalhes-titulo">
                    <?php echo htmlspecialchars($produto['nome']); ?>
                </h1>

                <p class="detalhes-preco">
                    R$ <?php echo number_format((float)$produto['preco'], 2, ',', '.'); ?>
                </p>

                <div class="detalhes-descricao-area">

                    <h3>Descrição do Produto</h3>

                    <p>
                        <?php echo nl2br(htmlspecialchars($produto['descricao'] ?? 'Nenhuma descrição informada para este produto.')); ?>
                    </p>

                </div>

                <form action="adicionar-carrinho.php" method="POST" class="form-carrinho">

                    <input
                        type="hidden"
                        name="produto_id"
                        value="<?php echo $produto['id']; ?>"
                    >

                    <div class="quantidade-box">

                        <label for="quantidade">Quantidade:</label>

                        <input
                            type="number"
                            id="quantidade"
                            name="quantidade"
                            value="1"
                            min="1"
                            max="10"
                            class="input-qtd"
                        >

                    </div>

                    <button type="submit" class="btn-finalizar">
                        Adicionar ao Carrinho ➔
                    </button>

                </form>

                <div class="voltar-box">

                    <a href="produtos.php" class="link-voltar">
                        ← Voltar para os produtos
                    </a>

                </div>

            </div>

        </div>

    </section>

</body>
</html>
