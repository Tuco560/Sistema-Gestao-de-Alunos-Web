
<?php

use PHPUnit\Framework\TestCase;

class LoginTest extends TestCase
{
    private $pagina;

    protected function setUp(): void
    {
        $caminho = __DIR__ . "/../../index.php";

        $this->pagina = file_get_contents($caminho);
    }

    public function testPaginaLoginExiste()
    {
        $this->assertNotFalse($this->pagina);
    }

    public function testFormularioLoginPossuiMetodoPost()
    {
        $this->assertStringContainsString(
            'method="POST"',
            $this->pagina
        );
    }

    public function testLoginPossuiCampoEmail()
    {
        $this->assertStringContainsString(
            'name="email"',
            $this->pagina
        );
    }

    public function testLoginPossuiCampoSenha()
    {
        $this->assertStringContainsString(
            'name="senha"',
            $this->pagina
        );
    }

    public function testLoginUtilizaPasswordVerify()
    {
        $this->assertStringContainsString(
            'password_verify',
            $this->pagina
        );
    }
}
