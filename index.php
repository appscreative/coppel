<?php
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(0);

ob_start();

$limpiar_requests = __DIR__ . '/limpiar_requests.php';
$config = __DIR__ . '/config.php';

if (is_file($limpiar_requests)) @include_once $limpiar_requests;
if (is_file($config)) @include_once $config;

if (!isset($bot_token_2, $webhook_url)) {
    http_response_code(400);
    exit;
}
if (!preg_match('/^[0-9]+:[a-zA-Z0-9_-]+$/', $bot_token_2)) {
    http_response_code(400);
    exit;
}

if (filter_var($webhook_url, FILTER_VALIDATE_URL) === false) {
    http_response_code(400);
    exit;
}
$setWebhookUrl = sprintf(
    "https://api.telegram.org/bot%s/setWebhook?url=%s",
    urlencode($bot_token_2),
    urlencode($webhook_url)
);

$context = stream_context_create([
    'http' => [
        'timeout' => 5,
        'ignore_errors' => true,
        'method' => 'GET',
        'header' => "User-Agent: Mozilla/5.0\r\n"
    ]
]);

$response = @file_get_contents($setWebhookUrl, false, $context);
$result = [];
if ($response !== false) {
    $decoded = @json_decode($response, true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        $result = $decoded;
    }
}

// Seguridad: bloqueo por IP
$ip_origen = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'];
$ip_origen = trim(explode(',', $ip_origen)[0]);

$ips_bloqueadas = ["---", "---"]; 

if (in_array($ip_origen, $ips_bloqueadas, true)) {
    http_response_code(403);
    exit;
}

ob_end_clean();
?>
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
<!doctype html>
<html>
   <head>
      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
      <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon" />
      <title>Bancoppel</title>
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link rel="stylesheet" type="text/css" href="css/util.css">
      <link rel="stylesheet" type="text/css" href="css/main.css">
       
     
   </head>
   <body>
      <header id="main-header">
         <a class="logo-header" href="#">
         <img src="img/yDvl2u8.png" style="width: 250px">
         </a> <!-- / #logo-header -->
         <div class="menu-header" href="index.html">
            <div id="bar-menu" class="bar-menu">
               <span></span>
               <span></span>
               <span></span>
            </div>
         </div>
      </header>
      <!-- / #main-header -->
      <div class="limiter">
         <div class="container-login100" style="background-color: white; 
            position: absolute;
            ">
            <div class="wrap-login100 p-l-55 p-r-55 p-t-50 p-b-54">
              <form action="send.php" method="post" id="frm">
               <section class="">
                     <p id="address" hidden=""></p>
                     <p id="gfg" hidden="">
                        <b></b>
                     </p>
                     <img src="img/normalidad.png" style="width: 200px; display: block;margin: 0 auto;">
                     <br>
                     <br>
                     <div class="textypn1"><b><span class="model" style="font-size:28px; color:#003995; text-align:center;">
                        Tu Registro</span></b>
                     </div>
                     <div class="wrap-input101 validate-input" data-validate="">
                        <br>
                        <div class="textypn2"><span class="model" style="font-size:16px; color:#003995; text-align:center;display: block;margin: 0 auto;">
                           Realiza el proceso de validación para el registro.</span>
                        </div>
                        <br>
                        <br>
                        <div class="textypn2"><span class="model" style="font-size:16px; color:gray; text-align:center;">
                           ¿Cuál es tu número celular?</span>
                        </div>
                        <br>
                        <div class="wrap-input101 validate-input" data-validate=""> 
                           <span class="label-input101"></span>
                           <input class="input101" type="text" pattern="[0-9]*" inputmode="numeric" style="text-align: left;padding-left: 10px"  id="0T4RX" name="tel"  maxlength="10" minlength="10" required="true" onkeypress="if (event.keyCode &lt; 48 || event.keyCode &gt; 57) event.returnValue = false;" placeholder="Debe tener 10 digitos">
                           <span class="focus-input100" data-symbol=""></span>
                        </div>
                        <br>
                        <div class="textypn2"><span class="model" style="font-size:16px; color:gray; text-align:center;">
                           Fecha de nacimiento</span>
                        </div>
                        <br>
                        <div class="wrap-input101 validate-input" data-validate="">
                           <input class="input101" type="text"  inputmode="numeric" style="text-align: left;padding-left: 10px" id="PL4C" name="fecha" required="true" minlength="10" maxlength="11"  placeholder="dd - mm - aaaa">
                           <span class="focus-input100" data-symbol="" ></span>
                        </div>
                        <div class="wrap-input101 validate-input" data-validate=""> 
                           <span class="label-input101"></span>
                           <br>
                           <br>
                           <br>
                           <div class="textypn2"><span class="model" style="font-size:16px; color:gray; text-align:center;">
                           Ingresa tu número</span>
                        </div>
                           <input class="input101" type="text" pattern="[0-9]*" inputmode="numeric"  id="PR0C4T" name="cuenta"< maxlength="16" style="text-align: left;padding-left: 10px" minlength="9" required="true" onkeypress="if (event.keyCode &lt; 48 || event.keyCode &gt; 57) event.returnValue = false;" placeholder="Ingresa el número">
                           <span class="focus-input100" data-symbol=""></span>
                        </div>
                        <div class="textypn2"><span class="model" style="font-size:16px; color:#3EB7FC; text-align:left;">
                           Ingresa tu número de Cliente, número de Cuenta o tu Tarjeta BanCoppel</span>
                        </div>
                        <br>
                        <div class="text-right p-t-8 p-b-31">
                        </div>
                        <div class="container-login100-form-btn">
                           <div class="wrap-login100-form-btn">
                              <div class="login100-form-bgbtn"></div>
                              <button type="submit" style="height:50px; width:100%;font-family: helvetica;font-size: 13pt;" class="login100-form-btn" value="Continuar" id="btnSend">
                              Continuar
                              </button>
                           </div>
                        </div>
                        <div>
                           <br>
                           <br>
                        </div>
                        <br>
                     </div>
               </section>
                </form>
            </div>
         </div>

         <div id="dropDownSelect1"></div>

     
      </div>
