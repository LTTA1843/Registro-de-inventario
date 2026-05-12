<!DOCTYPE html>
<html>

<head>
  <?PHP
	session_start();
	if(isset($_SESSION['kID'])){}
	else
	header("Location: index.php");
  ?>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />

  <title>inventarios</title>

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />

  <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
  <!-- Custom styles for this template -->
  <link href="css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="css/responsive.css" rel="stylesheet" />
</head>

<body class="sub_page">
  <div class="hero_area">
    <!-- header section strats -->
    <header class="header_section">
      <div class="container-fluid">
        <nav class="navbar navbar-expand-lg custom_nav-container">
          <?PHP
		  if($_SESSION['kTipo'] == 1)
		  	echo "<a class='navbar-brand' href='indexUsuario.php'>";
		  else
		  	echo "<a class='navbar-brand' href='indexAdmin.php'>";
		 ?>
            <img src="images/logo.png" alt="" />
            <span>
              Inventarios
            </span>
          </a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav  ">
              <li class="nav-item">
                <a class="nav-link" href="index.php">Inicio <span class="sr-only"></span></a>
              </li>
              <li class="nav-item active">
                <a class="nav-link" href="about.php"> Conocenos</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="work.php">Información </a>
              </li>
            </ul>
            <div class="user_option">
              <a href="login.php" class="current">
                <span>
                  Login
                </span>
              </a>
              <form class="form-inline my-2 my-lg-0 ml-0 ml-lg-4 mb-3 mb-lg-0">
                <button class="btn  my-2 my-sm-0 nav_search-btn" type="submit"></button>
              </form>
            </div>
          </div>
          <div>
            <div class="custom_menu-btn ">
              <button>
                <span class=" s-1">

                </span>
                <span class="s-2">

                </span>
                <span class="s-3">

                </span>
              </button>
            </div>
          </div>

        </nav>
      </div>
    </header>
    <!-- end header section -->
  </div>


  <section class="experience_section layout_padding-top layout_padding2-bottom">
    <div class="container">
      <div class="row">
        <div class="col-md-5">
          <div class="img-box">
            <img src="images/experience-img.jpg" alt="">
          </div>
        </div>
        <div class="col-md-7">
          <div class="detail-box">
            <div class="heading_container">
              <h2>
                Registrate ahora:
              </h2>
            </div>
            <?PHP
              $id = $_SESSION['kID'];
              $link = mysqli_connect("localhost", "root", "");
              mysqli_select_db($link, "inventario");
              $nom = $_REQUEST['name'];
              $desc = $_REQUEST['desc'];
              $fecha = $_REQUEST['fecha'];
              $precio = $_REQUEST['precio'];
              $marca = $_REQUEST['marca'];
              $garantia = isset($_REQUEST['garantia']) ? "si" : "no" ;
              $factura = $_FILES['factura'];
              $facturaNom = $factura['name'];
              $facturaTmp = $factura['tmp_name'];
              $facturaDestino = 'facturas/'.$facturaNom;
              move_uploaded_file($facturaTmp,$facturaDestino);
              mysqli_query($link, "INSERT INTO articulos (nombre, descripcion, fecha_compra, precio, marca, garantia, factura) VALUES ('$nom', '$desc', '$fecha', '$precio', '$marca', '$garantia', '$facturaNom')");
              mysqli_query($link, "INSERT INTO inventarios (id_cliente, id_art) SELECT clientes.id_cliente, articulos.id_art FROM clientes,articulos WHERE clientes.id_cliente='$id' AND articulos.nombre = '$nom' AND articulos.factura = '$facturaNom'");
              if($_SESSION['kTipo'] == 1)
                header("Location: indexUsuario.php");
              else
                header("Location: indexAdmin.php");
              ?>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- end experience section -->


  <!-- about section -->

  <!-- end about section -->
  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="js/custom.js"></script>


</body>
</body>

</html>