// Sonidos del juego creados con el propio navegador (no necesitan archivos de audio)
(function () {
    var contexto = null;

    // Cada melodía es una lista de notas: [frecuencia, inicio, duración] en segundos
    var melodias = {
        ok:    [[659, 0.00, 0.12], [880, 0.12, 0.22]],
        mal:   [[330, 0.00, 0.18], [247, 0.18, 0.30]],
        ganar: [[523, 0.00, 0.14], [659, 0.14, 0.14], [784, 0.28, 0.14], [1047, 0.42, 0.40]]
    };

    function sonidoActivo() {
        try {
            return localStorage.getItem('sonido') !== 'apagado';
        } catch (e) {
            return true;
        }
    }

    function guardar(valor) {
        try { localStorage.setItem('sonido', valor); } catch (e) { /* se ignora */ }
    }

    function reproducir(nombre) {
        var notas = melodias[nombre];
        var ContextoAudio = window.AudioContext || window.webkitAudioContext;

        if (!notas || !ContextoAudio || !sonidoActivo()) {
            return;
        }

        contexto = contexto || new ContextoAudio();
        if (contexto.state === 'suspended') {
            contexto.resume();
        }

        var ahora = contexto.currentTime;
        notas.forEach(function (nota) {
            var oscilador = contexto.createOscillator();
            var volumen   = contexto.createGain();
            var inicio    = ahora + nota[1];

            oscilador.type = 'triangle';
            oscilador.frequency.value = nota[0];

            // El volumen sube y baja suave para que no "truene"
            volumen.gain.setValueAtTime(0.0001, inicio);
            volumen.gain.exponentialRampToValueAtTime(0.25, inicio + 0.02);
            volumen.gain.exponentialRampToValueAtTime(0.0001, inicio + nota[2]);

            oscilador.connect(volumen);
            volumen.connect(contexto.destination);
            oscilador.start(inicio);
            oscilador.stop(inicio + nota[2] + 0.05);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Botón flotante para silenciar o activar el sonido
        var boton = document.createElement('button');
        boton.type = 'button';
        boton.className = 'boton-sonido';

        function pintar() {
            boton.textContent = sonidoActivo() ? '🔊' : '🔇';
            boton.title = sonidoActivo() ? 'Silenciar sonidos' : 'Activar sonidos';
        }

        boton.addEventListener('click', function () {
            if (sonidoActivo()) {
                guardar('apagado');
            } else {
                guardar('encendido');
                reproducir('ok');   // sirve de prueba y desbloquea el audio del navegador
            }
            pintar();
        });

        pintar();
        document.body.appendChild(boton);

        // Si la página pide un sonido (data-sonido="ok"), se reproduce al cargar
        var pedido = document.querySelector('[data-sonido]');
        if (pedido) {
            reproducir(pedido.getAttribute('data-sonido'));
        }
    });
})();