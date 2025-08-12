<?php
include("../Assets/Connection/Connection.php");
session_start();
ob_start();
include("Header.php");

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Product</title>
<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
</head>

<body>
<h1>View Product</h1>
<form id="form1" name="form1" method="post" action=""></form>
<table border="1" cellpadding="10" >
  <tr>
    <td>Sno</td>
    <td>Name</td>
    <td>Description</td>
    <td>Photo</td>
    <td>Price</td>
    <td>Offer</td>
    <td>Rating</td>
    <td>Action</td>
  </tr>
  
  <?php
  $i=0;
  $SelQry="SELECT * FROM tbl_product";
  $row1=$Con->query($SelQry);
  while($data=$row1->fetch_assoc())
  {
    $i++;
    
     $selOffer = "SELECT * FROM tbl_offer WHERE product_id='".$data['product_id']."' AND offer_fromdate <= CURDATE() AND offer_todate >= CURDATE()";
    $respr = $Con->query($selOffer); 
    $offerText = "No Offer";
    if ($rowpr = $respr->fetch_assoc()) {
        $offerText = $rowpr["offer_off"] . "% OFF<br>From: " . $rowpr["offer_fromdate"] . "<br>To: " . $rowpr["offer_todate"];
    }

    $selStock = "SELECT SUM(stock_quantity) AS stock FROM tbl_stock WHERE product_id='".$data["product_id"]."'";
    $selCart = "SELECT SUM(cart_quantity) AS quantity FROM tbl_cart WHERE product_id='".$data["product_id"]."' AND cart_status > '0'";
    $stockResult = $Con->query($selStock)->fetch_assoc();
    $cartResult = $Con->query($selCart)->fetch_assoc();

    $availableStock = intval($stockResult["stock"]) - intval($cartResult["quantity"]);
  ?>
  <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $data['product_name']; ?></td>
    <td><?php echo $data['product_description']; ?></td>
    <td><img src="../Assets/Files/User/Photo/<?php echo $data['product_photo']; ?>" width="150" height="150"/></td>
    <td>
  <?php
  $originalPrice = $data['product_price'];
  if ($offerText != "No Offer") {
      $discount = $rowpr["offer_off"];
      $offerPrice = $originalPrice - ($originalPrice * $discount / 100);
      echo "<span style='text-decoration: line-through; color: #888;'>₹" . number_format($originalPrice, 2) . "</span><br/>";
      echo "<span style='color: green; font-weight: bold;'>₹" . number_format($offerPrice, 2) . "</span>";
  } else {
      echo "₹" . number_format($originalPrice, 2);
  }
  ?>
</td>

    <td><?php echo $offerText; ?></td>
    <td>
   
    <?php
      $average_rating = 0;
      $total_review = 0;
      $five_star_review = 0;
      $four_star_review = 0;
      $three_star_review = 0;
      $two_star_review = 0;
      $one_star_review = 0;
      $total_user_rating = 0;
      $query = "SELECT * FROM tbl_rating WHERE product_id = '".$data["product_id"]."' ORDER BY rating_id DESC";
      $result = $Con->query($query);
      while($row = $result->fetch_assoc()) {
        if($row["rating_value"] == '5') $five_star_review++;
        if($row["rating_value"] == '4') $four_star_review++;
        if($row["rating_value"] == '3') $three_star_review++;
        if($row["rating_value"] == '2') $two_star_review++;
        if($row["rating_value"] == '1') $one_star_review++;
        $total_review++;
        $total_user_rating += $row["rating_value"];
      }
      $average_rating = ($total_review > 0) ? $total_user_rating / $total_review : 0;
    ?>
    <p align="center" style="color:#F96;font-size:20px">
      <?php
      $rounded = round($average_rating * 2) / 2;
      for ($j = 1; $j <= 5; $j++) {
        if ($j <= floor($rounded)) {
          echo '<i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>';
        } else {
          echo '<i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>';
        }
      }
      ?>
    </p>
    </td>
    <td>
      <a href="Gallery.php?prid=<?php echo $data['product_id']; ?>">Gallery</a><br/>
      <a href="ViewMore.php?pid=<?php echo $data['product_id']; ?>">ViewMore</a><br/>
      <?php if ($availableStock > 0) { ?>
        <a href="#" onclick="AddtoCart(<?php echo $data['product_id']; ?>)">Add to Cart</a>
      <?php } else { ?>
        <span style="color:red;">Out of Stock</span>
      <?php } ?>
    </td>
  </tr>
  <?php
  }
  ?>
</table>
</body>
</html>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
function AddtoCart(pid) {
  $.ajax({
    url: "../Assets/AjaxPages/AjaxAddCart.php?id=" + pid,
    success: function(result) {
      $("#result").html(result);
      alert(result);
    }
  });
}
</script>
<?php
ob_end_flush();
include("Footer.php");
?>