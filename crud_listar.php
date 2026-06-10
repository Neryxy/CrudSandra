<?php
include 'conexao.php';

$lista = $cmd->query("select * from tbteste");
$total_registros = $lista->rowCount();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Listar Registros</title>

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
            color:white;
        }

        h1{
            text-align:center;
            margin-bottom:10px;
        }

        hr{
            border:none;
            height:2px;
            background:rgba(255,255,255,.3);
            margin:20px auto;
            max-width:1200px;
        }

        table{
            width:100%;
            max-width:1200px;
            margin:auto;
            border-collapse:collapse;
            background:rgba(255,255,255,.12);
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

        .menu{
            text-align:center;
            margin-top:25px;
        }

        .menu a{
            display:inline-block;
            padding:12px 20px;
            background:#2979ff;
            color:white;
            text-decoration:none;
            border-radius:10px;
            font-weight:bold;
            transition:.3s;
        }

        .menu a:hover{
            transform:translateY(-3px);
            opacity:.9;
        }

        .erro{
            text-align:center;
            margin-top:50px;
            font-size:18px;
            background:#d50000;
            padding:15px;
            border-radius:10px;
            max-width:400px;
            margin-left:auto;
            margin-right:auto;
        }
    </style>
</head>

<body>

<?php
if ($total_registros > 0) {
?>

    <h1>📋 Listar Registros</h1>
    <hr>

    <table>
        <tr>
            <th colspan="6">Dados Cadastrados</th>
        </tr>
        <tr>
            <th>Código</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Senha</th>
            <th>Sexo</th>
            <th>Nascimento</th>
        </tr>

        <?php
        while($linha = $lista->fetch(PDO::FETCH_ASSOC)) {
        ?>
            <tr>
                <td><?= $linha['cod_t'] ?></td>
                <td><?= $linha['nome_t'] ?></td>
                <td><?= $linha['email_t'] ?></td>
                <td>••••••••</td>
                <td><?= $linha['sexo_t'] ?></td>
                <td><?= $linha['dtna_t'] ?></td>
            </tr>
        <?php } ?>

    </table>

    <div class="menu">
        <a href="index.html">🏠 MENU</a>
    </div>

<?php
} else {
    echo "<div class='erro'>❌ Não existem registros para exibir!</div>";
    echo "<div class='menu'><a href='index.html'>MENU</a></div>";
}
?>

</body>
</html>