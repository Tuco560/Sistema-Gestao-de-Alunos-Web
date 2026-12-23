
<?php

session_start();

require_once __DIR__ . "/app/Config/database.php";

$mensagem = "";

// VERIFICAR LOGIN
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

    try {

        // PROCURAR ALUNO PELO EMAIL
        $sql = "SELECT * FROM Alunos WHERE Email = ? LIMIT 1";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);

        $aluno = $stmt->fetch(PDO::FETCH_ASSOC);

        // VERIFICAR PALAVRA-PASSE
        if ($aluno && !empty($aluno["Senha"]) &&
            password_verify($senha, $aluno["Senha"])) {

            // CRIAR SESSÃO
            session_regenerate_id(true);

            $_SESSION["IdAluno"] = $aluno["IdAluno"];
            $_SESSION["NomeAluno"] = $aluno["NomeCompleto"];
            $_SESSION["EmailAluno"] = $aluno["Email"];

            // ENCAMINHAR PARA LISTAGEM
            header("Location: alunos.php");
            exit;

        } else {

            $mensagem = "E-mail ou palavra-passe incorrectos.";

        }

    } catch (PDOException $e) {

        $mensagem = "Erro ao efectuar o login. Tente novamente.";

    }
}

?>

<!DOCTYPE html>
<html lang="pt">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Gestão de Alunos</title>

    <link rel="stylesheet" href="public/css/style.css">

</head>

<body class="login-page">

    <div class="login-container">

        <div class="login-header">

            <h1>GESTÃO DE ALUNOS</h1>

            <p>Sistema de Gestão Académica</p>

        </div>

        <div class="login-form">

            <h2>Bem-vindo!</h2>

            <p>Entre com os seus dados para continuar.</p>

            <?php if ($mensagem != ""): ?>

                <p style="color: red; margin-bottom: 15px;">
                    <?= htmlspecialchars($mensagem) ?>
                </p>

            <?php endif; ?>

            <form action="" method="POST">

                <label>E-mail</label>

                <input
                    type="email"
                    name="email"
                    placeholder="Escreva o seu e-mail"
                    required
                >

                <label>Palavra-passe</label>

                <input
                    type="password"
                    name="senha"
                    placeholder="Escreva a sua palavra-passe"
                    required
                >

                <button type="submit">
                    Entrar no Sistema
                </button>

                <a href="cadastro.php" class="btn-cadastro">
                    Criar Conta
                </a>

            </form>

        </div>

        <footer>
            Sistema de Gestão de Alunos
        </footer>

    </div>

</body>
</html>
