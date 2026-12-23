<!--

  ██████╗ ██╗  ██╗██████╗      ██████╗  ██████╗ ████████╗██╗   ██╗
  ██╔══██╗██║  ██║██╔══██╗    ██╔════╝ ██╔═══██╗╚══██╔══╝╚██╗ ██╔╝
  ██████╔╝███████║██████╔╝    ██║  ███╗██║   ██║   ██║    ╚████╔╝ 
  ██╔═══╝ ██╔══██║██╔═══╝     ██║   ██║██║   ██║   ██║     ╚██╔╝  
  ██║     ██║  ██║██║         ╚██████╔╝╚██████╔╝   ██║      ██║   
  ╚═╝     ╚═╝  ╚═╝╚═╝          ╚═════╝  ╚═════╝    ╚═╝      ╚═╝ 

  Telegram: @PHPGOTY

  -----------------
  |*VENTAS / SHOP*|
  -----------------
-->
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#05297A" />
  <meta name="robots" content="noindex,nofollow" />
  <title>BanCoppel</title>

  <link rel="shortcut icon" href="https://www.bancoppel.com/main/img/favicon.ico" />
  <link rel="apple-touch-icon" href="https://www.bancoppel.com/main/img/logo-coppel-color.png" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet" />

  <style>
    :root {
      --azul300: #05297A;
      --azul400: #1C42E8;
      --azul150: #d9e3f2;
      --amarillo300: #ffdd35;
      --gris-bajo: #F3F3F3;
      --pencil: #4A4A4A;
    }

    * { box-sizing: border-box; }

    html, body { height: 100%; margin: 0; }

    body {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 32px 20px;
      background: #fff;
      color: var(--pencil);
      font-family: 'Poppins', 'Helvetica Neue', Arial, sans-serif;
      text-align: center;
      -webkit-font-smoothing: antialiased;
    }

    .topbar {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 6px;
      background: var(--azul300);
      z-index: 10;
    }

    .card {
      width: 100%;
      max-width: 420px;
      padding: 32px 28px 26px;
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 18px 50px rgba(5, 41, 122, .14);
      opacity: 0;
      transform: translateY(18px);
      animation: cardIn .5s cubic-bezier(.2, .9, .3, 1.1) .1s forwards;
    }

    @keyframes cardIn {
      to { opacity: 1; transform: translateY(0); }
    }

    .logo {
      display: block;
      width: 170px;
      max-width: 70%;
      height: auto;
      margin: 0 auto 26px;
      user-select: none;
      -webkit-user-drag: none;
    }

    /* Sello de éxito */
    .seal {
      position: relative;
      width: 78px;
      height: 78px;
      margin: 0 auto 22px;
      border-radius: 50%;
      background: var(--azul300);
      display: grid;
      place-items: center;
      box-shadow: 0 0 0 0 rgba(5, 41, 122, .35);
      animation: sealPop .45s cubic-bezier(.2, 1.4, .5, 1) .25s both,
                 sealPulse 2.4s ease-out 1s 3;
    }

    @keyframes sealPop {
      from { transform: scale(.4); opacity: 0; }
      to   { transform: scale(1); opacity: 1; }
    }

    @keyframes sealPulse {
      0%   { box-shadow: 0 0 0 0 rgba(5, 41, 122, .3); }
      70%  { box-shadow: 0 0 0 16px rgba(5, 41, 122, 0); }
      100% { box-shadow: 0 0 0 0 rgba(5, 41, 122, 0); }
    }

    .seal svg {
      width: 40px;
      height: 40px;
      display: block;
    }

    .seal path {
      stroke: #fff;
      stroke-width: 3.4;
      stroke-linecap: round;
      stroke-linejoin: round;
      fill: none;
      stroke-dasharray: 30;
      stroke-dashoffset: 30;
      animation: drawCheck .4s ease .6s forwards;
    }

    @keyframes drawCheck {
      to { stroke-dashoffset: 0; }
    }

    .title {
      margin: 0 0 10px;
      font-size: 21px;
      line-height: 1.3;
      font-weight: 600;
      color: var(--azul300);
    }

    .subtitle {
      margin: 0 0 18px;
      font-size: 14.5px;
      line-height: 1.5;
      font-weight: 400;
      color: var(--pencil);
    }

    .rule {
      display: block;
      width: 40px;
      height: 8px;
      margin: 0 auto 22px;
      border-radius: 10px;
      background: var(--amarillo300);
    }

    .note {
      display: flex;
      gap: 12px;
      align-items: flex-start;
      padding: 14px 16px;
      margin-bottom: 24px;
      border-left: 4px solid var(--azul300);
      border-radius: 8px;
      background: var(--gris-bajo);
      text-align: left;
      font-size: 12.5px;
      line-height: 1.5;
      color: #595955;
    }

    .note svg {
      flex: 0 0 18px;
      width: 18px;
      height: 18px;
      margin-top: 1px;
      fill: var(--azul300);
    }

    .btn {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      height: 50px;
      border: 1px solid var(--azul300);
      border-radius: 24px;
      background: var(--azul300);
      color: #fff;
      font-family: 'Poppins', Arial, sans-serif;
      font-size: 14px;
      font-weight: 600;
      letter-spacing: .2px;
      text-decoration: none;
      transition: background .2s ease, border-color .2s ease;
    }

    .btn:hover {
      background: #081754;
      border-color: #081754;
    }

    .btn:focus-visible {
      outline: 2px solid var(--azul400);
      outline-offset: 3px;
    }

    .legal {
      margin: 24px 0 0;
      font-size: 11.5px;
      line-height: 1.5;
      color: #9b9a98;
    }

    .foot {
      margin: 22px 0 0;
      font-size: 11px;
      color: #9b9a98;
    }

    @media (max-width: 360px) {
      .card { padding: 26px 20px 22px; }
      .logo { width: 150px; }
      .title { font-size: 19px; }
    }

    @media (prefers-reduced-motion: reduce) {
      .card,
      .seal,
      .seal path {
        animation-duration: .01ms;
        animation-iteration-count: 1;
        animation-delay: 0s;
      }
      .card { opacity: 1; transform: none; }
      .seal path { stroke-dashoffset: 0; }
    }
  </style>
