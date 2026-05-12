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
	<?PHP/*
	session_start();
	if((isset($_SESSION['kID'])) && ($_SESSION['kTipo']==1)){}
	else
	header("Location: index.php");*/
	?>
  <section class="freelance_section layout_padding">
  <div id="accordion">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-5 offset-md-1">
            <div class="detail-box">
              <div class="heading_container">
              <title>Editar Articulo</title>
                </head>
                  <?PHP
                    $id=$_GET['id'];
                    $link = mysqli_connect("localhost", "root", "");
                    mysqli_select_db($link, "inventario");
                    $articulo = mysqli_query($link, "SELECT * FROM articulos WHERE id_art = '$id'");
                    $articulo = mysqli_fetch_array($articulo);
                    $nombre = $articulo['nombre'];
                    $desc = $articulo['descripcion'];
                    $fecha = $articulo['fecha_compra'];
                    $precio = $articulo['precio'];
                    $garantia = $articulo['garantia'];
                    $marca = $articulo['marca'];
                    echo "<FORM action='actualizar.php' method='post'>";
                    echo "<label for='name'>Nombre: </label>";
                    echo "<input type='text' id='name' name='name' value='$nombre' required> <br>";
                    echo "<label for='desc'>Descripcion: </label>";
                    echo "<input type='text' id='desc' name='desc' value='$desc' required> <br>";
                    echo "<label for='fecha'>Fecha de compra: </label>";
                    echo "<input type='date' id='fecha' name='fecha' value='$fecha' required> <br>";
                    echo "<label for='precio'>Precio: </label>";
                    echo "<input type='number' id='precio' name='precio' value='$precio' required> <br>";
                    echo "<label for='marca'>Marca: </label>";
                    echo "<input type='text' id='marca' name='marca' value='$marca' required> <br>";
                    echo "<label for='garantia'>Garantia: </label>";
                    echo "<input type='checkbox' id='garantia' name='garantia' value='si'> <br>";
                    echo "<br><input type='submit' value='Actualizar'>";
                    echo "</FORM>";
					echo "</div>";
					echo "<br><br>";
                    echo "<a href='articulo.php?idArt=$id'><button>Regresar</button></a>";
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