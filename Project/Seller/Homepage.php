<?php
session_start();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<h1>Welcome <?php echo $_SESSION ['sname']?></h1>
<h2>Myprofile</h2>
<a href="Myprofile.php">myprofile</a>
<h2>Product</h2>
<a href="Product.php">product</a>
<h2>Viewproduct</h2>
<a href="Viewproduct.php">View product</a>
<h2>Stock</h2>
<a href="Stock.php">stock</a>
<h2>Offer</h2>
<a href="Offer.php">offer</a>
<h2>Viewbooking</h2>
<a href="ViewBooking.php">viewbooking</a>
<h2>gallery</h2>
<a href="Gallery.php">gallery</a>
<h2>Editprofile</h2>
<a href="Editprofile.php">editprofile</a>
<h2>Changepassword</h2>
<a href="Changepassword.php">changepassword</a>
</body>
</html>