<?php

use PHPUnit\Framework\TestCase;

class ValidacaoTest extends TestCase
{
    public function testNomeValido()
    {
        $this->assertTrue(validarNome("Dikizeko Tuco"));
    }

    public function testNomeInvalido()
    {
        $this->assertFalse(validarNome("Jo"));
    }

    public function testEmailValido()
    {
        $this->assertTrue(validarEmail("tuco@gmail.com"));
    }

    public function testCodigoAlunoValido()
    {
        $this->assertTrue(validarCodigoAluno("ALU001"));
    }

    public function testSenhaValida()
    {
        $this->assertTrue(validarSenha("123456"));
    }
}
