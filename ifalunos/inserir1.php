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
        ?>

        <form action="inserir2.php" method="post" enctype="multipart/form-data">
            <p>
                <label>Nome</label>
                <input type="text" name="nome">
            </p>
            <p>
                <label>Sexo</label>
                <input type="text" name="sexo">
            </p>
            <p>
                <label>Nascimento</label>
                <input type="text" name="nascimento">
            </p>
            <p>
                <label>email</label>
                <input type="text" name="email">
            </p>
        	
        	<p>
        	<input type="hidden" name="MAX_FILE_SIZE" value="100000" />
        Escolha o arquivo para upload: <input name="uploadedfile" type="file" /><br />
        	</p>
            <input type="submit" value="Submit">
        </form>
    </body>
</html>