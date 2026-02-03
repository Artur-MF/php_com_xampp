<?php

include 'conexao.php';
$q=mysqli_query($con, "SELECT * FROM tblusuarios where codigo=$_REQUEST[cod]");

?>



    <?php
    $row=mysqli_fetch_array($q);
        echo(
        "<center><h1>$row[nome]</h1></center><br>");

        echo ("<center><img src=../msadm/uploads/foto$row[codigo].jpg </center>");


    ?>

<html>
    <head>
            <title></title>
    </head>


<body style="background-color: <?php echo $row['fundo'];?>">
        
<table border=1>
    <tr>
        <td>Idade</td>
        <td>Time</td>
        <td>E-mail</td>
        <td>Zap</td>
    </tr>
    <?php

        echo(
        "<tr>
        <td>$row[idade]</td><br>
        <td>$row[time]</td><br>
        <td>$row[email]</td><br>
        <td>$row[zap]</td><br>
        </tr>
        ");
    
    ?>
</table>
    </body>

</html>