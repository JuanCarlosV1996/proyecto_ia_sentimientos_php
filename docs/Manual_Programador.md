Manual del Programador
Este manual detalla la estructura y el funcionamiento del proyecto de Clasificación de Imágenes para facilitar su mantenimiento y futuras mejoras.

1. Requisitos Técnicos
Servidor Web: Un servidor con soporte para PHP (ej. XAMPP).

PHP: Versión 7.0 o superior.

Extensión cURL de PHP: Debe estar habilitada para realizar las peticiones a la API.

API Key de Hugging Face: Una clave de acceso válida de la plataforma Hugging Face.

2. Estructura de Archivos
index.html: Frontend principal, contiene el formulario para subir la imagen y el contenedor para mostrar el resultado.

style.css: Hojas de estilo para el diseño de la interfaz (Bootstrap se usa para el framework principal).

script.js: Lógica del Frontend que maneja la interacción del usuario, envía la imagen al backend vía fetch y actualiza la interfaz con la respuesta.

process.php: Backend que recibe la imagen, realiza la llamada a la API de Hugging Face y devuelve el resultado en formato JSON.

3. Flujo de Datos y Lógica
El usuario selecciona una imagen en index.html.

El evento submit del formulario es interceptado por script.js, que crea un objeto FormData con la imagen.

script.js envía el FormData a process.php utilizando una petición POST de fetch.

El archivo process.php recibe el archivo subido en la variable global $_FILES.

El script lee el contenido binario del archivo de imagen.

Usando la extensión cURL, se envía una petición POST al endpoint de la API de Hugging Face, con la imagen como cuerpo de la petición. Se usa la clave de API para la autenticación.

La API de Hugging Face procesa la imagen usando un modelo de clasificación pre-entrenado (ej. google/vit-base-patch16-224) y devuelve una respuesta en formato JSON con la etiqueta y el puntaje de confianza.

process.php decodifica la respuesta JSON y la envía al frontend.

Finalmente, script.js recibe la respuesta y muestra el resultado en la interfaz.

4. Personalización
Cambiar la API o el modelo: Puedes modificar las constantes HUGGINGFACE_API_KEY y HUGGINGFACE_MODEL en process.php para usar otro modelo de clasificación de imágenes o incluso otra API compatible.

Mejorar el diseño: Puedes utilizar frameworks de CSS como Tailwind o reescribir los estilos en style.css para adaptar la interfaz a tus necesidades.