document.getElementById('upload-form').addEventListener('submit', function(event) {
    event.preventDefault();

    const form = event.target;
    const formData = new FormData(form);
    const loadingSpinner = document.getElementById('loading-spinner');
    const resultContainer = document.getElementById('result-container');
    const resultContent = document.getElementById('result-content');

    // Muestra el spinner de carga y oculta el resultado anterior
    loadingSpinner.classList.remove('d-none');
    resultContainer.classList.add('d-none');

    fetch('process.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // Oculta el spinner y muestra el resultado
        loadingSpinner.classList.add('d-none');
        resultContainer.classList.remove('d-none');
        
        if (data.error) {
            resultContent.classList.remove('alert-success');
            resultContent.classList.add('alert-danger');
            resultContent.innerHTML = `<strong>Error:</strong> ${data.error}`;
        } else {
            resultContent.classList.remove('alert-danger');
            resultContent.classList.add('alert-success');
            
            let html = '';
            if (data.length > 0) {
                const firstResult = data[0];
                html = `<p>La IA ha clasificado la imagen como: <strong>${firstResult.label}</strong> (con una confianza del ${(firstResult.score * 100).toFixed(2)}%)</p>`;
            } else {
                html = `<p>No se pudo clasificar la imagen. Por favor, intente con otra.</p>`;
            }
            resultContent.innerHTML = html;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        loadingSpinner.classList.add('d-none');
        resultContainer.classList.remove('d-none');
        resultContent.classList.remove('alert-success');
        resultContent.classList.add('alert-danger');
        resultContent.innerHTML = `<strong>Error de conexión:</strong> No se pudo conectar con el servidor.`;
    });
});