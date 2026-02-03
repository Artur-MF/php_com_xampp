<?php
        include 'verifica.php';
?>
<html>
    <head>
        <title>Sistema Administrativo</title>
    </head>
    <body>
        <?php
        include 'conexao.php';
        include 'menu.php';
        
        $q=mysqli_query($con, "SELECT * FROM tblusuarios"); 
        ?>
        
        <center>
            <table border=1>
                <tr><td>Foto</td><td>Código</td><td>Nome</td><td>Time</td><td>Email</td><td>zap</td><td>idade</td><td>Deletar</td></tr>
                <?php
                while ($row=mysqli_fetch_array($q)){		
                    echo("<tr><td><img src=uploads/foto$row[codigo].jpg width=50 height=50></td><td>$row[codigo]</td><td>$row[nome]</td><td>$row[time]</td><td>$row[email]</td><td>$row[zap]</td><td>$row[idade]</td><td><a href=deletar.php?cod=$row[codigo]>X</a></td></tr>"); 
                }
                ?>
            </table>
        </center>
    </body>
</html>