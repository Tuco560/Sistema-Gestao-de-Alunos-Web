<?php

function validarNome($nome)
{
    return !empty(trim($nome)) && strlen(trim($nome)) >= 3;
}

function validarEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validarCodigoAluno($codigo)
{
    return preg_match('/^ALU[0-9]{3,}$/', $codigo) === 1;
}

function validarSenha($senha)
{
    return strlen($senha) >= 6;
}

function validarCamposObrigatorios($dados)
{
    $campos = ['nome', 'email', 'senha', 'codigo'];

    foreach ($campos as $campo) {
        if (!isset($dados[$campo]) || trim($dados[$campo]) === '') {
            return false;
        }
    }

    return true;
}
