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
                <label>Modelo</label>
                <input type="text" name="modelo">
            </p>
            <p>
                <label>Fabricante</label>
                <input type="text" name="fabricante">
            </p>
            <p>
                <label>Ano</label>
                <input type="text" name="ano">
            </p>

            <p>
                <label>Detalhes</label>
                <input type="text" name="detalhes">
            </p>

            <p>
                <label>Preço</label>
                <input type="number" name="preco">
            </p>
      	
        	<p>
        	<input type="hidden" name="MAX_FILE_SIZE" value="100000" />
        Escolha o arquivo para upload: <input name="uploadedfile" type="file" /><br />
        	</p>
            <input type="submit" value="Submit">
        </form>
    </body>
</html>