<?php
include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST['btn_submit']))
{
	$photo=$_FILES['file_field']['name'];
	$path=$_FILES['file_field']['tmp_name'];
	move_uploaded_file($path,'../Assets/Files/Product/Photo/'.$photo);
	
	$insQry="insert into tbl_gallery(gallery_file,product_id)values('".$photo."','".$_GET['prid']."')";
	if($Con->query($insQry))
	{
		?>
        <script>
		alert("inserted");
		window.location="Gallery.php?prid=<?php echo $_GET['prid'];?>";
		</script>
        <?php
	}
}
if(isset($_GET['rid']))
{
	$DelQry="delete from tbl_gallery where gallery_id='".$_GET['rid']."'";
	if($Con->query($DelQry))
	{
		?>
        <script>
		alert("deleted");
		window.location="Gallery.php?prid=<?php echo $_GET['rid'];?>";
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
<h1>Gallery</h1>
   
</form>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table width="200" border="1">
    <tr>
      <td>GalleryFile</td>
      <td><label for="file_field"></label>
      <input type="file" name="file_field" id="file_field" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>Sno</td>
      <td>File</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$selQry="select * from tbl_gallery where product_id='".$_GET['prid']."'";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++
		?>
    <tr>
      <td><?php echo $i?></td>
      <td><img src="../Assets/Files/Product/Photo/<?php echo $data['gallery_file']?>" width="150" height="150"/></td>
      <td><a href="Gallery.php?rid=<?php echo $data['gallery_id']?>">Delete</a></td>
    </tr>
    <tr>
    <?php
	}
	?>

  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>