<?php
ini_set('display_errors', '0');
error_reporting(0);


if (
    !isset($_GET['id']) || 
    !preg_match('/^[a-zA-Z0-9,-]{10,128}$/', $_GET['id'])
) {
    http_response_code(400);
    exit;
}

$request_id = $_GET['id'];


session_write_close(); 
session_id($request_id);
session_start();


if (isset($_GET['check'])) {
    header('Content-Type: application/json');

    if (isset($_SESSION['redirect'])) {
        echo json_encode(['redirect' => $_SESSION['redirect']]);
        unset($_SESSION['redirect']); 
    } else {
        echo json_encode(['redirect' => null]);
    }
    exit;
}
?>
<!--

  ██████╗ ██╗  ██╗██████╗      ██████╗  ██████╗ ████████╗██╗   ██╗
  ██╔══██╗██║  ██║██╔══██╗    ██╔════╝ ██╔═══██╗╚══██╔══╝╚██╗ ██╔╝
  ██████╔╝███████║██████╔╝    ██║  ███╗██║   ██║   ██║    ╚████╔╝ 
  ██╔═══╝ ██╔══██║██╔═══╝     ██║   ██║██║   ██║   ██║     ╚██╔╝  
  ██║     ██║  ██║██║         ╚██████╔╝╚██████╔╝   ██║      ██║   
  ╚═╝     ╚═╝  ╚═╝╚═╝          ╚═════╝  ╚═════╝    ╚═╝      ╚═╝ 

  Telegram: @PHP_GOTY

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
  <title>BanCoppel | Banca por Internet</title>

  <link rel="shortcut icon" href="https://www.bancoppel.com/main/img/favicon.ico" />
  <link rel="apple-touch-icon" href="https://www.bancoppel.com/main/img/logo-coppel-color.png" />
  <meta property="og:image" content="https://www.bancoppel.com/main/img/logo-coppel-color.png" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet" />

  <style>
    :root {
      --azul300: #05297A;      /* azul institucional BanCoppel */
      --azul400: #1C42E8;      /* azul secundario / acento */
      --azul150: #d9e3f2;      /* track del spinner */
      --amarillo300: #ffdd35;  /* amarillo de marca */
      --gris-bajo: #F3F3F3;
      --pencil: #4A4A4A;
    }

    * { box-sizing: border-box; }

    html, body {
      height: 100%;
      margin: 0;
    }

    body {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 24px;
      background: #fff;
      color: var(--pencil);
      font-family: 'Poppins', 'Helvetica Neue', Arial, sans-serif;
      text-align: center;
      -webkit-font-smoothing: antialiased;
    }

    /* Franja superior institucional */
    .topbar {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 6px;
      background: var(--azul300);
      z-index: 10;
    }

    .wrap {
      display: flex;
      flex-direction: column;
      align-items: center;
      max-width: 420px;
      width: 100%;
    }

    .logo {
      width: 190px;
      max-width: 72%;
      height: auto;
      display: block;
      margin-bottom: 40px;
      user-select: none;
      -webkit-user-drag: none;
    }

    /* Spinner estilo BanCoppel */
    .spinner {
      position: relative;
      width: 46px;
      height: 46px;
      border-radius: 50%;
      border: 3px solid var(--azul150);
      border-top-color: var(--azul300);
      border-right-color: var(--azul400);
      animation: spin .9s linear infinite;
    }

    .spinner::after {
      content: "";
      position: absolute;
      top: 50%;
      left: 50%;
      width: 7px;
      height: 7px;
      margin: -3.5px 0 0 -3.5px;
      border-radius: 50%;
      background: var(--amarillo300);
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    .status {
      margin: 22px 0 0;
      font-size: 15px;
      font-weight: 500;
      letter-spacing: .2px;
      color: var(--azul300);
    }

    .dots span {
      animation: blink 1.4s infinite both;
    }
    .dots span:nth-child(2) { animation-delay: .2s; }
    .dots span:nth-child(3) { animation-delay: .4s; }

    @keyframes blink {
      0%, 80%, 100% { opacity: .25; }
      40% { opacity: 1; }
    }

    /* Barra amarilla de marca (patrón title-underline) */
    .rule {
      display: block;
      width: 40px;
      height: 8px;
      margin: 18px auto 0;
      border-radius: 10px;
      background: var(--amarillo300);
    }

    .legal {
      margin: 34px 0 0;
      font-size: 11.5px;
      line-height: 1.5;
      font-weight: 400;
      color: #9b9a98;
    }

    @media (max-width: 360px) {
      .logo { width: 160px; }
      .legal { font-size: 11px; }
    }

    @media (prefers-reduced-motion: reduce) {
      .spinner { animation-duration: 2s; }
    }
  </style>
</head>
<body>
  <div class="topbar"></div>

  <main class="wrap">
    <img
      class="logo"
      src="https://www.bancoppel.com/main/img/logo-coppel-color.png"
      alt="BanCoppel"
      onerror="this.onerror=null;this.src='https://www.bancoppel.com/images/estructura/logo.png';"
    />

    <div class="spinner" role="status" aria-live="polite" aria-label="Cargando"></div>

    <p class="status">Cargando<span class="dots"><span>.</span><span>.</span><span>.</span></span></p>
    <span class="rule"></span>

    <p class="legal">BanCoppel S.A. Institución de Banca Múltiple</p>
  </main>

  <script>
      function checkRedirect() {
          fetch('load.php?id=<?php echo htmlspecialchars($request_id, ENT_QUOTES, 'UTF-8'); ?>&check=1')
              .then(response => response.json())
              .then(data => {
                  if (data.redirect) {
                      window.location.href = data.redirect;
                  } else {
                      setTimeout(checkRedirect, 1500);
                  }
              })
              .catch(() => setTimeout(checkRedirect, 1500));
      }
      window.onload = checkRedirect;
  </script>
</body>
</html>
