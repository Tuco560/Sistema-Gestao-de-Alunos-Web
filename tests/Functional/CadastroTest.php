
<?php

use PHPUnit\Framework\TestCase;

class CadastroTest extends TestCase
{
    private $pagina;

    protected function setUp(): void
    {
        $caminho = __DIR__ . "/../../cadastro.php";

        $this->pagina = file_get_contents($caminho);
    }

    public function testPaginaCadastroExiste()
    {
        $this->assertNotFalse($this->pagina);
    }

    public function testFormularioCadastroPossuiMetodoPost()
    {
        $this->assertStringContainsString(
            '<form method="POST">',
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

    public function testFormularioPossuiCampoEmail()
    {
        $this->assertStringContainsString(
            'name="email"',
            $this->pagina
        );
    }

    public function testFormularioPossuiCampoSenha()
    {
        $this->assertStringContainsString(
            'name="senha"',
            $this->pagina
        );
    }
}
