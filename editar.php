
<?php

session_start();

if (!isset($_SESSION["IdAluno"])) {
    header("Location: index.php");
    exit;
}

require_once __DIR__ . "/app/Config/database.php";

$mensagem = "";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("Aluno não encontrado.");
}

// BUSCAR DADOS DO ALUNO
$stmt = $pdo->prepare("SELECT * FROM Alunos WHERE IdAluno = ?");
$stmt->execute([$id]);

$aluno = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$aluno) {
    die("Aluno não encontrado.");
}

// CARREGAR CURSOS E TURMAS
$cursos = $pdo->query("SELECT * FROM Cursos ORDER BY NomeCurso")
              ->fetchAll(PDO::FETCH_ASSOC);

$turmas = $pdo->query("SELECT * FROM Turmas ORDER BY NomeTurma")
              ->fetchAll(PDO::FETCH_ASSOC);

// ACTUALIZAR ALUNO
if ($_SERVER["REQUEST_METHOD"] === "POST") {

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

    if (
        $codigo === "" || $nome === "" || $sexo === "" ||
        $dataNascimento === "" || $email === "" ||
        $curso === "" || $turma === ""
    ) {
        $mensagem = "Preencha todos os campos obrigatórios.";
    } else {

        try {

            // VERIFICAR EMAIL REPETIDO
            $verificar = $pdo->prepare(
                "SELECT IdAluno FROM Alunos
                 WHERE Email = ? AND IdAluno != ?"
            );

            $verificar->execute([$email, $id]);

            if ($verificar->fetch()) {

                $mensagem = "Este e-mail já pertence a outro aluno.";

            } else {

                // ACTUALIZAR DADOS
                $sql = "UPDATE Alunos SET
                    CodigoAluno = ?,
                    NomeCompleto = ?,
                    Sexo = ?,
                    DataNascimento = ?,
                    BI = ?,
                    Telefone = ?,
                    Email = ?,
                    Endereco = ?,
                    IdCurso = ?,
                    IdTurma = ?
                    WHERE IdAluno = ?";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $codigo,
                    $nome,
                    $sexo,
                    $dataNascimento,
                    $bi,
                    $telefone,
                    $email,
                    $endereco,
                    $curso,
                    $turma,
                    $id
                ]);

                header("Location: alunos.php?editado=1");
                exit;
            }

        } catch (PDOException $e) {

            $mensagem = "Erro ao actualizar os dados do aluno.";

        }
    }

    // ACTUALIZAR OS DADOS EXIBIDOS NO FORMULÁRIO
    $aluno["CodigoAluno"] = $codigo;
    $aluno["NomeCompleto"] = $nome;
    $aluno["Sexo"] = $sexo;
    $aluno["DataNascimento"] = $dataNascimento;
    $aluno["BI"] = $bi;
    $aluno["Telefone"] = $telefone;
    $aluno["Email"] = $email;
    $aluno["Endereco"] = $endereco;
    $aluno["IdCurso"] = $curso;
    $aluno["IdTurma"] = $turma;
}

?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Aluno</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>

<body class="cadastro-page">

<div class="cadastro-container">

    <div class="cadastro-header">
        <h1>Editar Aluno</h1>
        <p>Actualizar informações do estudante</p>
    </div>

    <div class="cadastro-form">

        <?php if ($mensagem !== ""): ?>
            <p style="color:red; text-align:center; margin-bottom:15px;">
                <?= htmlspecialchars($mensagem) ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <label>Código do Aluno</label>
            <input type="text" name="codigo"
                value="<?= htmlspecialchars($aluno["CodigoAluno"]) ?>" required>

            <label>Nome Completo</label>
            <input type="text" name="nome"
                value="<?= htmlspecialchars($aluno["NomeCompleto"]) ?>" required>

            <label>Sexo</label>
            <select name="sexo" required>
                <option value="Masculino" <?= $aluno["Sexo"] == "Masculino" ? "selected" : "" ?>>Masculino</option>
                <option value="Feminino" <?= $aluno["Sexo"] == "Feminino" ? "selected" : "" ?>>Feminino</option>
            </select>

            <label>Data de Nascimento</label>
            <input type="date" name="data_nascimento"
                value="<?= htmlspecialchars($aluno["DataNascimento"]) ?>" required>

            <label>Bilhete de Identidade</label>
            <input type="text" name="bi"
                value="<?= htmlspecialchars($aluno["BI"] ?? "") ?>">

            <label>Telefone</label>
            <input type="text" name="telefone"
                value="<?= htmlspecialchars($aluno["Telefone"] ?? "") ?>">

            <label>E-mail</label>
            <input type="email" name="email"
                value="<?= htmlspecialchars($aluno["Email"]) ?>" required>

            <label>Endereço</label>
            <input type="text" name="endereco"
                value="<?= htmlspecialchars($aluno["Endereco"] ?? "") ?>">

            <label>Curso</label>
            <select name="curso" required>
                <?php foreach ($cursos as $c): ?>
                    <option value="<?= $c["IdCurso"] ?>"
                        <?= $aluno["IdCurso"] == $c["IdCurso"] ? "selected" : "" ?>>
                        <?= htmlspecialchars($c["NomeCurso"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Turma</label>
            <select name="turma" required>
                <?php foreach ($turmas as $t): ?>
                    <option value="<?= $t["IdTurma"] ?>"
                        <?= $aluno["IdTurma"] == $t["IdTurma"] ? "selected" : "" ?>>
                        <?= htmlspecialchars($t["NomeTurma"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Guardar Alterações</button>

            <a href="alunos.php">Cancelar e voltar</a>

        </form>

    </div>

</div>

</body>
</html>
