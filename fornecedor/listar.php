<?php
$stmt = $pdo->prepare('SELECT * FROM usuarios');
$stmt->execute();
$resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
$registro = count($resultado);
?>

<a href="dashboard.php?pagina=2"> Novo Cadastro</a>

<table border='1'>
<thead>
    <tr>
        <td>ID</td>
        <td>Nome</td>
        <td>E-mail</td>
        <td>Contato</td>
        <td>Ação</td>
    </tr>
</thead>
    <tbody>
        <?php
            foreach($resultado as $row):
        ?>

        <tr>
            <td><?=$row['id_usu']?></td>
            <td><?=$row['nome']?></td>
            <td><?=$row['email']?></td>
            <td><?=$row['contato']?></td>
            <td>
                <a href="dashboard.php?pagina=3&id=<?=$row['id_usu']?>">
                <img class="acao" src="icon/edit.png"/>
                </a>
                <a href="dashboard.php?pagina=4&id=<?=$row['id_usu']?>"
                onclick="return confirm('Tem certeza que deseja excluir este item?');">
                <img class="acao" src="icon/trash.png"/>
                </a>
            </td>
        </tr>

        <?php
             endforeach;
        ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="4" style="text-align:right">Total de Registro</td>
            <td style="text-align:center"><?= $registro?></td>
        </tr>
    </tfoot>
</table>