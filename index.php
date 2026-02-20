<?php 
    require_once(__DIR__ .'/Controlador/AnadirPedido.php');
    require_once(__DIR__ . '/Controlador/MostrarDatos.php'); 
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <link href="https://fonts.googleapis.com/css?family=Raleway:100,300,400,500,700,900"  rel="stylesheet" />
    <title>Zona TEC</title>
    <link rel="icon" type="image/ico" href="assets/images/logo.ico"/>
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.css" />
    <link rel="stylesheet" href="assets/css/styles.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  </head>

  <body>
    
<div id="preloader">
      <div class="jumper">
        <div></div>
        <div></div>
        <div></div>
      </div>
    </div>
    

    <!-- Header  -->
    <header class="header-area header-sticky">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <nav class="main-nav">
              <a href="#" class="logo">
                <img src="assets/images/logo.png" alt="Zona TEC" />
              </a>
              <ul class="nav">
                <li><a href="#welcome" class="active">Inicio</a></li>
                <li><a href="#features">Nosotros</a></li>
                <li><a href="#work-process">Procesos</a></li>
                <li><a href="#testimonials">Testimonios</a></li>
                <li><a href="#pricing-plans">Planes</a></li>
                <li><a href="#blog">Formas De Pago</a></li>
                <li><a href="#contact-us">Contactos</a></li>
              </ul>
              <a class="menu-trigger">
                <span>Menu</span>
              </a>
            </nav>
          </div>
        </div>
      </div>
    </header>

    <!-- Banner -->
    <div class="welcome-area" id="welcome">
      <div class="header-text">
        <div class="container">
          <div class="row">
            <div
              class="offset-xl-3 col-xl-6 offset-lg-2 col-lg-8 col-md-12 col-sm-12">
              <h1>Tu conexión a Internet de alta velocidad en <br> <i><strong>Sullana, Piura</strong></i></h1>
              <p>Tu puerta de entrada al mundo de la velocidad y confiabilidad en Internet. Con Zona TEC, disfrutarás de la mejor conexión por fibra óptica en Sullana, Piura, para que puedas explorar, trabajar y conectarte sin límites.</p>
              <a href="#pricing-plans" class="main-button-slider">Ver Planes</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Inicio DIv -->
    <section class="section home-feature">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="row">
              <div class="col-lg-4 col-md-6 col-sm-6 col-12" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.2s">
                <div class="features-small-item">
                  <div class="icon">
                    <i><img src="assets/images/featured-item-01.png"/></i>
                  </div>
                  <h5 class="features-title">Velocidad Simétrica</h5>
                  <p>Sube y baja lo que quieras a la misma velocidad.</p>
                </div>
              </div>
              <div class="col-lg-4 col-md-6 col-sm-6 col-12" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.4s">
                <div class="features-small-item">
                  <div class="icon">
                    <i><img src="assets/images/featured-item-01.png"/></i>
                  </div>
                  <h5 class="features-title">Múltiples conexiones</h5>
                  <p>Conecta a toda tu familia y todos los equipos a la vez.</p>
                </div>
              </div>
              <div class="col-lg-4 col-md-6 col-sm-6 col-12" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.6s">
                <div class="features-small-item">
                  <div class="icon">
                    <i><img src="assets/images/featured-item-01.png"/></i>
                  </div>
                  <h5 class="features-title">Atención Al Cliente</h5>
                  <p>Comprometidos a brindar una atencion de calidad a todos nuestros clientes.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Nosotros -->
    <section class="section padding-top-70 padding-bottom-0" id="features">
      <div class="container">
        <div class="row">
          <div class="col-lg-5 col-md-12 col-sm-12 align-self-center" data-scroll-reveal="enter left move 30px over 0.6s after 0.4s">
            <img src="assets/images/left-image.png" class="rounded img-fluid d-block mx-auto" alt="App"/>
          </div>
          <div class="col-lg-1"></div>
          <div class="col-lg-6 col-md-12 col-sm-12 align-self-center mobile-top-fix">
            <div class="left-heading">
              <h2 class="section-title">¿Quienes Somos Nosotros?</h2>
            </div>
            <div class="left-text">
              <p>Somos peruanos, llevando a tu casa un servicio de Internet que te sorprenderá para que lo uses trabajando, estudiando y entreteniéndote
                con tu familia. <br> Llegamos para ser ese cambio que tú y las personas esperaban, para conectarte con los que más amas,
                conectar a los hogares y negocios con un servicio accesible.</p>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-12">
            <div class="hr"></div>
          </div>
        </div>
      </div>
    </section>



    <!-- Procesos -->
    <section class="mini" id="work-process">
      <div class="mini-content">
        <div class="container">
          <div class="row">
            <div class="offset-lg-3 col-lg-6">
              <div class="info">
                <h1>Proceso de Instalación</h1>
                <p>
                Conectar a internet en tu hogar es un proceso sencillo. Solo necesitas seguir estos pasos :
                </p>
              </div>
            </div>
          </div>

          <!-- ***** Mini Box Start ***** -->
          <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-5 col-5">
              <a href="#" class="mini-box">
                <i
                  ><img src="assets/images/work-process-item-01.png" alt=""
                /></i>
                <strong>Realiza un Pedido</strong>
                <span>Envía tus datos a través de nuestra pagina web o contáctanos a través de nuestro WhatsApp</span>
              </a>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-6">
              <a href="#" class="mini-box">
                <i
                  ><img src="assets/images/work-process-item-01.png" alt=""
                /></i>
                <strong>Programa la Instalación</strong>
                <span>Recibirás una llamada por parte de área de ventas de ZonaTEC confirmando tu pedido. Asegúrate de que alguien esté disponible en casa durante el horario acordado.</span>
              </a>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-6">
              <a href="#" class="mini-box">
                <i
                  ><img src="assets/images/work-process-item-01.png" alt=""
                /></i>
                <strong>Instalación de Equipos:</strong>
                <span>El técnico de ZonaTEC llegará con el equipo necesario. Esto puede incluir un módem, un router u otros dispositivos. El técnico conectará los equipos y realizará las configuraciones necesarias.</span>
              </a>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-6">
              <a href="#" class="mini-box">
                <i
                  ><img src="assets/images/work-process-item-01.png" alt=""
                /></i>
                <strong>Conéctate y disfruta al máximo.</strong>
                <span>Una vez realizado la instalación conecta tus dispositivos y disfruta de la velocidad de ZonaTEC.</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Servicios -->
    <section class="section" id="testimonials">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="center-heading">
              <h2 class="section-title">Testimonios</h2>
            </div>
          </div>
          <div class="offset-lg-3 col-lg-6">
            <div class="center-text">
              <p>Ofrecemos Internet FTTH, lo que te permite navegar a altas velocidades,
                realizar descargas ilimitadas y tener múltiples dispositivos conectados en tu hogar.</p>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="team-item">
              <div class="team-content">
                <i><img src="assets/images/testimonial-icon.png" alt="" /></i>
                <p>
                "Desde que cambiamos a ZonaTEC FTTH, la velocidad de Internet en casa ha sido simplemente asombrosa. ¡Navegar por la web es instantáneo y las descargas son rápidas como nunca antes! Definitivamente, una experiencia de navegación de primera clase."
                </p>
                <div class="user-image">
                  <img src="assets/images/f1.jpeg" alt="" />
                </div>
                <div class="team-info">
                  <h3 class="user-name">José Miguel</h3>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="team-item">
              <div class="team-content">
                <i><img src="assets/images/testimonial-icon.png" alt="" /></i>
                <p>
                "Lo que más me gusta de ZonaTEC es que las descargas son realmente ilimitadas. Antes solía preocuparme por agotar mis datos, pero con esta conexión, puedo descargar todo lo que necesito sin restricciones. ¡Una verdadera libertad en línea!"
                </p>
                <div class="user-image">
                  <img src="assets/images/f2.jpeg" alt="" />
                </div>
                <div class="team-info">
                  <h3 class="user-name">Ulvia Paucar</h3>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="team-item">
              <div class="team-content">
                <i><img src="assets/images/testimonial-icon.png" alt="" /></i>
                <p>
                "Quiero destacar el excelente servicio al cliente de ZonaTEC. Cuando tuvimos algunas preguntas sobre la instalación, el equipo de soporte fue increíblemente útil y amable. ¡Definitivamente se preocupan por sus clientes!"
                </p>
                <div class="user-image">
                  <img src="assets/images/f3.jpeg" alt="" />
                </div>
                <div class="team-info">
                  <h3 class="user-name">Marcielo Veliz</h3>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Precio Planes -->
    <section class="section colored" id="pricing-plans">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="center-heading">
              <h2 class="section-title">Planes</h2>
            </div>
          </div>
          <div class="offset-lg-3 col-lg-6">
            <div class="center-text">
              <p>Estos son los planes que ofrece la empresa para todo tipo de cartera y necesidades de nuestros clientes</p>
            </div>
          </div>
        </div>
        
        <div class="row">
          <?php
                        $DatosPlan = new MostarDatos();
                        // Listar los planes
                        $planes = $DatosPlan->listarPlanes(); 
                        $active = true;
                        foreach ($planes as $plan) {
                            $megas = $plan['megas'];
                            $precio = $plan['precio'];
                            $activeClass = $active ? 'active' : '';
        ?>

          <div class="col-lg-3 col-md-6 col-sm-12" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.2s">
            <div class="pricing-item">
              <div class="pricing-body">
                <div class="price-wrapper">
                  <span class="currency">S/.</span>
                  <span class="price"><?php echo $precio ?></span>
                  <span class="period">Mensual</span>
                </div>
                <ul class="list">
                  <li class="active"><?php echo $megas ?> mbps de Descarga</li>
                  <li class="active"><?php echo $megas ?> mbps de Subida</li>
                  
                </ul>
              </div>
              <div class="pricing-footer">
                <a href="#nombres" class="main-button">Pidelo Ya</a>
              </div>
            </div>
          </div>
          <?php
        }
        ?>

          
      </div>
    </section>

    <!-- Estaticas -->
    <section class="counter">
      <div class="content">
        <div class="container">
          <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-12">
              <div class="count-item decoration-bottom">
               
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
              <div class="count-item decoration-top">
                <strong>147</strong>
                <span>Clientes Satisfechos </span>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
              <div class="count-item decoration-bottom">
              <strong>8</strong>
                <span>Zonas de Sullana</span>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
              <div class="count-item">
                
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Formas De Pago -->
    <section class="section" id="blog">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="center-heading">
              <h2 class="section-title">Formas De Pago</h2>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="blog-post-thumb">
              <div class="img">
                <img src="assets/images/yape.png" alt="Yape" />
              </div>
              <div class="blog-content">
                <h3><a href="#">YAPE (BCP)</a></h3>
                <div class="text">
                  El BCP cuenta con más de 7,100 agentes a nivel nacional, en los que podrás realizar el pago de tu
                  recibo INGDISSER o a través de la billetera digital (YAPE).
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="blog-post-thumb">
              <div class="img">
                <img src="assets/images/plin.png" alt="" />
              </div>
              <div class="blog-content">
                <h3>
                  <a href="#">PLIN</a>
                </h3>
                <div class="text">
                  Puede realizar su pago a través de una transferencia bancaria o a través de la billetera
                  digital(PLIN).<br/>
                  
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="blog-post-thumb">
              <div class="img">
                <img src="assets/images/blog-item-03.png" alt="" />
              </div>
              <div class="blog-content">
                <h3>
                  <a href="#">BIM</a>
                </h3>
                <div class="text">
                  Puede realizar su pago a través de una transferencia bancaria o a través de la billetera
                  digital
                  (BIM).
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Contactos -->
    <section class="section colored" id="contact-us">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="center-heading">
              <h2 class="section-title">Pidelo Ahora o Contáctanos</h2>
            </div>
          </div>
          <div class="offset-lg-3 col-lg-6">
            <div class="center-text">
              <p>Puedes ingresar tus datos para posteriormente contactarte o cotactarnos directamente por nuestros medios de comunicacion.</p>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-4 col-md-6 col-sm-12">
            <h5 class="margin-bottom-30">Estamos para ti:</h5>
            <div class="contact-text">
              <p>Visitanos en: Villa la Paz Calle 3 Mz E Lt44</p>
              <p>Trabajamos de 08:00 a.m a 08:00 p.m</p>
              <p>Teléfono: +51 928878550 / +51 970723357</p>
            </div>
          </div>
          
          <div class="col-lg-8 col-md-6 col-sm-12">
            <div class="contact-form">
              <form  method="post" class="needs-validation" novalidate>
                <div class="row">
                  <div class="col-lg-6 col-md-12 col-sm-12">
                    <fieldset>
                      <input name="nombre" type="text" class="form-control" id="nombres" placeholder="Nombre" required=""/>
                      <div class="invalid-feedback">
                         Por favor, ingresa tu nombre.
                      </div>
                    </fieldset>
                    <fieldset>
                      <select name="documento" class="form-control" id="documento" required>
                           <option value="">--Seleccionar Documento--</option>
                           <!-- Aquí conservamos la lógica PHP para generar las opciones -->
                           <?php
                           $DatosDocumento = new MostarDatos();
                           $Documento = $DatosDocumento->listarDocumento();
                           foreach ($Documento as $tipo) {
                               echo "<option value='".$tipo['id']."'>".$tipo['documento']."</option>";
                           }
                           ?>
                      </select>
                      <div class="invalid-feedback">
                      Por favor, selecciona un documento.
                      </div>
                    </fieldset>
                    <br>
                    <br>
                    <fieldset>
                      <select name="zona" class="form-control" id="zona" required>
                            <option value="">--Seleccionar Zona--</option>
                            <!-- Aquí conservamos la lógica PHP para generar las opciones -->
                            <?php
                            $Zonas = new MostarDatos();
                            $TodasZonas = $Zonas->listarZonas();
                            foreach ($TodasZonas as $zona) {
                               echo "<option value='".$zona['id']."'>".$zona['zona']."</option>";
                            }
                            ?>
                      </select>
                      <div class="invalid-feedback">
                      Por favor, selecciona una zona.
                      </div>
                    </fieldset>
                    <br>
                    <br>
                    <fieldset>
                      <select name="plan" class="form-control" id="plan" required>
                            <option value="">--Seleccionar Planes--</option>
                            <!-- Aquí conservamos la lógica PHP para generar las opciones -->
                            <?php
                            $DatosPlan = new MostarDatos();
                            $planes = $Zonas->listarPlanes();
                            foreach ($planes as $plan) {
                               echo "<option value='".$plan['id']."'>".$plan['megas']." Mbps</option>";
                            }
                            ?>
                      </select>
                      <div class="invalid-feedback">
                      Por favor, selecciona un plan.
                      </div>
                    </fieldset>
                  </div>
                  <div class="col-lg-6 col-md-12 col-sm-12">
                    <fieldset>
                      <input type="text" name="apellido" id="apellido" class="form-control" placeholder="Apellidos" required maxlength="50">
                      <div class="invalid-feedback">
                      Por favor, ingresa tus apellidos.
                      </div>
                    </fieldset>
                     <fieldset>
                      <input type="text" name="numdocumen" class="form-control " placeholder="Número de identificación" id="numdocumen" required disabled>
                      <div class="invalid-feedback">
                      Por favor, ingresa un número de identificación válido.
                      </div>
                    </fieldset>
                    <fieldset>
                      <input type="text" name="direccion" class="form-control" placeholder="Dirección" id="direccion" required maxlength="150" disabled>
                      <div class="invalid-feedback">
                      Por favor, ingresa una dirección válida.
                      </div>
                    </fieldset>
                    <fieldset>
                      <input type="tel" name="cel" id="cel" class="form-control" placeholder="Celular" required minlength="9" maxlength="9" pattern="^[0-9]+$" title="Ingresa solo 9 números">
                      <div class="invalid-feedback">
                      Por favor, ingresa un número de contacto válido.
                      </div>
                    </fieldset>
                  </div>

                  <div class="col-lg-12">
                    <fieldset>
                      <input type="email" name="correo" class="form-control" placeholder="Correo" id="correo" required maxlength="50">
                      <div class="invalid-feedback">
                       Por favor, ingresa un correo válido.
                      </div>
                    </fieldset>
                  </div>
                  <div class="col-lg-12">
                    <fieldset>
                      <input class="main-button " id="form-submit" type="submit" name="registro" value="Pídelo">
                    </fieldset>
                  </div>
                </div>
              </form>
                 <?php
                  $PedidoController = new PedidoController();
                  $PedidoController->registrarPedido();

                 ?>
               <script src="assets/js/Validacionformulario.js"></script>
            </div>
          </div>
        </div>
      </div>
    </section>
<script>
  // JavaScript para realizar la validación del formulario
  (function() {
    'use strict';
    // Accedemos al formulario
    var form = document.querySelector('.needs-validation');

    // Validamos el formulario en el evento 'submit'
    form.addEventListener('submit', function(event) {
      // Si el formulario no es válido, detenemos la propagación del evento y mostramos las alertas
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }

      // Marcamos los campos inválidos usando Bootstrap
      form.classList.add('was-validated');
    });
  })();
</script>
    <!-- Footer -->
    <footer>
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <p class="copyright">
              Derechos de autor © 2023 Empresa de Internet. Todos los derechos reservados.
            </p>
          </div>
        </div>
      </div>
    </footer>

    <!-- jQuery -->
    <script src="assets/js/jquery-2.1.0.min.js"></script>

    <!-- Bootstrap -->
    <script src="assets/js/popper.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

    <!-- Plugins -->
    <script src="assets/js/scrollreveal.min.js"></script>
    <script src="assets/js/waypoints.min.js"></script>
    <script src="assets/js/jquery.counterup.min.js"></script>
    <script src="assets/js/imgfix.min.js"></script>

    <!-- Global Init -->
    <script src="assets/js/custom.js"></script>
  </body>
</html>
