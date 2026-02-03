<?php

include 'conexao.php';
$q=mysqli_query($con, "SELECT * FROM tblusuarios");

?>

<table border=1>
    <tr>
        <td>Nomes</td>


    </tr>

    <?php
    while ($row=mysqli_fetch_array($q)){
        echo(
        "<tr>
        <td><a href='perfil.php?cod=$row[codigo]'>$row[nome]</a></td>

        </tr>");
    }
    ?>
</table>