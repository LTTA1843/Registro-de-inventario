<!DOCTYPE html>
<html>

<head>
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
          <a class="navbar-brand" href="indexAdmin.php">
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
              <li class="nav-item active">
                <a class="nav-link" href="inventarioAdmin.php"> Reporte de inventarios</a>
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
	<<?PHP
	session_start();
	if((isset($_SESSION['kID'])) && ($_SESSION['kTipo']==0)){}
	else
	header("Location: index.php");
	?>
  <section class="freelance_section layout_padding">
  <div id="accordion">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-5 offset-md-1">
            <div class="detail-box">
              <div class="heading_container">
              <h2>Maneja los inventarios de la plataforma</h2>
              </div>
              <p>  Observa los inventarios en funcionamiento actualmente<br><br></p>
	<style>
    table{
            margin-left: auto;
            margin-right: auto;
            table-layout: fixed;
            width: 75%;
            border-collapse: collapse;
            border: 1px solid #000;
        }
        td,th {
        width: 25%;
        text-align: center;
        vertical-align: center;
        border: 1px solid #80acfe ;
        padding: 0.2em;
        }
        th{
            background: #9dd0fb;
        }
        td{
           background: #cad6eb;
        }
        img{
            border-radius: 5px;
        }
</style>
</div>
                </div>
              </div>
            </div>
          </div>
          <table>
        <tr><th>ID articulo</th><th>Nombre</th><th>Descripcion</th><th>Fecha de Compra</th><th>Precio</th><th>Marca</th><th>Garantia</th><th>Factura</th></tr>
        <?PHP
          $link = mysqli_connect("localhost", "root", "");
          mysqli_select_db($link, "inventario");
          $inventario = mysqli_query($link, "CALL todoElInventario()");
          while($inv = mysqli_fetch_array($inventario)){
            $id = $inv['id_art'];
            $nom = $inv['nombre'];
            $des = $inv['descripcion'];
            $fe = $inv['fecha_compra'];
            $pr = $inv['precio'];
            $mar = $inv['marca'];
            $gar = $inv['garantia'];
            $fac = $inv['factura'];
            $archivo = "facturas/$fac";
            echo "<tr><td>'$id'</td><td>'$nom'</td><td>'$des'</td><td>'$fe'</td><td>'$pr'</td><td>'$mar'</td><td>'$gar'</td><td><a href='$archivo' download><button>Descargar</button></a></td></tr>";
          }
        ?>
      </table>
      <br><br><br>
      <?PHP
        $location = $_SESSION['kTipo'] == 1 ? "indexUsuario.php" : "indexAdmin.php";
        echo "<a href='$location'><button>Regresar</button></a>";
      ?>
    </section>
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