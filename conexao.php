<?php
    $servidor="localhost";
	$usuario="root";
	$senha="12345678";/*o conteúdo do servidor da escola é 12345678*/
	$banco="dbteste";
	$cmd=new PDO("mysql:host=$servidor;dbname=$banco",$usuario,$senha);
?>
