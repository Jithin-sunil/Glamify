<?php
include("../Assets/Connection/Connection.php");
session_start();

$pid = $_GET['pid'];

$selProduct = "SELECT * FROM tbl_product p 
              
               INNER JOIN tbl_seller sh ON p.seller_id=sh.seller_id
              
               WHERE p.product_id='" . $pid . "'";
$resProduct = $Con->query($selProduct);
$dataProduct = $resProduct->fetch_assoc();

$selstock = "SELECT sum(stock_quantity) as stock FROM tbl_stock WHERE product_id='" . $pid . "'";
$selstock1 = "SELECT sum(cart_quantity) as cart_quantity FROM tbl_cart WHERE product_id='" . $pid . "' AND cart_status > 0";
$stockRes = $Con->query($selstock)->fetch_assoc();
$cartRes = $Con->query($selstock1)->fetch_assoc();

$totalStock = $stockRes['stock'] ? $stockRes['stock'] : 0;
$totalCart = $cartRes['cart_quantity'] ? $cartRes['cart_quantity'] : 0;
$remaining = $totalStock - $totalCart;

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Product Details</title>
<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
    xintegrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
</head>
<body>
<h3><?php echo $dataProduct['product_name']; ?></h3>
<table border="1" cellpadding="10">
    <tr>
        <td valign="top">
            <img src="../Assets/Files/Product/Photo/<?php echo $dataProduct['product_photo']; ?>" width="300" id="main_image" /><br />
            <h4>Gallery</h4>
            <?php
            $selGallery = "SELECT * FROM tbl_gallery WHERE product_id='" . $pid . "'";
            $resGallery = $Con->query($selGallery);
            while ($dataGallery = $resGallery->fetch_assoc()) {
            ?>
                <img src="../Assets/Files/Product/Photo/<?php echo $dataGallery['gallery_file']; ?>" width="80" style="cursor:pointer;" onclick="changeImage(this.src)" />
            <?php } ?>
        </td>
        <td valign="top">
            <h4>Description</h4>
            <p><?php echo $dataProduct['product_description']; ?></p>
            <h4>Price: <?php echo $dataProduct['product_price']; ?> ₹</h4>
            <hr>
            <h4>Sold By:</h4>
            <p>
                <strong><?php echo $dataProduct['seller_name']; ?></strong><br>
              
                Contact: <?php echo $dataProduct['seller_contact']; ?>
            </p>
            <hr>
            <?php if ($remaining > 0) { ?>
                <a href="#" onclick="AddtoCart(<?php echo $dataProduct['product_id'] ?>)">Add To Cart</a>
            <?php } else { ?>
                <span style="color:red;">Out of Stock</span>
            <?php } ?>
        </td>
    </tr>
</table>

<h3>Ratings and Reviews</h3>
<table border="1" cellpadding="5">
    <tr>
        <th>User</th>
        <th>Rating</th>
        <th>Review</th>
        <th>Date</th>
    </tr>
    <?php
    $selRating = "SELECT * FROM tbl_rating r INNER JOIN tbl_user u ON r.user_id=u.user_id WHERE r.product_id='" . $pid . "'";
    $resRating = $Con->query($selRating);
    if($resRating->num_rows>0)
    {
    while ($dataRating = $resRating->fetch_assoc()) {
    ?>
    <tr>
        <td><?php echo $dataRating['user_name']; ?></td>
        <td>
            <?php
            for ($s = 1; $s <= 5; $s++) {
                if ($s <= $dataRating['rating_value']) {
                    echo '<i class="fas fa-star" style="color:#FC3"></i>';
                } else {
                    echo '<i class="fas fa-star" style="color:#999"></i>';
                }
            }
            ?>
        </td>
        <td><?php echo $dataRating['rating_content']; ?></td>
        <td><?php echo $dataRating['rating_datetime']; ?></td>
    </tr>
    <?php
    }
    }
    else{
        echo "<tr><td colspan='4' align='center'>No Reviews Yet</td></tr>";
    }
    ?>
</table>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
    function AddtoCart(pid) {
        $.ajax({
            url: "../Assets/AjaxPages/AjaxAddCart.php?pid=" + pid,
            success: function(result) {
                alert(result);
            }
        });
    }
    function changeImage(src) {
        document.getElementById('main_image').src = src;
    }
</script>
</body>
</html>