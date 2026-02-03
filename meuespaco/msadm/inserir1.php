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
                <label>Time</label>
                <input type="text" name="time">
            </p>
            <p>
                <label>Email</label>
                <input type="text" name="email">
            </p>

            <p>
                <label>WhatsApp</label>
                <input type="text" name="zap">
            </p>

            <p>
                <label>Idade</label>
                <input type="number" name="idade">
            </p>

            <p>
                <label>Letra</label>
                <input type="color" name="letra">
            </p>

            <p>
                <label>Fundo</label>
                <input type="color" name="fundo">
            </p>

        	
        	<p>
        	<input type="hidden" name="MAX_FILE_SIZE" value="100000" />
        Escolha o arquivo para upload: <input name="uploadedfile" type="file" /><br />
        	</p>
            <input type="submit" value="Submit">
        </form>
    </body>
</html>