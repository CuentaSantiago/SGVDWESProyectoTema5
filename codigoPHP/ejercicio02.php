<!DOCTYPE html>
<html lang="es">
    <!--
    Autor: Santiago González Vicente
    Fecha Modificacion: 2026-11-06
    Descripcion: Indice DAW2
    -->
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="webroot/css/estilos.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <title>Ejercicio 2</title>
    </head>
    <body>
        <?php
        if (!isset($_SERVER['PHP_AUTH_USER'])) {
                try {
                    $miDB = new PDO(DSN,USERNAME,PASSWORD);;
                    $sqlSelect = <<<sql
                        SELECT * FROM T01_Usuario
                        WHERE T01_CodUsuario = :codUsuario and T01_Password = SHA2(:password,256)
                        sql;
                    $selectUsuarioContrasena = $miDB->prepare($sqlSelect);
                    $selectUsuarioContrasena->execute([
                        ':codUsuario' => $_SERVER['PHP_AUTH_USER'],
                        ':password' => $_SERVER['PHP_AUTH_USER'] . $_SERVER['PHP_AUTH_PW']
                    ]);
                    if ($selectUsuarioContrasena->rowCount() != 1) {
                        $inicioSesionOK = false;
                    }
                } catch (PDOException $miExceptionPDO) {
                    echo "<h3 style='margin-top:0;'>Error en la base de datos.</h3>";
                    echo "<p><b>Mensaje:</b> " . $miExceptionPDO->getMessage() . "</p>";
                    echo "<p><b>Código:</b> " . $miExceptionPDO->getCode() . "</p>";
                } finally {
                    unset($miDB);
                }
            } else {
                $inicioSesionOK = false;
            }
            if (!$inicioSesionOK) {
                header('WWW-Authenticate: Basic Realm="Contenido restringido"');
                header('HTTP/1.0 401 Unauthorized');
                echo "Usuario no reconocido!";
                exit;
            } else {
                echo 'Accesso Permitido <br />';
                echo "Nombre de usuario: " . $_SERVER['PHP_AUTH_USER'] . "<br />";
                echo "Contraseña: " . $_SERVER['PHP_AUTH_PW'] . "<br />";
            }
        ?>
    </body>
</html>
