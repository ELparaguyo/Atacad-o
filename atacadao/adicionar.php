
<?php
session_start();

require_once 'config/conexao.php';

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$id = (int) ($_POST['id'] ?? 0);

$consulta = $pdo->prepare(
    "SELECT id, nome, preco, estoque FROM produtos WHERE id = ?"
);
$consulta->execute([$id]);

$produto = $consulta->fetch(PDO::FETCH_ASSOC);

$sucesso = false;
$mensagem = '';

if ($produto && $produto['estoque'] > 0) {

    if (isset($_SESSION['carrinho'][$id])) {

        if ($_SESSION['carrinho'][$id]['quantidade'] < $produto['estoque']) {
            $_SESSION['carrinho'][$id]['quantidade']++;
            $sucesso = true;
            $mensagem = 'Produto adicionado ao carrinho!';
        } else {
            $mensagem = 'Quantidade máxima disponível em estoque atingida.';
        }

    } else {

        $_SESSION['carrinho'][$id] = [
            'id' => $produto['id'],
            'nome' => $produto['nome'],
            'preco' => $produto['preco'],
            'quantidade' => 1
        ];

        $sucesso = true;
        $mensagem = 'Produto adicionado ao carrinho!';
    }

} else {
    $mensagem = 'Produto indisponível ou sem estoque.';
}

$totalItens = 0;

foreach ($_SESSION['carrinho'] as $item) {
    $totalItens += $item['quantidade'];
}

echo json_encode([
    'sucesso' => $sucesso,
    'mensagem' => $mensagem,
    'quantidade' => $totalItens
]);
