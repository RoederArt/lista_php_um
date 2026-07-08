<?php

$texto = "1234567";

$cpfm = "8910";

function mascararCpf($cpf){

$cpf = preg_replace('/\d/','*', $cpf);


return $cpf;
}

echo mascararCpf($texto);
echo ($cpfm);

?>