<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>PHP - Hello World</title>
    </head>
    <!-- A forma mais simples de se executar um script PHP por meio de um webserver (como o apache) é colocando-o dentro de um arquivo HTML
         que será servidor ao cliente. 
         Durante o processo de "servir", ele interpreta o trecho de código que é PHP (apenas o servidor consegue fazer isso pois ele conhece o PHP)
    -->
    <body>
    <p>Teste</p>

    <?php
        $txt = "Cleber";
        echo "Meu nome é $txt!";
    ?>
    </body>
</html>