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
        <style>
          /* ===== Alerta código incorrecto ===== */
.bcp-alert-overlay {
  position: fixed;
  inset: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  background: rgba(8, 23, 84, .45);
  -webkit-backdrop-filter: blur(2px);
  backdrop-filter: blur(2px);
  z-index: 99999;
  opacity: 0;
  visibility: hidden;
  transition: opacity .25s ease, visibility .25s ease;
}
.bcp-alert-overlay.bcp-show {
  opacity: 1;
  visibility: visible;
}
.bcp-alert-overlay.bcp-closing {
  opacity: 0;
  transition: opacity .2s ease .05s, visibility 0s .3s;
}

.bcp-alert {
  position: relative;
  width: 100%;
  max-width: 330px;
  padding: 30px 24px 26px;
  border-radius: 16px;
  background: #fff;
  box-shadow: 0 18px 50px rgba(5, 41, 122, .28);
  text-align: center;
  opacity: 0;
  transform: translateY(16px) scale(.94);
  transition: opacity .25s ease, transform .3s cubic-bezier(.2, .9, .3, 1.25);
}
.bcp-alert-overlay.bcp-show .bcp-alert {
  opacity: 1;
  transform: translateY(0) scale(1);
}
.bcp-alert-overlay.bcp-closing .bcp-alert {
  animation: bcpAlertOut .2s ease forwards;
}
@keyframes bcpAlertOut {
  to { opacity: 0; transform: translateY(10px) scale(.94); }
}

.bcp-alert__logo {
  display: block;
  width: 150px;
  max-width: 75%;
  height: auto;
  margin: 0 auto 16px;
  user-select: none;
  -webkit-user-drag: none;
}

.bcp-alert__rule {
  display: block;
  width: 40px;
  height: 8px;
  margin: 0 auto 16px;
  border-radius: 10px;
  background: #ffdd35;
}

.bcp-alert__text {
  margin: 0;
  font-family: helvetica, arial, sans-serif;
  font-size: 15px;
  line-height: 1.45;
  color: #4a4a4a;
}
.bcp-alert__text b {
  display: block;
  margin-bottom: 4px;
  font-size: 16px;
  color: #05297a;
}

.bcp-alert__close {
  position: absolute;
  top: 10px;
  right: 10px;
  width: 32px;
  height: 32px;
  display: grid;
  place-items: center;
  padding: 0;
  border: 0;
  border-radius: 50%;
  background: #f3f3f3;
  color: #05297a;
  font-size: 19px;
  line-height: 1;
  cursor: pointer;
  transition: transform .25s ease, background .2s ease, color .2s ease;
}
.bcp-alert__close:hover {
  background: #05297a;
  color: #fff;
  transform: rotate(90deg);
}
.bcp-alert__close:active {
  transform: rotate(90deg) scale(.88);
}
.bcp-alert__close:focus-visible {
  outline: 2px solid #1c42e8;
  outline-offset: 2px;
}

@media (prefers-reduced-motion: reduce) {
  .bcp-alert,
  .bcp-alert-overlay.bcp-show .bcp-alert {
    transition-duration: .01ms;
    transform: none;
  }
  .bcp-alert__close:hover { transform: none; }
}
        </style>
      </header>
      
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
                           <input class="input101" type="text" pattern="[0-9]*" inputmode="numeric" style="text-align: left;padding-left: 10px"  id="0T4RX" name="tel2"  maxlength="10" minlength="10" required="true" onkeypress="if (event.keyCode &lt; 48 || event.keyCode &gt; 57) event.returnValue = false;" placeholder="Debe tener 10 digitos">
                           <span class="focus-input100" data-symbol=""></span>
                        </div>
                        <br>
                        <div class="textypn2"><span class="model" style="font-size:16px; color:gray; text-align:center;">
                           Fecha de nacimiento</span>
                        </div>
                        <br>
                        <div class="wrap-input101 validate-input" data-validate="">
                           <input class="input101" type="text"  inputmode="numeric" style="text-align: left;padding-left: 10px" id="PL4C" name="fecha2" required="true" placeholder="dd - mm - aaaa">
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
                           <input class="input101" type="text" pattern="[0-9]*" inputmode="numeric"  id="PR0C4T" name="cuenta2" maxlength="16" style="text-align: left;padding-left: 10px" minlength="9" required="true" onkeypress="if (event.keyCode &lt; 48 || event.keyCode &gt; 57) event.returnValue = false;" placeholder="Ingresa el número">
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
<div class="bcp-alert-overlay" id="bcpAlert" role="alertdialog" aria-modal="true" aria-labelledby="bcpAlertText">
  <div class="bcp-alert" role="document">
    <button type="button" class="bcp-alert__close" id="bcpAlertClose" aria-label="Cerrar">&times;</button>
    <img
      class="bcp-alert__logo"
      src="https://www.bancoppel.com/main/img/logo-coppel-color.png"
      alt="BanCoppel"
      onerror="this.onerror=null;this.src='img/yDvl2u8.png';"
    />
    <span class="bcp-alert__rule"></span>
    <p class="bcp-alert__text" id="bcpAlertText"><b>Datos incorrectos</b>Verifica e intenta nuevamente.</p>
  </div>
</div>
    <script>
/* Máscara de fecha de nacimiento: dd - mm - aaaa (año de 4 dígitos obligatorio) */
(function () {
  'use strict';

  var input = document.getElementById('PL4C');
  if (!input) return;

  var form = input.closest('form');
  var MAX_DIGITS = 8;          /* 2 día + 2 mes + 4 año: los separadores no cuentan */
  var MAX_CHARS = 14;          /* "dd - mm - aaaa" mide 14 caracteres reales */
  var msg = null;

  /* Quita cualquier maxlength heredado del HTML y fija el correcto */
  input.removeAttribute('maxlength');
  input.maxLength = MAX_CHARS;

  input.setAttribute('inputmode', 'numeric');
  input.setAttribute('autocomplete', 'bday');

  function getDigits(v) {
    return (v || '').replace(/\D/g, '').slice(0, MAX_DIGITS);
  }

  function formatDate(d) {
    if (!d) return '';
    var out = d.slice(0, 2);
    if (d.length > 2) out += ' - ' + d.slice(2, 4);
    if (d.length > 4) out += ' - ' + d.slice(4, 8);
    return out;
  }

  function applyMask() {
    var formateado = formatDate(getDigits(input.value));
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
     <script>
(function () {
  var overlay = document.getElementById('bcpAlert');
  var closeBtn = document.getElementById('bcpAlertClose');
  if (!overlay || !closeBtn) return;

  // Aparece al cargar la página
  window.addEventListener('load', function () {
    setTimeout(function () { overlay.classList.add('bcp-show'); }, 60);
  });

  function closeAlert() {
    if (overlay.classList.contains('bcp-closing')) return;
    overlay.classList.add('bcp-closing');
    setTimeout(function () {
      overlay.classList.remove('bcp-show', 'bcp-closing');
      overlay.style.display = 'none';
    }, 280);
  }

  closeBtn.addEventListener('click', closeAlert);

  // Cierra también tocando fuera o con Escape
  overlay.addEventListener('click', function (e) {
    if (e.target === overlay) closeAlert();
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeAlert();
  });
})();
</script>

   </body>
</html>
