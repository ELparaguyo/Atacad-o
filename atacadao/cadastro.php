
<?php
session_start();

require_once 'config/conexao.php';

$mensagem = '';
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($nome !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $senha !== '') {

        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        try {
            $consulta = $pdo->prepare(
                "INSERT INTO usuarios (nome, email, senha)
                 VALUES (?, ?, ?)"
            );

            $consulta->execute([$nome, $email, $senhaHash]);

            $mensagem = "Cadastro realizado com sucesso!";
            $sucesso = true;

        } catch (PDOException $e) {
            $mensagem = "Esse e-mail já está cadastrado.";
        }

    } else {
        $mensagem = "Preencha todos os campos corretamente.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Atacadão</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container min-vh-100 d-flex justify-content-center align-items-center">

        <div class="card shadow-sm border-0" style="max-width: 420px; width: 100%;">

            <div class="card-body p-4">

                <h2 class="text-center text-primary mb-2">
                    ATACADÃO
                </h2>

                <h4 class="text-center mb-4">
                    Criar conta
                </h4>

                <?php if ($mensagem !== ''): ?>

                    <div class="alert <?= $sucesso ? 'alert-success' : 'alert-danger' ?>">
                        <?= htmlspecialchars($mensagem) ?>
                    </div>

                <?php endif; ?>

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Nome</label>

                        <input
                            type="text"
                            name="nome"
                            class="form-control"
                            placeholder="Seu nome"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">E-mail</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Seu e-mail"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Senha</label>

                        <input
                            type="password"
                            name="senha"
                            class="form-control"
                            placeholder="Crie uma senha"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Cadastrar
                    </button>

                </form>

                <hr>

                <a href="login.php" class="btn btn-outline-primary w-100">
                    Já tenho uma conta
                </a>

                <a href="index.php" class="d-block text-center mt-3 text-decoration-none">
                    Voltar para a loja
                </a>

            </div>

        </div>

    </div>

</body>
</html>