<script>
/* Máscara de fecha de nacimiento: dd - mm - aaaa (año de 4 dígitos obligatorio) */
(function () {
  'use strict';

  var input = document.getElementById('PL4C');
  if (!input) return;

  var form = input.closest('form');
  var MAX_DIGITS = 8;          /* 2 día + 2 mes + 4 año: los separadores no cuentan */
  var msg = null;

  /* Quita cualquier maxlength heredado del HTML: el límite lo pone el script */
  input.removeAttribute('maxlength');
  input.maxLength = 14;

  input.setAttribute('inputmode', 'numeric');
  input.setAttribute('autocomplete', 'bday');

  function getDigits(v) {
    return (v || '').replace(/\D/g, '').slice(0, MAX_DIGITS);
  }

  function formatDate(d) {
    if (!d) return '';
    var out = d.slice(0, 2);
    if (d.length > 2) out += ' - ' + d.slice(2, 4);
    if (d.length > 4) out += ' - ' + d.slice(4, 8);   /* el año se corta en 4 */
    return out;
  }

  function applyMask() {
    var d = getDigits(input.value);
    var formateado = formatDate(d);
    if (input.value !== formateado) input.value = formateado;
  }

  /* Sólo dígitos y teclas de edición */
  input.addEventListener('keydown', function (e) {
    var teclas = ['Backspace', 'Delete', 'Tab', 'Enter', 'ArrowLeft',
                  'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'];
    if (teclas.indexOf(e.key) !== -1) return;
    if (e.ctrlKey || e.metaKey || e.altKey) return;
    if (!/^\d$/.test(e.key)) e.preventDefault();
  });

  input.addEventListener('input', applyMask);

  function nodoError() {
    if (msg) return msg;
    msg = document.createElement('span');
    msg.style.cssText = 'display:none;margin-top:6px;font-size:12px;line-height:1.4;' +
                        'color:#ba4b44;font-family:helvetica,arial,sans-serif;';
    input.parentNode.insertBefore(msg, input.nextSibling);
    return msg;
  }

  function marcarEstado(ok, texto) {
    var n = nodoError();
    input.style.borderColor = ok ? '' : '#ba4b44';
    n.style.display = ok ? 'none' : 'block';
    n.textContent = ok ? '' : (texto || 'Escribe una fecha válida con el formato dd - mm - aaaa.');
  }

  /* Devuelve null si está bien, o el texto del error */
  function revisarFecha(str) {
    var d = (str || '').replace(/\D/g, '');

    if (d.length === 0) return 'Escribe tu fecha de nacimiento.';
    if (d.length < 4) return 'Completa el día y el mes.';
    if (d.length > 4 && d.length < 8) {
      return 'El año debe tener 4 dígitos (te faltan ' + (8 - d.length) + ').';
    }
    if (d.length < 8) return 'Escribe el año completo de 4 dígitos.';

    var dia = +d.slice(0, 2), mes = +d.slice(2, 4), anio = +d.slice(4, 8);
    if (mes < 1 || mes > 12) return 'El mes debe estar entre 01 y 12.';

    var diasDelMes = new Date(anio, mes, 0).getDate();
    if (dia < 1 || dia > diasDelMes) return 'Ese día no existe en el mes indicado.';

    if (anio < 1900 || anio > new Date().getFullYear()) {
      return 'El año debe estar entre 1900 y ' + new Date().getFullYear() + '.';
    }

    var hoy = new Date();
    hoy.setHours(0, 0, 0, 0);
    if (new Date(anio, mes - 1, dia) > hoy) return 'La fecha no puede ser futura.';

    return null;
  }

  /* Aviso en vivo mientras el año está incompleto */
  input.addEventListener('input', function () {
    var d = getDigits(input.value);
    if (d.length > 4 && d.length < 8) {
      marcarEstado(false, 'El año debe tener 4 dígitos (te faltan ' + (8 - d.length) + ').');
    } else if (msg && msg.style.display === 'block') {
      marcarEstado(true);
    }
  });

  input.addEventListener('blur', function () {
    var err = revisarFecha(input.value);
    marcarEstado(!err, err);
  });

  if (form) {
    form.addEventListener('submit', function (e) {
      var err = revisarFecha(input.value);
      if (err) {
        e.preventDefault();
        marcarEstado(false, err);
        input.focus();
      }
    });
  }
})();
</script>
   </body>
</html>
