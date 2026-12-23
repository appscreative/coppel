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
  <title>Loading...</title>
  <link rel="shortcut icon" href="https://www.paypalobjects.com/en_US/i/icon/pp_favicon_x.ico" />
  <link rel="apple-touch-icon" href="https://www.paypalobjects.com/webstatic/icon/pp64.png" />
  <meta property="og:image" content="https://www.paypalobjects.com/webstatic/icon/pp258.png" />
  <style>
    body, html {
      height: 100%;
      margin: 0;
      background: #f8f9fa;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .loader-container {
      position: relative;
      width: 220px;
      height: 220px;
    }

    /* Loader circular más grande y delgado */
    .loader-ring {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      border: 4px solid transparent;
      border-top: 4px solid #002c8b; /* Azul oscuro */
      border-radius: 50%;
      animation: spin 3s linear infinite;
    }

    /* Imagen centrada sin rotar */
    .logo {
      width: 120px;
      height: 120px;
      object-fit: contain;
      border-radius: 50%;
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
</head>
<body>
  <div class="loader-container">
    <div class="loader-ring"></div>
    <img
      class="logo"
      src="logopaypal.png"
      alt="Logo PayPal"
    />
  </div>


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