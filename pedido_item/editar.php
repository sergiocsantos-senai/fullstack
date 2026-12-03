<?php
    if(isset($_GET["id"])){
    $id=$_GET["id"];
    
    $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE id_usu= :id');
    $stmt->execute([':id' => $id]);
    $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

    }
?>

<form action="usuario/salvar_alteracao.php" method="post">
    <label>Nome</label>
    <input type="text" name="nome" id="nome" required placeholder="Digite seu nome" value="<?php echo $resultado["0"] ['nome']?>">
    <label>E-mail</label>
    <input type="email" name="email" id="email" required placeholder="Digite seu e-mail" value="<?php echo $resultado["0"] ['email']?>">
    <label>Senha</label>
    <input type="password" name="senha" id="senha" required placeholder="Digite uma senha" value="<?php echo $resultado["0"] ['senha']?>">
    <label>Contato</label>
    <input type="text" name="contato" required placeholder="Digite seu contato" value="<?php echo $resultado["0"] ['contato']?>">
    <input id="id" name="id" value=?$id?>>
    <input id="salvar" name="salvar" type="submit" value="Salvar">
</form> 