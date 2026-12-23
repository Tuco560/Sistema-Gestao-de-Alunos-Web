
<?php

session_start();

// PROTEGER A PÁGINA
if (!isset($_SESSION["IdAluno"])) {
    header("Location: index.php");
    exit;
}

require_once __DIR__ . "/app/Config/database.php";

// RECEBER O ID
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

// VERIFICAR O ID
if (!$id) {
    header("Location: alunos.php");
    exit;
}

// VERIFICAR SE O ALUNO EXISTE
$stmt = $pdo->prepare(
    "SELECT IdAluno FROM Alunos WHERE IdAluno = ?"
);

$stmt->execute([$id]);

$aluno = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$aluno) {
    header("Location: alunos.php");
    exit;
}

// ELIMINAR ALUNO
try {

    $stmt = $pdo->prepare(
        "DELETE FROM Alunos WHERE IdAluno = ?"
    );

    $stmt->execute([$id]);

    header("Location: alunos.php?eliminado=1");
    exit;

} catch (PDOException $e) {

    header("Location: alunos.php?erro_eliminar=1");
    exit;

}
