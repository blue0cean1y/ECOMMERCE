<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Home | E-Commerce</title>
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
</head>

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
		
		<div class="header-middle">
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
								<li><a href="index.php" class="active">Home</a></li>
								<li class="dropdown"><a href="#">Belanja<i class="fa fa-angle-down"></i></a>
                                    <ul role="menu" class="sub-menu">
                                        <li><a href="#produk">Produk</a></li>
										<li><a href="cart.php">Keranjang</a></li> 
                                    </ul>
                                </li> 
								<li><a href="#cont">About Us</a></li>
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
	
	<section id="slider">
		<div class="container">
			<div class="row">
				<div class="col-sm-12">
					<div id="slider-carousel" class="carousel slide" data-ride="carousel">
						<ol class="carousel-indicators">
							<li data-target="#slider-carousel" data-slide-to="0" class="active"></li>
							<li data-target="#slider-carousel" data-slide-to="1"></li>
							<li data-target="#slider-carousel" data-slide-to="2"></li>
						</ol>
						
						<div class="carousel-inner">
							<div class="item active">
								<div class="col-sm-6">
									<h1><span>E</span>-Shopping Yuk!</h1>
									<h2>Tampil Mewah Berkelas</h2>
									<p>penjualan sandang harga sedang. </p>
									<button type="button" class="btn btn-default get" onclick="scrollToProduk()">Lihat Sekarang</button>
								</div>
								<div class="col-sm-6">
									<img src="images/home/girl1.jpg" class="girl img-responsive" alt="" />
									
								</div>
							</div>
							<div class="item">
								<div class="col-sm-6">
									<h1><span>E</span>-Shopping Yuk!</h1>
									<h2>Ingin Tampil Keren</h2>
									<p>Solusi Para Pencinta Brand Pakaian. </p>
									<button type="button" class="btn btn-default get" onclick="scrollToProduk()">Lihat Sekarang</button>
								
								</div>
								<div class="col-sm-6">
									<img src="images/home/girl2.jpg" class="girl img-responsive" alt="" />
									
								</div>
							</div>
							
							<div class="item">
								<div class="col-sm-6">
									<h1><span>E</span>-Shopping Yuk!</h1>
									<h2>Mulai Hidupmu Dari Pakaianmu</h2>
									<p>Tidak Perlu Mencari Barang Mahal Untuk Tampil Mahal. </p>
									<button type="button" class="btn btn-default get" onclick="scrollToProduk()">Lihat Sekarang</button>
								</div>
								<div class="col-sm-6">
									<img src="images/home/girl3.jpg" class="girl img-responsive" alt="" />
									
								</div>
							</div>
							
						</div>
						
						<a href="#slider-carousel" class="left control-carousel hidden-xs" data-slide="prev">
							<i class="fa fa-angle-left"></i>
						</a>
						<a href="#slider-carousel" class="right control-carousel hidden-xs" data-slide="next">
							<i class="fa fa-angle-right"></i>
						</a>
					</div>
					
				</div>
			</div>
		</div>
	</section>
	
	<section>
		<div class="container">
			<div class="row">
				
				<div class="col-sm-13 padding-center" id="produk">
					<div class="features_items">
						<h2 class="title text-center">Barang Baru</h2>
						<div class="col-sm-4">
							<div class="product-image-wrapper">
								<div class="single-products">
										<div class="productinfo text-center">
											<img src="images/home/product1.jpg" alt="" />
											<h2>56.000</h2>
											<p>CARDIGAN</p>
											<form action="cart.php" method="post">
                    <input type="hidden" name="product_id" value="1">
                    <input type="hidden" name="product_name" value="CARDIGAN">
                    <input type="hidden" name="product_price" value="56000">
                    <button type="submit" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Tambah ke keranjang</button>
                </form>
										</div>
										<div class="product-overlay">
										<div class="overlay-content">
											<h2>56.000</h2>
											<p>CARDIGAN</p>
											<form action="cart.php" method="post">
                    <input type="hidden" name="product_id" value="1">
                    <input type="hidden" name="product_name" value="CARDIGAN">
                    <input type="hidden" name="product_price" value="56000">
                    <button type="submit" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Tambah ke keranjang</button>
                </form>
										</div>
									</div>
								</div>
								
							</div>
						</div>
						<div class="col-sm-4">
							<div class="product-image-wrapper">
								<div class="single-products">
									<div class="productinfo text-center">
										<img src="images/home/product2.jpg" alt="" />
										<h2>56.000</h2>
										<p>Polo </p>
										<form action="cart.php" method="post">
                    <input type="hidden" name="product_id" value="2">
                    <input type="hidden" name="product_name" value="Polo">
                    <input type="hidden" name="product_price" value="56000">
                    <button type="submit" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Tambah ke keranjang</button>
                </form>

									</div>
									<div class="product-overlay">
										<div class="overlay-content">
											<h2>56.000</h2>
											<p>Polo </p>
											<form action="cart.php" method="post">
                    <input type="hidden" name="product_id" value="2">
                    <input type="hidden" name="product_name" value="Polo">
                    <input type="hidden" name="product_price" value="56000">
                    <button type="submit" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Tambah ke keranjang</button>
                </form>
										</div>
									</div>
								</div>
							
							</div>
						</div>
						<div class="col-sm-4">
							<div class="product-image-wrapper">
								<div class="single-products">
									<div class="productinfo text-center">
										<img src="images/home/product3.jpg" alt="" />
										<h2>56.000</h2>
										<p>Tanktop</p>
										<form action="cart.php" method="post">
                    <input type="hidden" name="product_id" value="3">
                    <input type="hidden" name="product_name" value="Tanktop">
                    <input type="hidden" name="product_price" value="56000">
                    <button type="submit" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Tambah ke keranjang</button>
                </form>
									</div>
									<div class="product-overlay">
										<div class="overlay-content">
											<h2>56.000</h2>
											<p>Tanktop</p>
											<form action="cart.php" method="post">
                    <input type="hidden" name="product_id" value="3">
                    <input type="hidden" name="product_name" value="Tanktop">
                    <input type="hidden" name="product_price" value="56000">
                    <button type="submit" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Tambah ke keranjang</button>
                </form>
										</div>
									</div>
								</div>
								
							</div>
						</div>
						<div class="col-sm-4">
							<div class="product-image-wrapper">
								<div class="single-products">
									<div class="productinfo text-center">
										<img src="images/home/product4.jpg" alt="" />
										<h2>56.000</h2>
										<p>Terusan</p>
										<form action="cart.php" method="post">
                    <input type="hidden" name="product_id" value="4">
                    <input type="hidden" name="product_name" value="Terusan">
                    <input type="hidden" name="product_price" value="56000">
                    <button type="submit" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Tambah ke keranjang</button>
                </form>
									</div>
									<div class="product-overlay">
										<div class="overlay-content">
											<h2>56.000</h2>
											<p>Terusan</p>
											<form action="cart.php" method="post">
                    <input type="hidden" name="product_id" value="4">
                    <input type="hidden" name="product_name" value="Terusan">
                    <input type="hidden" name="product_price" value="56000">
                    <button type="submit" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Tambah ke keranjang</button>
                </form>
										</div>
									</div>
									<img src="images/home/new.png" class="new" alt="" />
								</div>
							
							</div>
						</div>
						<div class="col-sm-4">
							<div class="product-image-wrapper">
								<div class="single-products">
									<div class="productinfo text-center">
										<img src="images/home/product5.jpg" alt="" />
										<h2>56.000</h2>
										<p>Kaos</p>
										<form action="cart.php" method="post">
                    <input type="hidden" name="product_id" value="5">
                    <input type="hidden" name="product_name" value="Kaos">
                    <input type="hidden" name="product_price" value="56000">
                    <button type="submit" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Tambah ke keranjang</button>
                </form>
									</div>
									<div class="product-overlay">
										<div class="overlay-content">
											<h2>56.000</h2>
											<p>Kaos</p>
											<form action="cart.php" method="post">
                    <input type="hidden" name="product_id" value="5">
                    <input type="hidden" name="product_name" value="Kaos">
                    <input type="hidden" name="product_price" value="56000">
                    <button type="submit" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Tambah ke keranjang</button>
                </form>
										</div>
									</div>
									<img src="images/home/sale.png" class="new" alt="" />
								</div>
								
							</div>
						</div>
						<div class="col-sm-4">
							<div class="product-image-wrapper">
								<div class="single-products">
									<div class="productinfo text-center">
										<img src="images/home/product6.jpg" alt="" />
										<h2>56.000</h2>
										<p>Kaos lengan pendek</p>
										<form action="cart.php" method="post">
                    <input type="hidden" name="product_id" value="6">
                    <input type="hidden" name="product_name" value="Kaos lengan pendek">
                    <input type="hidden" name="product_price" value="56000">
                    <button type="submit" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Tambah ke keranjang</button>
                </form>

									</div>
									<div class="product-overlay">
										<div class="overlay-content">
											<h2>56.000</h2>
											<p>Kaos lengan pendek</p>
											<form action="cart.php" method="post">
                    <input type="hidden" name="product_id" value="6">
                    <input type="hidden" name="product_name" value="Kaos lengan pendek">
                    <input type="hidden" name="product_price" value="56000">
                    <button type="submit" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Tambah ke keranjang</button>
                </form>
										</div>
									</div>
								</div>
								
							</div>
						</div>
						
					</div>
				
				</div>		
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
	
	
	<script>
		function scrollToProduk() {
			var produkElement = document.getElementById("produk");
			produkElement.scrollIntoView({ behavior: "smooth" });
		}
	</script>


    <script src="js/jquery.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/jquery.scrollUp.min.js"></script>
	<script src="js/price-range.js"></script>
    <script src="js/jquery.prettyPhoto.js"></script>
    <script src="js/main.js"></script>
</body>
</html>