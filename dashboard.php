<?php
include 'conexao.php'
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="tudo">
    <header>
        <h1>Dashboard</h1>
    </header>
        <nav id="Menu">
            <h1>Menu</h1>
            <a href="dashboard.php">Home</a>
            <a href="dashboard.php?pagina=1">Usuários</a>
        </nav>
        <main>
            <h1>Centro</h1>
            <?php
            if(isset($_GET["pagina"])){
            $pagina=$_GET["pagina"] ?? null;
            if($pagina==1){
                include "usuario/listar.php";
            }
            $pagina=$_GET["pagina"] ?? null;
            if($pagina==2){
                include "usuario/cadastro.php";
            }
            $pagina=$_GET["pagina"] ?? null;
            if($pagina==3){
                include "usuario/editar.php";
            }
            $pagina=$_GET["pagina"] ?? null;
            if($pagina==4){
                include "usuario/deletar.php";
            }
            
            if($pagina==5){
                include "funcionario/listar.php";
            }
            $pagina=$_GET["pagina"] ?? null;
            if($pagina==6){
                include "funcionario/cadastro.php";
            }
            $pagina=$_GET["pagina"] ?? null;
            if($pagina==7){
                include "funcionario/editar.php";
            }
            $pagina=$_GET["pagina"] ?? null;
            if($pagina==8){
                include "funcionario/deletar.php";
            }
            
            if($pagina==9){
                include "cliente/listar.php";
            }
            $pagina=$_GET["pagina"] ?? null;
            if($pagina==10){
                include "cliente/cadastro.php";
            }
            $pagina=$_GET["pagina"] ?? null;
            if($pagina==11){
                include "cliente/editar.php";
            }
            $pagina=$_GET["pagina"] ?? null;
            if($pagina==12){
                include "cliente/deletar.php";
            }
            
            if($pagina==13){
                include "fornecedor/listar.php";
            }
            $pagina=$_GET["pagina"] ?? null;
            if($pagina==14){
                include "fornecedor/cadastro.php";
            }
            $pagina=$_GET["pagina"] ?? null;
            if($pagina==15){
                include "fornecedor/editar.php";
            }
            $pagina=$_GET["pagina"] ?? null;
            if($pagina==16){
                include "fornecedor/deletar.php";
            }
            
            if($pagina==17){
                include "produto/listar.php";
            }
            $pagina=$_GET["pagina"] ?? null;
            if($pagina==18){
                include "produto/cadastro.php";
            }
            $pagina=$_GET["pagina"] ?? null;
            if($pagina==19){
                include "produto/editar.php";
            }
            $pagina=$_GET["pagina"] ?? null;
            if($pagina==20){
                include "produto/deletar.php";
            }

            }else{
                include "inicio.php";
            }
            
            ?>
        </main>
<!--Rodapé: dados de copyright, redes social e termos de uso.-->
    <footer>
        <p>&copy;
            2026 Meu Portal Web - Todos os direitos reservados.
    </footer>
    </div>
</body>
</html>