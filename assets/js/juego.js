// Cronómetro de la pregunta (solo es visual: el tiempo real lo mide el servidor)
document.addEventListener('DOMContentLoaded', function () {
    var cronometro = document.getElementById('cronometro');
    if (!cronometro) {
        return;
    }

    var segundos = 0;
    setInterval(function () {
        segundos++;
        cronometro.textContent = segundos;
    }, 1000);
});