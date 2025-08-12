<?php
include("../Assets/Connection/Connection.php");
session_start();
$SelQry="select * from tbl_seller where seller_id='".$_SESSION['sid']."'";
$row=$Con->query($SelQry);
$data=$row->fetch_assoc();
?>		
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Myprofile</title>
</head>
<body>
<h1>Myprofile</h1>
<form id="form1" name="form1" method="post" action="">
<table width="200" border="1">
    <tr>
      <td colspan="2">
      <img src="../Assets/Files/User/Photo/<?php echo $data['seller_photo']?>" width="150" height="150"/></td>
    </tr>
    <tr>
      <td width="159">Name</td>
      <td width="97"><?php echo $data['seller_name']?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><?php echo $data['seller_email']?></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><?php echo $data['seller_contact']?></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><?php echo $data['seller_address']?></td>
    </tr>
    <tr>
      <td><a href="Editprofile.php">Editprofile</a></td>
      <td><a href="Changepassword.php">Changepassword</a></td>
    </tr>
  </table>
  </body>
  </html>
  <p>&nbsp;</p>
 