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
                <a class="nav-link" href="indexUsuario.php">Inicio <span class="sr-only"></span></a>
              </li>
              <li class="nav-item active">
                <a class="nav-link" href="agregar.php"> Agrega articulos</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="cerrar.php">Salir </a>
              </li>
            </ul>
            <div class="user_option">
              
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


  <body>
  <section class="freelance_section layout_padding">
  <div id="accordion">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-5 offset-md-1">
            <div class="detail-box">
              <div class="heading_container">
	<h2>¿Tienes nuevos articulos?</h2>
</div>
<p>¡¡¡AGREGALOS!!!</p>
<FORM action="registro.php" method="post" enctype="multipart/form-data">
		<label for="name">Nombre: </label>
		<input type="text" id="name" name="name" required> <br>
		<label for="desc">Descripcion: </label>
		<input type="text" id="desc" name="desc" required> <br>
		<label for="fecha">Fecha de compra: </label>
		<input type="date" id="fecha" name="fecha" required> <br>
		<label for="precio">Precio: </label>
		<input type="number" id="precio" name="precio" required> <br>
		<label for="marca">Marca: </label>
		<input type="text" id="marca" name="marca" required> <br>
		<label for="garantia">Garantia: </label>
		<input type="checkbox" id="garantia" name="garantia" value="si"> <br>
		<label for="factura">Factura: </label>
		<input type="file" id="factura" name="factura" accept="application/pdf"> <br>
		<input type="submit" value="Agregar">
	</FORM>
	<br><br><br>
	<?PHP
		$location = $_SESSION['kTipo'] == 1 ? "indexUsuario.php" : "indexAdmin.php";
		echo "<a href='$location'><button>Regresar</button></a>";
	?>

</body>

  <!-- end experience section -->


  <!-- about section -->

  <!-- end about section -->
  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="js/custom.js"></script>


</body>
</body>

</html>