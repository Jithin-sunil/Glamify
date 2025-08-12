<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_GET['offerid'])) {
    $DelQry = "DELETE FROM tbl_offer WHERE offer_id = '" . $_GET['offerid'] . "'";
    if ($Con->query($DelQry)) {
       ?>
        <script>
            alert("Offer deleted successfully");
            window.location = "Offer.php?pid=<?php echo $_GET['pid']; ?>";
        </script>
        <?php
       
    }
}
if (isset($_POST['btn_submit'])) {
    $offer = $_POST['txt_offer'];
   
    $from = $_POST['txt_from'];
    $to = $_POST['txt_to'];
    $product = $_GET['pid'];

    $insQry = "INSERT INTO tbl_offer(product_id, offer_date, offer_fromdate, offer_todate, offer_off)
               VALUES ('$product', 'curdate()', '$from', '$to', '$offer')";
    
    if ($Con->query($insQry)) {
       ?>
        <script>
            alert("Offer added successfully");
            window.location = "Offer.php?pid=<?php echo $product; ?>";
        </script>
        <?php
      

    } else {
        echo "<script>alert('Insert failed');</script>";
    }
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>Offer Management</title>
</head>

<body>
<h1>Manage Offers</h1>

<form id="form1" name="form1" method="post" action="">
  <table border="1">
    
    
    <tr>
      <td>From Date</td>
      <td><input type="date" name="txt_from" id="txt_from" required /></td>
    </tr>
    <tr>
      <td>To Date</td>
      <td><input type="date" name="txt_to" id="txt_to" required /></td>
    </tr>
    <tr>
      <td>Offer (%)</td>
      <td><input type="number" name="txt_offer" id="txt_offer" min="1" max="100" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </td>
    </tr>
  </table>
</form>

<br /><br />

<table border="1">
  <tr>
    <th>S.No</th>
    <th>Offer Date</th>
    <th>From</th>
    <th>To</th>
    <th>Offer (%)</th>
    <th>Action</th>
  </tr>
  <?php
  $i = 0;
  $SelQry = "SELECT * FROM tbl_offer where product_id=".$_GET['pid'];
  $row = $Con->query($SelQry);
  while ($data = $row->fetch_assoc()) {
      $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $data['offer_date']; ?></td>
        <td><?php echo $data['offer_fromdate']; ?></td>
        <td><?php echo $data['offer_todate']; ?></td>
        <td><?php echo $data['offer_off']; ?>%</td>
        <td><a href="Offer.php?offerid=<?php echo $data['offer_id']; ?>" onclick="return confirm('Are you sure?')">Delete</a></td>
      </tr>
      <?php
  }
  ?>
</table>
</body>
</html>