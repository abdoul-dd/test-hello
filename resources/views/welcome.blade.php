<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hello World - Laravel sur Render</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            background: radial-gradient(circle at 50% 35%, #1e3a8a 0%, #0f172a 55%, #020617 100%);
            color: #f8fafc;
            padding: 2rem;
            overflow: hidden;
        }

        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            max-width: 600px;
            width: 100%;
        }

        /* Halo lumineux derrière la main 3D */
        .hand-stage {
            position: relative;
            width: 220px;
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .glow {
            position: absolute;
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.35) 0%, rgba(30, 58, 138, 0) 70%);
            border-radius: 50%;
            filter: blur(12px);
            z-index: 0;
        }

        /* Animation fluide de salutation */
        .hand-3d {
            position: relative;
            z-index: 1;
            width: 190px;
            height: 190px;
            transform-origin: 65% 82%;
            animation: wave3d 2.4s ease-in-out infinite;
            filter: drop-shadow(0 22px 25px rgba(2, 6, 23, 0.75));
            cursor: pointer;
        }

        .hand-3d:hover {
            animation-duration: 0.9s;
        }

        @keyframes wave3d {
            0%   { transform: rotate(0deg) scale(1); }
            12%  { transform: rotate(16deg) scale(1.03); }
            24%  { transform: rotate(-10deg) scale(1.03); }
            36%  { transform: rotate(16deg) scale(1.03); }
            48%  { transform: rotate(-6deg) scale(1.01); }
            60%  { transform: rotate(10deg) scale(1); }
            72%  { transform: rotate(0deg) scale(1); }
            100% { transform: rotate(0deg) scale(1); }
        }

        h1 {
            font-size: 3.25rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, #ffffff 15%, #38bdf8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.75rem;
        }

        p {
            color: #94a3b8;
            font-size: 1.15rem;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid rgba(56, 189, 248, 0.35);
            color: #7dd3fc;
            padding: 0.6rem 1.25rem;
            border-radius: 9999px;
            font-size: 0.9rem;
            font-weight: 600;
            box-shadow: 0 10px 25px -5px rgba(2, 6, 23, 0.6);
        }

        .dot {
            width: 9px;
            height: 9px;
            background-color: #38bdf8;
            border-radius: 50%;
            box-shadow: 0 0 10px #38bdf8;
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.8); }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="hand-stage">
        <div class="glow"></div>
        <!-- Grande main 3D vectorielle avec dégradés de volume et reflets -->
        <svg class="hand-3d" viewBox="0 0 200 200" fill="none" xmlns="http://w3.org">
            <defs>
                <!-- Dégradé principal volume 3D -->
                <radialGradient id="skin3d" cx="35%" cy="25%" r="75%">
                    <stop offset="0%" stop-color="#FFE082"/>
                    <stop offset="45%" stop-color="#FFCA28"/>
                    <stop offset="85%" stop-color="#F57F17"/>
                    <stop offset="100%" stop-color="#E65100"/>
                </radialGradient>
                <!-- Ombre entre les doigts -->
                <linearGradient id="fingerShadow" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#E65100" stop-opacity="0.45"/>
                    <stop offset="100%" stop-color="#BF360C" stop-opacity="0.1"/>
                </linearGradient>
                <!-- Reflet brillant type plastique/3D -->
                <linearGradient id="specular" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.7"/>
                    <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0"/>
                </linearGradient>
            </defs>

            <!-- Ondes de mouvement autour de la main -->
            <path d="M32 62 C24 76, 24 94, 32 108" stroke="#38BDF8" stroke-width="5" stroke-linecap="round" opacity="0.75"/>
            <path d="M20 70 C14 80, 14 90, 20 100" stroke="#7DD3FC" stroke-width="4" stroke-linecap="round" opacity="0.45"/>
            <path d="M164 42 C174 54, 178 70, 174 86" stroke="#38BDF8" stroke-width="5" stroke-linecap="round" opacity="0.75"/>

            <!-- Petit doigt (Auriculaire) -->
            <rect x="44" y="64" width="22" height="58" rx="11" transform="rotate(-14 44 64)" fill="url(#skin3d)"/>
            <rect x="48" y="68" width="8" height="26" rx="4" transform="rotate(-14 48 68)" fill="url(#specular)"/>

            <!-- Annulaire -->
            <rect x="66" y="42" width="24" height="74" rx="12" transform="rotate(-6 66 42)" fill="url(#skin3d)"/>
            <rect x="71" y="47" width="9" height="32" rx="4.5" transform="rotate(-6 71 47)" fill="url(#specular)"/>

            <!-- Majeur -->
            <rect x="92" y="34" width="25" height="80" rx="12.5" transform="rotate(2 92 34)" fill="url(#skin3d)"/>
            <rect x="97" y="39" width="9" height="34" rx="4.5" transform="rotate(2 97 39)" fill="url(#specular)"/>

            <!-- Index -->
            <rect x="118" y="46" width="24" height="72" rx="12" transform="rotate(10 118 46)" fill="url(#skin3d)"/>
            <rect x="123" y="51" width="8" height="30" rx="4" transform="rotate(10 123 51)" fill="url(#specular)"/>

            <!-- Paume de la main -->
            <path d="M52 104 C50 86, 136 86, 138 106 L142 134 C144 162, 122 178, 96 178 C68 178, 52 160, 52 132 Z" fill="url(#skin3d)"/>

            <!-- Reflet doux sur la paume -->
            <ellipse cx="86" cy="122" rx="24" ry="16" transform="rotate(-15 86 122)" fill="url(#specular)" opacity="0.5"/>

            <!-- Pouce -->
            <rect x="132" y="96" width="24" height="54" rx="12" transform="rotate(36 132 96)" fill="url(#skin3d)"/>
            <rect x="135" y="101" width="8" height="22" rx="4" transform="rotate(36 135 101)" fill="url(#specular)"/>
            <!-- Ombre légère à la base du pouce -->
            <path d="M122 118 Q132 132 126 146" stroke="url(#fingerShadow)" stroke-width="5" stroke-linecap="round"/>
        </svg>
    </div>

    <h1>Hello World !</h1>
    <p>Application <strong>Laravel</strong> hébergée gratuitement sur <strong>Render</strong> (PHP {{ PHP_VERSION }}), sans base de données.</p>

    <div class="badge">
        <span class="dot"></span>
        En ligne sur Render
    </div>
</div>
</body>
</html>
