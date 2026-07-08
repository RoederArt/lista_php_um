<?php

function analisarTexto ($texto){
$tamanhoString = strlen($texto);
$contagemVogais = preg_match_all("/[aeiouáéíóúãõâêîôû]/i", $texto);
$contagemConsoantes = preg_match_all ("/[bcdfghjklmnpqrstvwxyzç]/i", $texto);
$palavras = explode(" ", $texto);
$contar = count($palavras);




    return[
        "tamanho"=> $tamanhoString,
        "original" => $texto,
        "vogais" => $contagemVogais,
        "consoantes" => $contagemConsoantes,
        "palavras" => $palavras
    ] ;

}



$texto = "Se olharmos a vida em seus pequenos detalhes, tudo parece bem ridículo. É como uma gota d`água vista num microscópio, uma só gota cheia de protozoários. Achamos muita graça como eles se agitam e lutam tanto entre si. Aqui, no curto período da vida humana, essa atividade febril produz um efeito cômico.";
$resultado = analisarTexto($texto);




echo $resultado["original"] . " | " . $resultado["tamanho"] . " | " . $resultado["vogais"] . " | " . $resultado["consoantes"] . " | " . $resultado["palavras"];

?>