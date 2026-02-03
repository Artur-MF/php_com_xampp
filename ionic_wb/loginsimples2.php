<?php 

$login = $_POST['login'];
$senha = $_POST['senha'];

if ($login == 'Artur' and $senha == '123'){
    session_start();
    $_SESSION['clogin'] = $login;
    $_SESSION['csenha'] = $senha;
        echo "usuário correto!<br><a href=inicial.php>Ir para home</a>";

}

else{
    echo "usuário errado!";
}

?>