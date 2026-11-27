let quantidadeCarrinho = Number(
    localStorage.getItem("quantidadeCarrinho")
) || 0;

document.getElementById("quantidade-carrinho").textContent =
    quantidadeCarrinho;

function adicionarCarrinho(nome, preco) {
    quantidadeCarrinho++;

    localStorage.setItem(
        "quantidadeCarrinho",
        quantidadeCarrinho
    );

    document.getElementById("quantidade-carrinho").textContent =
        quantidadeCarrinho;

    alert(nome + " foi adicionado ao carrinho!");
}