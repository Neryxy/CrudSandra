<!doctype HTML>
<html lang="pt-br">
<head>
<meta charset="utf-8"/>
<title>Alterar Registros</title>

<style>
*{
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
    margin:20px 0;
}

/* TABELA */
table{
    width:100%;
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

/* FORM */
form{
    background:rgba(255,255,255,.12);
    backdrop-filter:blur(10px);
    padding:25px;
    border-radius:15px;
    width:500px;
    margin:20px auto;
    box-shadow:0 8px 25px rgba(0,0,0,.3);
}

label{
    font-weight:bold;
    display:block;
    margin-bottom:5px;
}

input[type=text],
input[type=email],
input[type=date]{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    margin-bottom:15px;
    font-size:15px;
}

input:focus{
    outline:none;
    box-shadow:0 0 10px #00d4ff;
}

/* BOTÕES */
input[type=submit],
input[type=button]{
    padding:12px 20px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
    color:white;
    transition:.3s;
    margin-right:5px;
}

input[type=submit]{
    background:#00c853;
}

input[type=button]{
    background:#2979ff;
}

input[type=submit]:hover,
input[type=button]:hover{
    transform:translateY(-3px);
    opacity:.9;
}

/* MENSAGENS */
.erro{
    background:#d50000;
    padding:12px;
    border-radius:10px;
    text-align:center;
    max-width:400px;
    margin:20px auto;
}

.sucesso{
    background:#00c853;
    padding:12px;
    border-radius:10px;
    text-align:center;
    max-width:400px;
    margin:20px auto;
}

.container{
    max-width:1200px;
    margin:auto;
}
</style>

</head>

<body>

<h1>✏️ Alterar Registros</h1>
<hr/>

<div class="container">

<?php
include 'conexao.php';

/* LISTA */
$lista = $cmd->query("SELECT * FROM tbteste");

echo "<table>
<tr><th colspan='6'>📋 Dados Cadastrados</th></tr>
<tr>
<th>Código</th>
<th>Nome</th>
<th>E-mail</th>
<th>Senha</th>
<th>Sexo</th>
<th>Nascimento</th>
</tr>";

while($linha = $lista->fetch(PDO::FETCH_ASSOC)){
    echo "<tr>
        <td>{$linha['cod_t']}</td>
        <td>{$linha['nome_t']}</td>
        <td>{$linha['email_t']}</td>
        <td>••••••••</td>
        <td>{$linha['sexo_t']}</td>
        <td>{$linha['dtna_t']}</td>
    </tr>";
}

echo "</table>";

echo "<br>";

/* CONTROLE DE FLUXO */
$mostrar_busca = true;
$mostrar_edicao = false;
$dados = null;

/* BUSCAR */
if(isset($_POST['buscar'])){

    $vcodi = $_POST['txtcodi'];

    $pesq = $cmd->query("SELECT * FROM tbteste WHERE cod_t='$vcodi'");

    if($pesq->rowCount() > 0){
        $dados = $pesq->fetch(PDO::FETCH_ASSOC);
        $mostrar_busca = false;
        $mostrar_edicao = true;
    }else{
        echo "<div class='erro'>❌ Código não encontrado!</div>";
    }
}

/* ALTERAR */
if(isset($_POST['alterar'])){

    $vcodi  = $_POST['txtcodi'];
    $vnome  = $_POST['txtnome'];
    $vemail = $_POST['txtemail'];
    $vsenha = $_POST['txtsenha'];
    $vsexo  = $_POST['txtsexo'];
    $vdtna  = $_POST['txtdtna'];

    $cmd->query("
        UPDATE tbteste SET
            nome_t='$vnome',
            email_t='$vemail',
            senha_t='$vsenha',
            sexo_t='$vsexo',
            dtna_t='$vdtna'
        WHERE cod_t='$vcodi'
    ");

    echo "<script>
        alert('Registro alterado com sucesso!');
        window.location.href = window.location.href;
    </script>";
}
?>

<!-- FORM BUSCAR -->
<?php if($mostrar_busca){ ?>

<form method="post">

    <label>Código para alterar:</label>

    <input type="text" name="txtcodi" style="width:100%"/>

    <input type="submit" name="buscar" value="Buscar"/>

    <input type="button" value="Menu"
           onclick="location.href='index.html'"/>

</form>

<?php } ?>


<!-- FORM EDITAR -->
<?php if($mostrar_edicao){ ?>

<hr/>

<form method="post">

    <input type="hidden" name="txtcodi" value="<?= $dados['cod_t'] ?>"/>

    <label>Nome</label>
    <input type="text" name="txtnome" value="<?= $dados['nome_t'] ?>"/>

    <label>E-mail</label>
    <input type="email" name="txtemail" value="<?= $dados['email_t'] ?>"/>

    <label>Senha</label>
    <input type="text" name="txtsenha" value="<?= $dados['senha_t'] ?>"/>

    <label>Sexo</label>
    <input type="text" name="txtsexo" value="<?= $dados['sexo_t'] ?>"/>

    <label>Nascimento</label>
    <input type="date" name="txtdtna" value="<?= $dados['dtna_t']?>required"/>

    <input type="submit" name="alterar" value="Salvar Alterações"/>

</form>

<?php } ?>

</div>

</body>
</html>