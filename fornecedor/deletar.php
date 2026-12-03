<?php
    if(isset($_GET["id"])){
    $id=$_GET["id"];
    
    $stmt = $pdo->prepare('DELETE FROM usuarios WHERE id_usu= :id');
    if($stmt->execute([':id' => $id])){
        echo "Registro apagado com sucesso!";
            header("Refresh: 5; url=../dashboard.php?pagina=1");
    }else{
        echo "Ocorreu um erro";
            header("Refresh: 5; url=../dashboard.php?pagina=1");
    }
    
    
    }
?>