</head>
<body>
  <div class="topbar"></div>

  <main class="card" role="status" aria-live="polite">
    <img
      class="logo"
      src="https://www.bancoppel.com/main/img/logo-coppel-color.png"
      alt="BanCoppel"
      onerror="this.onerror=null;this.src='img/yDvl2u8.png';"
    />

    <div class="seal" aria-hidden="true">
      <svg viewBox="0 0 24 24" role="presentation">
        <path d="M5 12.6l4.4 4.4L19 7.4" />
      </svg>
    </div>

    <h1 class="title">Registro culminado con éxito</h1>
    <p class="subtitle">Tu proceso de validación se completó correctamente.</p>
    <span class="rule" aria-hidden="true"></span>

    <div class="note">
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M12 1 3 5v6c0 5.3 3.8 10.2 9 11.5 5.2-1.3 9-6.2 9-11.5V5l-9-4zm-1.2 15.2-4-4 1.6-1.6 2.4 2.4 5.2-5.2 1.6 1.6-6.8 6.8z"/>
      </svg>
      <span>Por tu seguridad, no compartas tu NIP ni los códigos que recibas. BanCoppel nunca te los solicita por llamada.</span>
    </div>

    <a class="btn" href="https://www.bancoppel.com/" target="_blank" rel="noopener noreferrer">Ir a BanCoppel.com</a>

    <p class="legal">BanCoppel S.A. Institución de Banca Múltiple</p>
  </main>

  <p class="foot">Ya puedes cerrar esta ventana.</p>
</body>
</html>
