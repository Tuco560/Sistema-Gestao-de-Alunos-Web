
<?php

use PHPUnit\Framework\TestCase;

class EdicaoTest extends TestCase
{
    private $pagina;

    protected function setUp(): void
    {
        $caminho = __DIR__ . "/../../editar.php";

        $this->pagina = file_get_contents($caminho);
    }

    public function testPaginaEdicaoExiste()
    {
        $this->assertNotFalse($this->pagina);
    }

    public function testEdicaoUtilizaMetodoPost()
    {
        $this->assertStringContainsString(
            'method="POST"',
            $this->pagina
        );
    }

    public function testFormularioPossuiCampoNome()
    {
        $this->assertStringContainsString(
            'name="nome"',
            $this->pagina
        );
    }

    public function testEdicaoUtilizaConsultaUpdate()
    {
        $this->assertStringContainsString(
            'UPDATE Alunos SET',
            $this->pagina
        );
    }

    public function testEdicaoUtilizaConsultaPreparada()
    {
        $this->assertStringContainsString(
            '$pdo->prepare($sql)',
            $this->pagina
        );
    }
}
