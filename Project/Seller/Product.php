<?php
include("../Assets/Connection/Connection.php");
session_start();


if(isset($_POST['btn_submit']))
{
	$photo=$_FILES['file_photo']['name'];
	$path=$_FILES['file_photo']['tmp_name'];
	move_uploaded_file($path,'../Assets/Files/User/Photo/'.$photo);
	
	$name=$_POST['txt_name'];
	$description=$_POST['txt_description'];
	$price=$_POST['txt_price'];
	$insQry="insert into tbl_product(product_name,product_description,product_photo,product_price,seller_id)values('".$name."','".$description."','".$photo."','".$price."','".$_SESSION['sid']."')";
	if($Con->query($insQry))
	{
		?>
        <script>
		alert("inserted");
		window.location="Product.php";
		</script>
        <?php
	}
}
if(isset($_GET['did']))
{
	$DelQry="delete from tbl_product where product_id='".$_GET['pid']."'";
	if($Con->query($DelQry))
	{
		?>
	 <script>
        alert("Deleted");
		window.location="Product.php";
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
<h1>Product</h1>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table width="200" border="1">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" /></td>
    </tr>
    <tr>
      <td>Description</td>
      <td><label for="txt_description"></label>
      <input type="text" name="txt_description" id="txt_description" /></td>
    </tr>
    <tr>
      <td>Photo</td>
      <td><label for="file_photo"></label>
      <input type="file" name="file_photo" id="file_photo" /></td>
    </tr>
    <tr>
      <td>Price</td>
      <td><label for="txt_price"></label>
      <input type="text" name="txt_price" id="txt_price" /></td>
    </tr>
    <td>Brand</td>
      <td><label for="txt_brand"></label>
      <label for="sel_brand"></label>
            <select name="sel_brand" id="sel_brand">
            <option  >--Select--</option>
            <?php
			$selQry="select * from tbl_brand";
			$res=$Con->query($selQry);
			while($data=$res->fetch_assoc())
			{
				?>
                <option value="<?php echo $data['brand_id']?>"><?php echo $data['brand_name']?></option>
				<?php
			}
			?>
			
      </select></td>
    </tr>
    <td>Skintype</td>
      <td><label for="txt_skintype"></label>
        <label for="sel_skintype"></label>
      <select name="sel_skintype" id="sel_skintype">
      </select></td>
    </tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>Sno</td>
      <td>Name</td>
      <td>Description</td>
      <td>Photo</td>
      <td>Price</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$SelQry="select * from tbl_product";
	$row=$Con->query($SelQry);
	while($data=$row->fetch_assoc())
	{
		$i++
		?>
    <tr>
    <td><?php echo $i?></td>
    <td><?php echo $data['product_name']?></td>
    <td><?php echo $data['product_description']?></td>
    <td><img src="../Assets/Files/User/Photo/<?php echo $data['product_photo']?>" width="150" height="150"/></td>
    <td><?php echo $data['product_price']?></td>
   
    <td><a href="Product.php?did=<?php echo $data ['product_id']?>">Delete</a>
   
    <a href="Gallery.php?prid=<?php echo $data ['product_id']?>">Gallery</a>
    
    <a href="Stock.php?prid=<?php echo $data['product_id']?>">Stock</a>
    <a href="Offer.php?pid=<?php echo $data['product_id']?>">Add offer</a>
    
    
    
    
   
    </tr>
    </td>
    <?php
	}
	?>
     
    
  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>