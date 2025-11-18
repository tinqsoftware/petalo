<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta charset="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Pétalo.pe</title>
    <meta name="robots" content="noindex, follow" />
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="assets/img/favicon.png" type="image/x-icon" />
    <link rel="stylesheet" href="/assets/css/font-icons.css">
    <link rel="stylesheet" href="/assets/css/plugins.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/responsive.css">
    <style>
        #textoAnimado {
            font-family: 'Courier New', Courier, monospace;
            font-size: 20px;
            color: #333;
            font-weight: 500;
            background-color: #ffffff87;
        }

        .cursor {
            display: inline-block;
            background-color: #333;
            margin-left: 2px;
            width: 2px;
            animation: blink 1s infinite;
        }

        @keyframes blink {
            0% { opacity: 1; }
            49% { opacity: 1; }
            50% { opacity: 0; }
            100% { opacity: 0; }
        }

        #fondoBlanco {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.9);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        body {
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: radial-gradient(circle, #ffb6c1, #ffc0cb, #ff69b4); /* Colores cálidos y románticos */
            background-size: 150% 150%;
            animation: randomBGSize 20s ease-in-out infinite; /* Animación suave */
        }


        /* Animación suave y lenta para el fondo */
        @keyframes randomBGSize {
            0% { background-size: 150% 150%; background-position: 0% 0%; }
            25% { background-size: 160% 160%; background-position: 50% 50%; }
            50% { background-size: 170% 170%; background-position: 100% 100%; }
            75% { background-size: 160% 160%; background-position: 50% 50%; }
            100% { background-size: 150% 150%; background-position: 0% 0%; }
        }

        /* Contenedor para los emojis */
        .emoji-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        /* Estilo básico para los emojis */
        .emoji {
            position: absolute;
            font-size: 22px; /* Emojis más pequeños */
            opacity: 0.8; /* Mayor transparencia */
            animation: randomMovement 20s ease-in-out infinite, fadeInOut 1s ease-in-out infinite; /* Movimientos suaves, aparición/desaparición */
        }

        /* Movimiento suave y aleatorio de los emojis */
        @keyframes randomMovement {
            0% { transform: translate(0, 0); }
            25% { transform: translate(100px, -50px); }
            50% { transform: translate(-150px, 100px); }
            75% { transform: translate(200px, -150px); }
            100% { transform: translate(0, 0); }
        }

        /* Animación para que los emojis aparezcan y desaparezcan suavemente */
        @keyframes fadeInOut {
            0%, 100% { opacity: 0; }
            50% { opacity: 0.8; } /* Más transparentes */
        }
    </style>
    <script>
        
    </script>

</head>

<body>
    <div id="fondoBlanco">
        <!-- Botón en el centro -->
        <div id="verVideoBtn" style="padding: 10px 20px; font-size: 16px; z-index: 10000; background:red; color:white;">
            Clic aquí para ver tu mensaje!
        </div>
    </div>
    <div class="emoji-container" id="emojiContainer"></div>

<div class="body-wrapper">
    <div class="ltn__coming-soon-area ltn__primary-bg--- text-color-white--- bg-image bg-overlay-theme-10" data-bs-bg="img/slider/3.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="coming-soon-inner">
                        @if (session('msj'))
                            <div class="alert alert-success" role="alert">
                                {{ session('msj') }}
                            </div>
                        @endif
                        <div class="section-title-area ltn__section-title-2">
                            <h6 class="section-subtitle ltn__secondary-color">//  Este mensaje es para ti</h6>
                            <h1 class="section-title white-color---">{{$mensaje->saludo}}</h1>
                            <h5 class="ltn__secondary-color">2025</h5>
                        </div>
                        <div class="ltn__countdown mb-20" id="textoAnimado"></div>

                        <div class="btn-wrapper mt-50">
                            @if(isset(Auth::user()->id))
                                @if($mensaje->id_cliente_register == Auth::user()->id)
                                <a href="/mensaje/editar/{{$mensaje->id}}"><b>Editar mensaje</b></a>
                                @endif
                            @endif
                        </div>
                        @if(isset($mensaje->url_youtube))
                           <iframe id="videoYoutube" width="560" height="315" src="{{$mensaje->urlvideo}}?enablejsapi=1"
                            frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen>
                            </iframe>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="/assets/js/plugins.js"></script>
<script src="/assets/js/main.js"></script>
<script src="https://www.youtube.com/iframe_api"></script>
<script>

    // Cargar la API de YouTube al cargar la página
    function onYouTubeIframeAPIReady() {
            // Crear el reproductor con el ID del iframe
            player = new YT.Player('videoYoutube', {
                events: {
                    'onReady': onPlayerReady
                }
            });
        }

        // Función llamada cuando el reproductor esté listo
        function onPlayerReady(event) {
            document.getElementById('verVideoBtn').addEventListener('click', function() {
                event.target.playVideo();
            });
        }

    function escribirTexto() {
        const texto = {!! json_encode($mensaje->contenido_mensaje) !!}; 
        const contenedor = document.getElementById('textoAnimado'); 
        let i = 0;

        function mostrarCaracter() {
            if (i < texto.length) {
                if (texto.charAt(i) === '\n') {
                    contenedor.innerHTML += '<br>';
                } else {
                    contenedor.innerHTML += texto.charAt(i);
                }
                i++;
                setTimeout(mostrarCaracter, 45); 
            } else {
                contenedor.innerHTML += '<span class="cursor"></span>'; 
            }
        }
        
        mostrarCaracter(); 
    }


    function reproducirVideoConAudio() {
        // Ocultar el fondo blanco en dispositivos móviles usando visibilidad
        var fondo = document.getElementById('fondoBlanco');
        fondo.style.visibility = 'hidden';

        // Obtener el iframe del video
        var videoFrame = document.getElementById('videoYoutube');
        escribirTexto();
    }

    // Detectar evento en el botón y ejecutar la función
    document.getElementById('verVideoBtn').addEventListener('click', reproducirVideoConAudio);

    const totalEmojis = 40; // Número de emojis mínimo en pantalla

    // Generar emojis en la pantalla
    function createEmoji() {
        const emojiContainer = document.getElementById('emojiContainer');
        //const emojis = ['🇵🇪', '✈️', '❤️', '🌹', '🇬🇧','🇪🇺']; // Puedes ajustar los emojis
        const emojis = ['🇵🇪', '✈️', '❤️', '🌹', '🇺🇸','✝️']; // Puedes ajustar los emojis

        for (let i = 0; i < totalEmojis; i++) {
            const emojiElement = document.createElement('div');
            emojiElement.classList.add('emoji');
            emojiElement.textContent = emojis[Math.floor(Math.random() * emojis.length)];
            emojiElement.style.top = Math.random() * 100 + '%'; // Posición aleatoria en el eje Y
            emojiElement.style.left = Math.random() * 100 + '%'; // Posición aleatoria en el eje X
            emojiElement.style.fontSize = Math.random() * 10 + 20 + 'px'; // Tamaño aleatorio inicial
            emojiElement.style.animationDuration = Math.random() * 10 + 15 + 's'; // Duración aleatoria de la animación
            emojiContainer.appendChild(emojiElement);
        }
    }

    // Llamar a la función para generar emojis al cargar
    createEmoji();
</script>

</body>
</html>
