<?php
include("../Assets/Connection/Connection.php");
session_start();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<h1>Gallery</h1>
<form id="form1" name="form1" method="post" action="">
  <table width="540" border="1">
  <tr></tr>
  <tr>
    <td width="216">Sno</td>
    <td width="216">Product Photos</td>
  </tr>
  <?php
	$i=0;
	$selQry="select * from tbl_gallery where product_id='".$_GET['prid']."'";
	$row=$Con->query($selQry);
	$i=0;
	while($data=$row->fetch_assoc())
	{
		$i++
		?>
  <tr>
  
    <td><?php echo $i?></td>
    <td><img src="../Assets/Files/Product/Photo/<?php echo $data['gallery_file']?>" width="150" height="150"/></td>
    <?php
	}
	?>
  </tr>
  <tr>
    
  </tr>
  </table>
</form>
</body>
</html>