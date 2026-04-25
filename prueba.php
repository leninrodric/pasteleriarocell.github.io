<!DOCTYPE html>
<?php
        include("conexion.php");
        $producto="";
        $cliente="";
        $email="";
        $cantidad="";
        $numero="";
        $dedicacion="";

        if(isset($_POST['enviar'])){
            $producto=($_POST['producto']);
            $cliente=($_POST['cliente']);
            $email=($_POST['email']);
            $cantidad=($_POST['cantidad']);
            $numero=($_POST['numero']);
            $dedicacion=($_POST['dedicacion']);

    $sql="INSERT INTO pedido(producto,cliente,email,cantidad,numero,dedicacion) VALUES('$producto','$cliente','$email','$cantidad','$numero','$dedicacion')";
    
        $query = mysqli_query($con,$sql);

        if ($query){
       echo "Usuario insertado correctamente";
       }
        else {
           echo "Usuario no agregado";
        }
    }
?>
<html lang="es">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Proyecto</title>
		<link rel="stylesheet" type="text/css" href="estiloss.css">
</head>

<body>
	
	<header>
            <table width="100%" border="1" class="tble2">
                <tr>
                <td width="10%">
                   <img src="rocell.jpeg" alt="el deber llama" width="200">
                </td>
                <td>
                    <center>
                        <h1>Pasteleria ROCELL</h1>
                        <p><strong>Nuestro sabor te encantara</strong></p>  
                    </center>    
    <nav>
        <center>
            <a href="#historia">| Nuestra historia |</a>
            <a href="#n2">| productos |</a>
            <a href="#ventas">| Venta |</a>
        </center>
    </nav>
               </td>
            </table>
    </header>
    <hr>

    <section id="historia">
        <h2 class="tit">Nuestro comienzo</h2>
    	<p class="inic">En Xalapa nació Dulce Raíz, una pastelería que empezó desde cero, en una cocina casera y con un solo objetivo: salir adelante.
		Todo comenzó con pedidos pequeños para amigos y vecinos. No fue fácil, hubo días sin ventas, pero nunca faltaron las ganas de seguir horneando. Poco a poco, gracias a la confianza de la gente, el negocio creció hasta convertirse en lo que es hoy.
		Ahora, Dulce Raíz es parte de muchos momentos especiales: cumpleaños, celebraciones y recuerdos que se quedan para siempre.
		🎂 Más que pasteles, hacemos historias.
		Si estás en Xalapa, ven y pruébalo tú mismo.</p>
        <table width="100%" border="0">
            <tr>
                <td width="30%">
                    <img src="chef.jpg" alt="Pastel de chocolate" width="250">
                </td>
                <td>
                    <p class="inic">Son postres artesanales, hechos con amor y dedicación en cada detalle. Aquí no solo vendemos dulces, creamos experiencias que despiertan tus sentidos. Desde el primer bocado notarás la frescura de nuestros ingredientes y el cuidado con el que elaboramos cada receta. Cada uno de nuestros postres está preparado diariamente para garantizar la mejor calidad y sabor. No usamos productos industriales, porque creemos que lo auténtico se siente en cada bocado.</p>
                </td>
            </tr>
        </table>
    </section>
    <br>

    <main>
    <section id="n2">
        <h2 class="tit">Nuestros productos</h2>
        <table width="100%" border="1" >
            <tr>
                <td width="20%">
                    <center>
                    <img src="pastel.png" alt="Pastel" width="120">
                    </center>
                </td>
                <td>
                    <center>
                        <h3>Pastel de chocolate</h3>
                        <p>Perfecto para fiestas infantiles para una tarde energetica </p>
                    </center>
                </td>    
                <td width="140">
                    <center>
                        <h2>$350</h2>
                        <h2>Stock: 2</h2>
                    </center>
                </td>
                <td>
                    <?php
        $_prod1="Pastel de chocolate"; $_prod2="Galletas de fresa"; //Nombre del producto
        $_precio1=350; $_precio2=150;  //Precio unitario
        $_stock1=2;  $_stock2=10;  //cantidad en existencia

        print "<hr> PROMOCIONES DE PASTEL <br>";
        $_desc; $_porc=0.04;
        for ($_i=4; $_i<8; $_i++) { 
            print "Dia:" . $_i . " $" . $_desc=($_precio1-($_precio1*$_porc))."<br>";
            $_porc=($_porc+0.01);
        }
    ?>
                </td>
            </tr>
            <tr>
                <td width="20%">
                    <center>
                    <img src="galletas.png" alt="galleta" width="120">
                    </center>
                </td>
                <td>
                    <center>
                        <h3>Galletas de fresa</h3>
                        <p>Perfectas para compartir en familia o para un buen cafe </p>
                    </center>
                </td>    
                <td width="140">
                    <center>
                        <h2>$130</h2>
                        <h2>Stock: 7</h2>
                    </center>
                </td>
                
            </tr>    
            <tr>
                <td width="20%">
                    <center>
                    <img src="cupcakes.png" alt="cupcake" width="120">
                    </center>
                </td>
                <td>
                    <center>
                        <h3>Cupcakes</h3>
                        <p>Ideales para reuniones o decorativos para tu evento familiar </p>
                    </center>
                </td>    
                <td width="140">
                    <center>
                        <h2>$160</h2>
                        <h2>Stock: 4</h2>
                    </center>
                </td>
            </tr> 
            <tr>
                <td width="20%">
                    <center>
                    <img src="cheese.png" alt="cheesecake" width="120">
                    </center>
                </td>
                <td>
                    <center>
                        <h3>Cheesecake</h3>
                        <p>Un exelente postre frio para un dia de calor </p>
                    </center>
                </td>    
                <td width="140">
                    <center>
                        <h2>$220</h2>
                        <h2>Stock: 3</h2>
                    </center>
                </td>
            </tr>
            <tr>
                <td width="20%">
                    <center>
                    <img src="brow.png" alt="brownie" width="120">
                    </center>
                </td>
                <td>
                    <center>
                        <h3>Brownies</h3>
                        <p>Un clasico del chocolate buen refrigerio en salidas </p>
                    </center>
                </td>    
                <td width="140">
                    <center>
                        <h2>$30</h2>
                        <h2>Stock: 10</h2>
                    </center>
                </td>
            </tr>    
            <tr>
                <td width="20%">
                    <center>
                    <img src="Pay_limon.png" alt="pay" width="120">
                    </center>
                </td>
                <td>
                    <center>
                        <h3>Pay de Limon</h3>
                        <p>Un clasico sabor a citricos para un buen refrigerio en salidas </p>
                    </center>
                </td>    
                <td width="140">
                    <center>
                        <h2>$300</h2>
                        <h2>Stock: 3</h2>
                    </center>
                </td>
            </tr>       
        </table>
    </section>
    <br>

    <center>
    <section id="ventas" class="len">
        <h2 class="tit">Realiza tu pedido</h2>
        <form action="prueba.php" method="POST">
            <label>Selecciona tu postre:</label><br>
            <select name="producto"required="">
                <option value="Pastel de chocolate">Pastel de chocolate $350</option>
                <option value="Caja de Galletas">Caja de galletas $130</option>
                <option value="Pack de Cupcakes">Pack de cupcakes $160</option>
                <option value="Cheesecake">Cheesecake $220</option>
                <option value="Brownies">Brownies $30</option>
                <option value="Pay de Limon">Pay de Limon $300</option>
            </select> 
            <br><br>
            <label>Tu nombre:</label><br>
            <input type="text" name="cliente" required="" placeholder="Escribe tu nombre"><br><br>
            <label>Danos tu email:</label><br>
            <input type="text" name="email" required="" placeholder="Escribe tu email"><br><br>
            <label>Cual es la cantidad de productos que deseas:</label><br>
            <select name="cantidad"required="">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
                <option value="6">6</option>
                <option value="7">7</option>
                <option value="8">8</option>
                <option value="9">9</option>
                <option value="10">10</option>
            </select><br> 
            <label>Proporciona tu numero:</label><br>
            <input type="text" name="numero" required="" placeholder="0123456789"><br><br>
            <label>Dedicatoria:</label><br>
            <textarea rows="3" name="dedicacion" required="" cols="50" placeholder="Mensaje para su pedido"></textarea><br><br>
            <button class="btn-enviar" type="submit" name="enviar" id="btn-enviar">Envia tu pedido</button>
        </form>
    </section>
    </center>
    </main>

    <footer>
        <p>Ubicacion: Calle del Repostero Numero 17, Zona Pastelera</p>
        <p>Para mas informacion puedes llamar al 2288558112, o tenemos paginas webs: Instagram:ROCELL Pasteles</p>
        <p>Nuestros Horarios son de 9AM a 8PM de Jueves a Domingo</p>
        <p><small>Tu privacidad es nuestra prioridad. Consulta nuestro aviso legal</small></p>
    </footer>
    <br><br>

</body>
</html>