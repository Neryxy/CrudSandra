<!doctype HTML>
<html lang="pt-br">
	<head>
		<meta charset="utf-8"/>
		<title>Deletar Registros</title>
		<style>*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:linear-gradient(135deg,#1e3c72,#2a5298);
    min-height:100vh;
    padding:30px;
    color:#fff;
}

h1{
    text-align:center;
    margin-bottom:15px;
}

hr{
    border:none;
    height:2px;
    background:rgba(255,255,255,.3);
    margin:20px auto;
    max-width:1200px;
}

form{
    background:rgba(255,255,255,.12);
    backdrop-filter:blur(10px);
    padding:25px;
    border-radius:15px;
    max-width:600px;
    margin:20px auto;
    box-shadow:0 8px 25px rgba(0,0,0,.3);
}

label{
    font-weight:bold;
    display:block;
    margin-bottom:10px;
}

input[type=text]{
    width:100% !important;
    padding:12px;
    border:none;
    border-radius:8px;
    margin-bottom:15px;
    font-size:15px;
}

input[type=text]:focus{
    outline:none;
    box-shadow:0 0 10px #00d4ff;
}

input[type=submit],
input[type=button]{
    padding:12px 20px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    color:white;
    font-weight:bold;
    transition:.3s;
}

input[type=submit]{
    background:#d50000;
}

input[type=button]{
    background:#2979ff;
}

input[type=submit]:hover,
input[type=button]:hover{
    transform:translateY(-3px);
    opacity:.9;
}

table{
    width:100%;
    max-width:1200px;
    margin:20px auto;
    border-collapse:collapse;
    background:rgba(255,255,255,.1);
    backdrop-filter:blur(10px);
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 8px 25px rgba(0,0,0,.3);
}

th{
    background:#0d47a1;
    color:white;
    padding:12px;
}

td{
    padding:10px;
    text-align:center;
    background:rgba(255,255,255,.05);
}

tr:hover td{
    background:rgba(255,255,255,.15);
}

.sucesso{
    background:#00c853;
    color:white;
    padding:15px;
    border-radius:10px;
    text-align:center;
    max-width:500px;
    margin:20px auto;
}

.erro{
    background:#d50000;
    color:white;
    padding:15px;
    border-radius:10px;
    text-align:center;
    max-width:500px;
    margin:20px auto;
}
</style>
	</head>
    <body>
        <h1>Excluir Registros</h1>
        <hr/>
        <form method="post" action="crud_exclui.php">             
            <label for="txtcodi">Código do registro a ser apagado:</label>                 
            <input type="text" name="txtcodi" id="txtcodi" style="width:8%"/>
            <input type="submit" name="bt" value="Confirma"/> 
            <input type="button" value="Menu" onClick="location.href='index.html'"/>
        </form>
        
        <?php 
        include 'conexao.php';
        $lista=$cmd->query("select * from tbteste");
		$total_registros =$lista->rowCount();
        if ($total_registros == 0)
        {
            echo "<script language=javascript> 
                    alert('Não existem registros para excluir!!!'); 
                    location.href='index.html';
                </script>";
        }
        else
        {
            //monta a lista geral para escolha do código
            echo "<table>";
            echo "<tr>
                    <th colspan=6>Dados Cadastrados</th>
                 </tr>";
            echo "<tr>
                    <th>Código</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Senha</th>
                    <th>Sexo</th>
                    <th>Nascimento</th>
                 </tr>";
				
            while($linha=$lista->fetch(PDO::FETCH_ASSOC))
            {
                $vcodi=$linha['cod_t'];
                $vnome=$linha['nome_t'];
                $vemai=$linha['email_t'];
                $vsenh=$linha['senha_t'];
			    $vsexo=$linha['sexo_t'];
                $vdtna=$linha['dtna_t'];
                echo "<tr>
                        <td>$vcodi</td>
                        <td>$vnome</td>
                        <td>$vemai</td>
                        <td>$vsenh</td>
                        <td>$vsexo</td>
   		                <td>$vdtna</td>          
                    </tr>";
		    }
	        echo "</table>";
            echo "<br/><br/>";
            //recebendo os valores preenchidos nos campos do formulário nas variáveis do PHP
            if (isset($_POST['bt'])) //se o botão confirma foi clicado 
         		{
                $vcodi=$_POST['txtcodi'];
    			if ($vcodi!='') //se não está vazio o código escolhido 
    			    {                    
                        //verifica se o código escolhido EXISTE na tabela                 
                        $pesq=$cmd->query("select * from tbteste where cod_t='$vcodi'");
                        $total_registros =$pesq->rowCount();
                        if ($total_registros > 0)
			                {
                                $excl=$cmd->query("delete from tbteste where cod_t='$vcodi'");
 			                    echo "<script language=javascript> 
                                        alert('Registro excluído com sucesso!!! '); 
                                     </script>";
                                echo "<meta http-equiv='refresh' content='0'/>";
                                //location.reload() é a mesma coisa que F5
                                // ou no HTML --> <meta http-equiv='refresh' content='0'/>
                            }
                        else
                            {
                                echo "<script language=javascript> 
                                        alert('Esse código não existe!');
                                        document.getElementById('txtcodi').value='';
                                        document.getElementById('txtcodi').focus();
                                    </script>";
                            }                      
	                }
                else
                    {
                        echo "<script language=javascript> 
                               alert('Escolha um código para excluir!!!'); 
                               document.getElementById('txtcodi').focus();
                             </script>";
                    }		
                }
        }
    ?>
    </body>
</html>
