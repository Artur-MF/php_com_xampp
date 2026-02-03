<?php

include 'conexao.php';
$q=mysqli_query($con, "SELECT * FROM tblusuarios");

?>

<table border=1>
    <tr>
        <td>Codigo</td>
        <td>Nome</td>
        <td>E-mail</td>
    </tr>

    <?php
    while ($row=mysqli_fetch_array($q)){
        echo(
        "<tr>
        <td>$row[codigo]</td>
        <td>$row[nome]</td>
        <td>$row[email]</td>
        </tr>");
    }
    ?>
</table>