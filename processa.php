<?php

$nome = (trim($_POST['nome']));
 if(!$nome){
    echo "Nome inválido";
    exit;
 }

 echo "Nome processado com sucesso: ". $nome;