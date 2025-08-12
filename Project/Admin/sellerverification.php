<?php

include("../Assets/Connection/Connection.php");
session_start();
if(isset($_GET["aid"]))
{
	$UpQry="update tbl_seller set seller_status = 1 where seller_id='".$_GET['aid']."'";
	if($Con->query($UpQry))
	{
		?>
        <script>
        alert("Accept");
		window.location="Sellervarification.php";
		</script>
        <?php
}
}
if(isset($_GET["rid"]))
{
	$UpQry="update tbl_seller set seller_status =2 where seller_id='".$_GET['rid']."'";
	if($Con->query($UpQry))
	{
		?>
        <script>
        alert("Rejcet");
		window.location="Sellervarification.php";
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
<h1>Seller Verification</h1>
<form action="Sellerverification.php" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table width="200" border="1">
    <tr>
      <td>Sno</td>
      <td>Name</td>
      <td>Email</td>
      <td>Contact</td>
      <td>Address</td>
      <td>Photo</td>
      <td>Proof</td>
      <td>Action</td>
    </tr>
    <?php
    $SelQry="select * from tbl_seller ";
$row=$Con->query($SelQry);
$i=0;
while($data=$row->fetch_assoc())
{
	$i++;
	?>
	
  <tr>
	<td><?php echo $i?></td>
    <td><?php echo $data['seller_name']?></td>
    <td><?php echo $data['seller_email']?></td>
    <td><?php echo $data['seller_contact']?></td>
    <td><?php echo $data['seller_address']?></td>
    <td><img src="../Assets/Files/User/Photo/<?php echo $data['seller_photo']?>" width="150" height="150"/></td>
    <td><img src="../Assets/Files/User/Proof/<?php echo $data['seller_proof']?>" width="150" height="150"/></td>
    
	

<td> <a href="Sellerverification.php?aid=<?php echo $data['seller_id']?>">Accept</a>
     <a href="Sellerverification.php?rid=<?php echo $data ['seller_id']?>">Reject</a></td>
     </td>
	<?php
}
?>
    </tr>
  </table>
</form>
</body>
</html>