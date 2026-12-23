
<?php

use PHPUnit\Framework\TestCase;

class PesquisaTest extends TestCase
{
    private $pagina;

    protected function setUp(): void
    {
        $caminho = __DIR__ . "/../../alunos.php";

        $this->pagina = file_get_contents($caminho);
    }

    public function testPaginaPesquisaExiste()
    {
        $this->assertNotFalse($this->pagina);
    }

    public function testPesquisaUtilizaMetodoGet()
    {
        $this->assertStringContainsString(
            'method="GET"',
            $this->pagina
        );
    }

    public function testPesquisaPossuiCampoPesquisa()
    {
        $this->assertStringContainsString(
            'name="pesquisa"',
            $this->pagina
        );
    }

    public function testPesquisaConsultaNomeOuCodigo()
    {
        $this->assertStringContainsString(
            'A.NomeCompleto LIKE :pesquisa',
            $this->pagina
        );

        $this->assertStringContainsString(
            'A.CodigoAluno LIKE :pesquisa',
            $this->pagina
        );
    }

    public function testPesquisaUtilizaPDO()
    {
        $this->assertStringContainsString(
            '$pdo->prepare($sql)',
            $this->pagina
        );
    }
}
