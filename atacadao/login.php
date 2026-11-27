<?php
session_start();

require_once 'config/conexao.php';

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $consulta = $pdo->prepare(
        "SELECT * FROM usuarios WHERE email = ?"
    );

    $consulta->execute([$email]);

    $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha, $usuario['senha'])) {

        session_regenerate_id(true);

        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_tipo'] = $usuario['tipo'];

        header('Location: index.php');
        exit;

    } else {
        $mensagem = "E-mail ou senha incorretos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Atacadão</title>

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
                    Entrar na conta
                </h4>

                <?php if ($mensagem !== ''): ?>

                    <div class="alert alert-danger">
                        <?= htmlspecialchars($mensagem) ?>
                    </div>

                <?php endif; ?>

                <form method="POST">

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
                            placeholder="Sua senha"
                            required
                        >

                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Entrar
                    </button>

                </form>

                <hr>

                <p class="text-center mb-2">
                    Ainda não tem uma conta?
                </p>

                <a href="cadastro.php" class="btn btn-outline-primary w-100">
                    Criar uma conta
                </a>

                <a href="index.php" class="d-block text-center mt-3 text-decoration-none">
                    Voltar para a loja
                </a>

            </div>

        </div>

    </div>

</body>
</html>