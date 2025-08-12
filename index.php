<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Contenido</title>
    <link rel="stylesheet" href="styles.css"> </head>
<body>

    <div class="form-container">
        <h2 class="form-title">Agregar Nuevo Contenido</h2>
        <form action="./src/controller/AgregarContenidoController.php" method="POST" enctype="multipart/form-data" class="form">
            
            <div class="form-control">
                <label for="categoria">Categoría (separadas por coma):</label>
                <input type="text" id="categoria" name="categoria" placeholder="Ej: Centros comerciales, Museos" required>
            </div>

            <div class="form-control">
                <label for="hash">Hashtags (separados por coma):</label>
                <input type="text" id="hash" name="hash" placeholder="Ej: #CentroComercial, #Compras">
            </div>

            <div class="form-control file-input-container">
                <label for="imagen_file" class="file-label">Archivo de imagen:</label>
                <input type="file" id="imagen_file" name="imagen_file" required>
            </div>

            <div class="form-control">
                <label for="nombre_original">Nombre de la imagen original:</label>
                <input type="text" id="nombre_original" name="nombre_original" placeholder="Ej: Mi_imagen_de_la_tienda.jpg" required>
            </div>

            <div class="form-control">
                <label for="palabras_clave">Palabras clave (separadas por coma):</label>
                <input type="text" id="palabras_clave" name="palabras_clave" placeholder="Ej: tienda, ropa, descuento" required>
            </div>

            <div class="form-control">
                <label for="link">Enlace (URL):</label>
                <input type="url" id="link" name="link" placeholder="https://www.ejemplo.com/pagina" required>
            </div>

            <button type="submit" class="btn-submit">Agregar Contenido</button>
        </form>
    </div>

</body>
</html>
