<?php

function gerarSenha($senha){

$caracteres = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
$stringAleatoria = "";
for ($i = 0; $i < $senha; $i++) {
    $stringAleatoria .=$caracteres[random_int(0, 61)];
}

return $stringAleatoria;
}


echo gerarSenha(6);

?>