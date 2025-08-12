<?php

include("../Assets/Connection/Connection.php");
session_start();
$SelQry="select * from tbl_seller where seller_id='".$_SESSION['sid']."'";
	$row=$Con->query($SelQry);
	$editdata=$row->fetch_assoc();
	$sname=$editdata['seller_name'];
	$semail=$editdata['seller_email'];
	$scontact=$editdata['seller_contact'];
	$saddress=$editdata['seller_address'];
	  
	    
 if(isset($_POST['btn_submit']))
	  {
	$sellername=$_POST['txt_name'];
	$selleremail=$_POST['txt_email'];
	$sellercontact=$_POST['txt_contact'];
	$selleraddress=$_POST['txt_address'];
	
	$upQry="update tbl_seller set seller_name='".$sellername."',seller_email='".$selleremail."',seller_contact='".$sellercontact."',seller_address='".$selleraddress."' where seller_id='".$_SESSION['sid']."'";
	if($Con->query($upQry))
	{
		?>
        <script>
		alert("Updated");
		window.location="Myprofile.php";
		</script>
        <?php
	
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<h1>Editprofile</h1>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name"value="<?php echo $sname?>"/></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email"value="<?php echo $semail?>"/></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><label for="txt_contact"></label>
      <input type="text" name="txt_contact" id="txt_contact"value="<?php echo $scontact?>"/></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><label for="txt_address"></label>
      <input type="text" name="txt_address" id="txt_address"value="<?php echo $saddress?>"/></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
</form>
</body>
</html>