<!-- Gatito con moño: dibujo SVG propio, se reutiliza con include -->
<svg class="gatito" viewBox="0 0 100 100" role="img" aria-label="Gatito flotando">
    <!-- Orejas -->
    <polygon points="20,38 24,12 46,28" fill="#fffaf5" stroke="#d9b8e6" stroke-width="2" stroke-linejoin="round"/>
    <polygon points="80,38 76,12 54,28" fill="#fffaf5" stroke="#d9b8e6" stroke-width="2" stroke-linejoin="round"/>
    <polygon points="26,32 28,19 40,28" fill="#f8b4c8"/>
    <polygon points="74,32 72,19 60,28" fill="#f8b4c8"/>

    <!-- Cabeza -->
    <ellipse cx="50" cy="55" rx="34" ry="30" fill="#fffaf5" stroke="#d9b8e6" stroke-width="2"/>

    <!-- Ojitos con brillo -->
    <ellipse cx="38" cy="52" rx="4" ry="5" fill="#4a2c5a"/>
    <ellipse cx="62" cy="52" rx="4" ry="5" fill="#4a2c5a"/>
    <circle cx="39.5" cy="50" r="1.5" fill="#ffffff"/>
    <circle cx="63.5" cy="50" r="1.5" fill="#ffffff"/>

    <!-- Cachetitos -->
    <ellipse cx="30" cy="64" rx="6" ry="3.5" fill="#f8b4c8" opacity="0.75"/>
    <ellipse cx="70" cy="64" rx="6" ry="3.5" fill="#f8b4c8" opacity="0.75"/>

    <!-- Nariz y boquita -->
    <path d="M47 60 L53 60 L50 64 Z" fill="#f48fb1"/>
    <path d="M50 64 Q46 69 42 66 M50 64 Q54 69 58 66" stroke="#4a2c5a" fill="none"
          stroke-width="1.6" stroke-linecap="round"/>

    <!-- Bigotes -->
    <g stroke="#c9a7d8" stroke-width="1.4" stroke-linecap="round">
        <line x1="20" y1="58" x2="33" y2="60"/>
        <line x1="20" y1="66" x2="33" y2="64"/>
        <line x1="80" y1="58" x2="67" y2="60"/>
        <line x1="80" y1="66" x2="67" y2="64"/>
    </g>

    <!-- Moñito -->
    <path d="M78 36 L67 30 L67 42 Z" fill="#f06292"/>
    <path d="M78 36 L89 30 L89 42 Z" fill="#f06292"/>
    <circle cx="78" cy="36" r="3.5" fill="#c2185b"/>

    <!-- Brillitos -->
    <g transform="translate(12,16)">
        <path class="brillo" d="M0,-6 L1.5,-1.5 L6,0 L1.5,1.5 L0,6 L-1.5,1.5 L-6,0 L-1.5,-1.5 Z" fill="#e9b949"/>
    </g>
    <g transform="translate(90,80)">
        <path class="brillo b2" d="M0,-5 L1.2,-1.2 L5,0 L1.2,1.2 L0,5 L-1.2,1.2 L-5,0 L-1.2,-1.2 Z" fill="#e9b949"/>
    </g>
</svg>