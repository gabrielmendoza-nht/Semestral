// Dibuja los códigos QR, permite descargarlos como imagen e imprimirlos
document.addEventListener('DOMContentLoaded', function () {
    var campoBase = document.getElementById('base-url');
    var tarjetas  = document.querySelectorAll('.qr-tarjeta');

    // Si la librería no cargó (sin internet), se avisa y no se hace nada más
    if (typeof QRCode === 'undefined') {
        var aviso = document.getElementById('aviso-qr');
        if (aviso) {
            aviso.hidden = false;
        }
        return;
    }

    // Recuerda la última dirección escrita (se guarda en este navegador)
    try {
        var guardada = localStorage.getItem('qr_base_url');
        if (guardada) {
            campoBase.value = guardada;
        }
    } catch (e) { /* si no hay almacenamiento, se ignora */ }

    // Dirección base siempre terminada en "/"
    function direccionBase() {
        var valor = campoBase.value.trim();
        if (valor === '') {
            valor = campoBase.defaultValue;
        }
        return valor.charAt(valor.length - 1) === '/' ? valor : valor + '/';
    }

    // Dibuja (o vuelve a dibujar) el QR de cada tarjeta
    function dibujar() {
        tarjetas.forEach(function (tarjeta) {
            var contenedor = tarjeta.querySelector('.qr-imagen');
            var url = direccionBase() + 'qr.php?t=' + tarjeta.getAttribute('data-token');

            contenedor.innerHTML = '';
            new QRCode(contenedor, {
                text: url,
                width: 200,
                height: 200,
                colorDark: '#4a2658',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.M
            });
            tarjeta.querySelector('.qr-url').textContent = url;
        });
    }

    campoBase.addEventListener('input', function () {
        try { localStorage.setItem('qr_base_url', campoBase.value); } catch (e) { /* se ignora */ }
        dibujar();
    });

    tarjetas.forEach(function (tarjeta) {
        // Descargar el QR como imagen PNG
        tarjeta.querySelector('.js-descargar').addEventListener('click', function () {
            var lienzo = tarjeta.querySelector('.qr-imagen canvas');
            if (!lienzo) {
                return;
            }
            var enlace = document.createElement('a');
            enlace.href = lienzo.toDataURL('image/png');
            enlace.download = tarjeta.getAttribute('data-nombre') + '.png';
            enlace.click();
        });

        // Imprimir solo este QR
        tarjeta.querySelector('.js-imprimir').addEventListener('click', function () {
            document.body.classList.add('imprimir-qr');
            tarjeta.classList.add('qr-actual');

            window.addEventListener('afterprint', function limpiar() {
                document.body.classList.remove('imprimir-qr');
                tarjeta.classList.remove('qr-actual');
                window.removeEventListener('afterprint', limpiar);
            });

            window.print();
        });
    });

    dibujar();
});