<?php

include "../conexao.php";

if(isset($_POST["salvar"])){
    $nome=$_POST["nome"];
    $email=$_POST["email"];
    $senha=$_POST["senha"];
    $contato=$_POST["contato"];
    $i=0;

    if(strlen($nome)<3){
        echo "Digite um nome";
        $i++;
    }else if($email==""){
        echo "Digite um e-mail válido";
        $i++;
    }else if(strlen($senha)<8){
        echo "Digite uma senha com no minimo 8 caracteres";
        $i++;
    }else if($contato==""){
        echo "Digite um contato válido";
        $i++;
    }else{
            $sql="INSERT INTO usuarios(nome,email,senha,contato) values (?,?,?,?)";
            $stmt = $pdo->prepare($sql);
            $dados = [$nome,$email,$senha,$contato];
            $stmt->execute($dados);
            if($stmt){
                echo "Dados salvos com sucesso!";
                    header("Refresh: 5; url=../dashboard.php?pagina=1");
                }
    }
if($i>0){
            echo"
            <button onclick='window.history.back()'>
            Retornar
            </button>
            ";
} 
    
}

?>