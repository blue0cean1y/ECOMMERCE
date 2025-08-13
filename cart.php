<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {   //Memeriksa apakah metode permintaan adalah POST, yang berarti formulir telah dikirimkan.
    $product_id = $_POST['product_id']; //Mengambil ID produk dari data POST yang dikirimkan oleh formulir.

    // Cek apakah produk ada di tabel products
    $product_check_sql = "SELECT * FROM products WHERE id = $product_id";
    $product_check_result = $conn->query($product_check_sql);
    //Jika produk ditemukan, memeriksa apakah produk tersebut sudah ada di keranjang 
    if ($product_check_result->num_rows > 0) {
        $sql = "SELECT * FROM cart WHERE product_id = $product_id";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $sql = "UPDATE cart SET quantity = quantity + 1  WHERE product_id = $product_id";
        } else {
            $sql = "INSERT INTO cart (product_id, quantity) VALUES ($product_id, 1)";
        } //Jika produk belum ada di keranjang, menambahkan produk ke keranjang dengan jumlah 1.
		
		//Menjalankan query untuk memperbarui atau memasukkan produk ke keranjang. Jika berhasil, mengarahkan pengguna ke halaman cart.php. 
        if ($conn->query($sql) === TRUE) { 
            header('Location: cart.php');
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Produk tidak ditemukan di tabel products.";
    }
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Keranjang | E-Commerce</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/prettyPhoto.css" rel="stylesheet">
    <link href="css/price-range.css" rel="stylesheet">
    <link href="css/animate.css" rel="stylesheet">
	<link href="css/main.css" rel="stylesheet">
	<link href="css/responsive.css" rel="stylesheet">
       
    <link rel="shortcut icon" href="images/ico/favicon.ico">
    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="images/ico/apple-touch-icon-144-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="images/ico/apple-touch-icon-114-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="images/ico/apple-touch-icon-72-precomposed.png">
    <link rel="apple-touch-icon-precomposed" href="images/ico/apple-touch-icon-57-precomposed.png">
</head><!--/head-->

<body>
	<header id="header">
		<div class="header_top">
			<div class="container">
				<div class="row">
					<div class="col-sm-6">
						<div class="contactinfo">
							<ul class="nav nav-pills">
								<li><a href="#"><i class="fa fa-phone"></i> 08083131313131</a></li>
								<li><a href="#"><i class="fa fa-envelope"></i>ecommerce@Gmail.com</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div class="header-middle"><!--header-middle-->
			<div class="container">
				<div class="row">
					<div class="col-sm-4">
						<div class="logo pull-left">
							<H4>E-Shopping Yuk!</H4>
						</div>
						<div class="btn-group pull-right">
							
						</div>
					</div>
					<div class="col-sm-8">
						<div class="shop-menu pull-right">
							<ul class="nav navbar-nav">
								<li><a href="cart.php"><i class="fa fa-shopping-cart"></i> Keranjang</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	
		<div class="header-bottom">
			<div class="container">
				<div class="row">
					<div class="col-sm-9">
						<div class="navbar-header">
							<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
								<span class="sr-only">Navigasi</span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
							</button>
						</div>
						<div class="mainmenu pull-left">
							<ul class="nav navbar-nav collapse navbar-collapse">
								<li><a href="index.html" class="active">Home</a></li>
								<li class="dropdown"><a href="#">Belanja<i class="fa fa-angle-down"></i></a>
                                    <ul role="menu" class="sub-menu">
                                        <li><a href="index.php">Produk</a></li>
										<li><a href="cart.php">Keranjang</a></li> 
                                    </ul>
                                </li> 
								<li><a href="#cont">Contact</a></li>
							</ul>
						</div>
					</div>
					<div class="col-sm-3">
						<div class="search_box pull-right">
							<input type="text" placeholder="Search"/>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>
	

	<section id="cart_items">
		<div class="container">
			<div class="breadcrumbs">
				<ol class="breadcrumb">
				  <li><a href="#keranjang">lihat</a></li>
				  <li class="active"> keranjang Belanja</li>
				</ol>
			</div>
			<div class="table-responsive cart_info">
        <table class="table table-condensed" id="produk">
            <thead>
                <tr class="cart_menu" id="keranjang">
                    <td class="image">Item</td>
                    <td class="description"></td>
                    <td class="price">Harga</td>
                    <td class="quantity">Banyak Barang</td>
                    <td class="total">Total</td>
                    <td></td>
                </tr>
            </thead>
            <tbody id="cart_body">
                <?php
                $sql = "SELECT c.id, p.name, p.price, p.image, c.quantity FROM cart c JOIN products p ON c.product_id = p.id";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo '<tr>
                                <td class="cart_product"><img src="' . $row['image'] . '" alt="' . $row['name'] . '"></td>
                                <td class="cart_description"><h4>' . $row['name'] . '</h4></td>
                                <td class="cart_price"><p>' . $row['price'] . '</p></td>
                                <td class="cart_quantity"> 
                                    <div class="cart_quantity_button">
                                        <form action="update_cart.php" method="post">
                                            <input type="hidden" name="cart_id" value="' . $row['id'] . '"> 
                                            <input class="cart_quantity_input" type="number" name="quantity" value="' . $row['quantity'] . '" min="1">
                                        </form>
                                    </div>
                                </td>
                                <td class="cart_total"><p class="cart_total_price">' . ($row['price'] * $row['quantity']) . '</p></td>
                                <td class="cart_delete">
                                    <form action="remove_from_cart.php" method="post">
                                        <input type="hidden" name="cart_id" value="' . $row['id'] . '">
                                        <button type="submit" class="btn btn-warning">Hapus</button>
                                    </form>
                                </td>
                            </tr>';
                    }
                } else {
                    echo '<tr><td colspan="6" class="text-center">Keranjang belanja kosong</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
		</div>
	</section> 


	<footer id="footer" >
		<div class="footer-top">
			<div class="container">	   			  			    				    				
				<div class="row">
					<div class="col-sm-2">
						<div class="companyinfo" id="cont">
							<h2><span>e</span>-Shopping Yuk!</h2>
							<p>Mau hangout bareng pasangan tapi kamu punya baju itu-itu aja? Beli di sini no ribet dan tinggal klik-klik saja</p>
						</div>
					</div>	
					</div>
				</div>
			</div>			
		</div>
		
		<div class="footer-widget" id="#p">
			<div class="container">
				<div class="row">
					<div class="col-sm-2">
						<div class="single-widget">
							<h2>Service</h2>
							<ul class="nav nav-pills nav-stacked">
								<li><a href="#p">Contact Us</a></li>
							</ul>
						</div>
					</div>
					<div class="col-sm-2">
						<div class="single-widget">
							<h2>Produk</h2>
							<ul class="nav nav-pills nav-stacked">
								<li><a href="#produk">Polo</a></li>
								<li><a href="#produk">Laki-laki</a></li>
								<li><a href="#produk">Peremuan</a></li>
								<li><a href="#produk">Kaos</a></li>
								<li><a href="#produk">Terusan</a></li>
							</ul>
						</div>
					</div>
					<div class="col-sm-2">
						<div class="single-widget">
							<h2>Keamanan</h2>
							<ul class="nav nav-pills nav-stacked">
								<li><a href="#">Terms of Use</a></li>
								<li><a href="#">Privacy Policy</a></li>
							</ul>
						</div>
					</div>
					<div class="col-sm-2">
						<div class="single-widget">
							<h2>Tentang</h2>
							<ul class="nav nav-pills nav-stacked">
								<li><a href="location.php">Store Location</a></li>
								<li><a href="#copyright">Copyright</a></li>
							</ul>
						</div>
					</div>
				
					
				</div>
			</div>
		</div>

		
		<div class="footer-bottom">
			<div class="container">
				<div class="row">
					<p class="pull-left">Copyright © 2024 E-SHOPPING YUK!. </p>
					<p class="pull-right">Designed by <span><a target="_blank" id="#copyright">Ananda Shinta</a></span></p>
				</div>
			</div>
		</div>

	</footer>
	
	

    <script src="js/jquery.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/jquery.scrollUp.min.js"></script>
    <script src="js/jquery.prettyPhoto.js"></script>
    <script src="js/main.js"></script>
</body>
</html>