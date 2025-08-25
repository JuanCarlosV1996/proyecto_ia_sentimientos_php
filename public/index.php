<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clasificador de Imágenes con IA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container d-flex flex-column align-items-center justify-content-center vh-100">
        <div class="card p-4 shadow-lg w-100" style="max-width: 600px;">
            <h1 class="text-center mb-4">Clasificador de Imágenes con IA</h1>
            <p class="text-center">Sube una imagen para que la IA la clasifique. 🤖</p>
            <form id="upload-form" enctype="multipart/form-data" class="text-center">
                <div class="mb-3">
                    <input type="file" class="form-control" id="image-file" name="image" accept="image/*" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Clasificar Imagen</button>
            </form>
            <div id="loading-spinner" class="text-center mt-4 d-none">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
                <p class="mt-2">Clasificando...</p>
            </div>
            <div id="result-container" class="mt-4 d-none">
                <h3 class="text-center">Resultado</h3>
                <div id="result-content" class="alert alert-success mt-3"></div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>