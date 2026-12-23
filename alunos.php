
<?php

session_start();

// PROTEGER A PÁGINA
if (!isset($_SESSION["IdAluno"])) {
    header("Location: index.php");
    exit;
}

// LIGAÇÃO À BASE DE DADOS
require_once __DIR__ . "/app/Config/database.php";

// PESQUISA
$pesquisa = trim($_GET["pesquisa"] ?? "");

// CONSULTAR ALUNOS
$sql = "SELECT
            A.IdAluno,
            A.CodigoAluno,
            A.NomeCompleto,
            A.Sexo,
            A.Telefone,
            A.Email,
            C.NomeCurso,
            T.NomeTurma,
            T.Classe,
            T.Periodo
        FROM Alunos A
        LEFT JOIN Cursos C ON A.IdCurso = C.IdCurso
        LEFT JOIN Turmas T ON A.IdTurma = T.IdTurma";

if ($pesquisa !== "") {
    $sql .= " WHERE A.NomeCompleto LIKE :pesquisa
              OR A.CodigoAluno LIKE :pesquisa";
}

$sql .= " ORDER BY A.IdAluno DESC";

$stmt = $pdo->prepare($sql);

if ($pesquisa !== "") {
    $stmt->bindValue(":pesquisa", "%".$pesquisa."%");
}

$stmt->execute();

$alunos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Alunos</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>

<body class="alunos-page">

<div class="alunos-container">

    <div class="alunos-header">
        <h1>Gestão de Alunos</h1>
        <p>Lista de estudantes cadastrados</p>
    </div>

    <div class="alunos-content">

        <div class="alunos-topo">

            <form method="GET" class="pesquisa-form">
                <input
                    type="text"
                    name="pesquisa"
                    placeholder="Pesquisar por nome ou código..."
                    value="<?= htmlspecialchars($pesquisa) ?>"
                >

                <button type="submit">Pesquisar</button>
            </form>

            <a href="cadastro.php" class="btn-novo-aluno">
                + Novo Aluno
            </a>

        </div>

        <p class="total-alunos">
            Total de alunos encontrados: <?= count($alunos) ?>
        </p>

        <div class="tabela-container">

            <table class="tabela-alunos">

                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nome Completo</th>
                        <th>Sexo</th>
                        <th>Telefone</th>
                        <th>Curso</th>
                        <th>Turma</th>
                        <th>Acções</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($alunos) > 0): ?>

                        <?php foreach ($alunos as $aluno): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($aluno["CodigoAluno"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($aluno["NomeCompleto"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($aluno["Sexo"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($aluno["Telefone"] ?? "") ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($aluno["NomeCurso"] ?? "Não informado") ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($aluno["NomeTurma"] ?? "Não informada") ?>
                                </td>

                                <td>

    <a href="editar.php?id=<?= $aluno['IdAluno'] ?>"
       class="btn-editar">
        Editar
    </a>

    <form action="eliminar.php" method="POST"
          style="display:inline;"
          onsubmit="return confirm('Tens a certeza de que pretendes eliminar este aluno?');">

        <input type="hidden" name="id"
               value="<?= $aluno['IdAluno'] ?>">

        <button type="submit" class="btn-eliminar">
            Eliminar
        </button>

    </form>

</td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7">
                                Nenhum aluno encontrado.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <a href="logout.php" class="voltar-link">
    Terminar Sessão
</a>

    </div>

</div>

</body>
</html>
