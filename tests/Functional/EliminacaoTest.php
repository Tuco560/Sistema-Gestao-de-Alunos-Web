
<?php

use PHPUnit\Framework\TestCase;

class EliminacaoTest extends TestCase
{
    private $codigo;

    protected function setUp(): void
    {
        $this->codigo = file_get_contents(
            __DIR__ . '/../../eliminar.php'
        );
    }

    public function testEliminacaoProtegidaPorSessao()
    {
        $this->assertStringContainsString(
            'session_start()',
            $this->codigo
        );

        $this->assertStringContainsString(
            '$_SESSION["IdAluno"]',
            $this->codigo
        );
    }

    public function testRecebeIdPorPost()
    {
        $this->assertStringContainsString(
            'filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT)',
            $this->codigo
        );
    }

    public function testVerificaSeAlunoExiste()
    {
        $this->assertStringContainsString(
            'SELECT IdAluno FROM Alunos WHERE IdAluno = ?',
            $this->codigo
        );
    }

    public function testUsaConsultaPreparadaParaEliminar()
    {
        $this->assertStringContainsString(
            'DELETE FROM Alunos WHERE IdAluno = ?',
            $this->codigo
        );

        $this->assertStringContainsString(
            '$stmt->execute([$id])',
            $this->codigo
        );
    }

    public function testPossuiRedirecionamentoDeSucessoEErro()
    {
        $this->assertStringContainsString(
            'alunos.php?eliminado=1',
            $this->codigo
        );

        $this->assertStringContainsString(
            'alunos.php?erro_eliminar=1',
            $this->codigo
        );
    }
}
