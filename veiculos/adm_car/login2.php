<?php

session_start();

$login = $_POST['login'];
$senha = $_POST['senha'];

if($login=="Artur"&&$senha=="123")
{
$_SESSION['clogin'] = $login;
$_SESSION['csenha'] = $senha;
header('location:inserir1.php');
}
else{
  unset ($_SESSION['clogin']);
  unset ($_SESSION['csenha']);
  header('location:erro.php');

  }
?>