
<?php

require_once __DIR__ . "/app/Config/database.php";

$mensagem = "";
$tipoMensagem = "";

// CARREGAR CURSOS E TURMAS
$cursos = $pdo->query(
    "SELECT * FROM Cursos ORDER BY NomeCurso"
)->fetchAll(PDO::FETCH_ASSOC);

$turmas = $pdo->query(
    "SELECT * FROM Turmas ORDER BY NomeTurma"
)->fetchAll(PDO::FETCH_ASSOC);


// CADASTRAR ALUNO
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // RECEBER OS DADOS
    $codigo = trim($_POST["codigo"] ?? "");
    $nome = trim($_POST["nome"] ?? "");
    $sexo = $_POST["sexo"] ?? "";
    $dataNascimento = $_POST["data_nascimento"] ?? "";
    $bi = trim($_POST["bi"] ?? "");
    $telefone = trim($_POST["telefone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $endereco = trim($_POST["endereco"] ?? "");
    $curso = $_POST["curso"] ?? "";
    $turma = $_POST["turma"] ?? "";

    // PROTEGER A PALAVRA-PASSE
    $senha = password_hash(
        $_POST["senha"] ?? "",
        PASSWORD_DEFAULT
    );

    try {

        // VERIFICAR SE O EMAIL JÁ EXISTE
        $verificar = $pdo->prepare(
            "SELECT IdAluno FROM Alunos WHERE Email = ?"
        );

        $verificar->execute([$email]);

        if ($verificar->fetch()) {

            $mensagem = "Este e-mail já está cadastrado.";
            $tipoMensagem = "erro";

        } else {

            // INSERIR ALUNO NA BASE DE DADOS
            $sql = "INSERT INTO Alunos (
                CodigoAluno,
                NomeCompleto,
                Sexo,
                DataNascimento,
                BI,
                Telefone,
                Email,
                Senha,
                Endereco,
                IdCurso,
                IdTurma,
                DataCadastro
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURDATE())";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $codigo,
                $nome,
                $sexo,
                $dataNascimento,
                $bi,
                $telefone,
                $email,
                $senha,
                $endereco,
                $curso,
                $turma
            ]);

            $mensagem = "Aluno cadastrado com sucesso!";
            $tipoMensagem = "sucesso";
        }

    } catch (PDOException $e) {

        $mensagem = "Erro ao cadastrar aluno. Verifique os dados.";

        $tipoMensagem = "erro";
    }
}

?>

<!DOCTYPE html>
<html lang="pt">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastro de Alunos</title>

    <link rel="stylesheet" href="public/css/style.css">

</head>

<body class="cadastro-page">

<div class="cadastro-container">

    <div class="cadastro-header">

        <h1>Cadastro de Alunos</h1>

        <p>Preencha os dados do estudante</p>

    </div>

    <div class="cadastro-form">

        <?php if ($mensagem != ""): ?>

            <p style="color: <?= $tipoMensagem == 'sucesso' ? 'green' : 'red' ?>;
                      text-align: center;
                      margin-bottom: 15px;">

                <?= htmlspecialchars($mensagem) ?>

            </p>

        <?php endif; ?>


        <form method="POST">

            <label>Código do Aluno</label>

            <input
                type="text"
                name="codigo"
                placeholder="Digite o código do aluno"
                required
            >


            <label>Nome Completo</label>

            <input
                type="text"
                name="nome"
                placeholder="Digite o nome completo"
                required
            >


            <label>Sexo</label>

            <select name="sexo" required>

                <option value="">Selecione</option>

                <option value="Masculino">Masculino</option>

                <option value="Feminino">Feminino</option>

            </select>


            <label>Data de Nascimento</label>

            <input
                type="date"
                name="data_nascimento"
                required
            >


            <label>Bilhete de Identidade</label>

            <input
                type="text"
                name="bi"
                placeholder="Digite o número do BI"
            >


            <label>Telefone</label>

            <input
                type="text"
                name="telefone"
                placeholder="Digite o telefone"
            >


            <label>E-mail</label>

            <input
                type="email"
                name="email"
                placeholder="Digite o seu e-mail"
                required
            >


            <label>Palavra-passe</label>

            <input
                type="password"
                name="senha"
                placeholder="Crie uma palavra-passe"
                minlength="8"
                required
            >


            <label>Endereço</label>

            <input
                type="text"
                name="endereco"
                placeholder="Digite o endereço"
            >


            <label>Curso</label>

            <select name="curso" required>

                <option value="">Selecione o curso</option>

                <?php foreach ($cursos as $curso): ?>

                    <option value="<?= $curso['IdCurso'] ?>">

                        <?= htmlspecialchars($curso['NomeCurso']) ?>

                    </option>

                <?php endforeach; ?>

            </select>


            <label>Turma</label>

            <select name="turma" required>

                <option value="">Selecione a turma</option>

                <?php foreach ($turmas as $turma): ?>

                    <option value="<?= $turma['IdTurma'] ?>">

                        <?= htmlspecialchars($turma['NomeTurma']) ?>

                    </option>

                <?php endforeach; ?>

            </select>


            <button type="submit">
                Cadastrar Aluno
            </button>


            <a href="index.php">
                Voltar ao início
            </a>

        </form>

    </div>

</div>

</body>

</html>
