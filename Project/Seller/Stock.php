<?php
include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST['btn_submit']))
{
	$stock=$_POST['txt_stock'];
	$insQry="insert into tbl_stock(stock_quantity,stock_date,product_id)values('".$stock."',curdate(),'".$_GET['prid']."')";
	if($Con->query($insQry));
	{
		?>
        <script>
		alert("inserted")
		window.location="Stock.php?prid=<?php echo $_GET['prid'];?>";
		</script>
        <?php
	}
}
if(isset($_GET['did']))
{
	$DelQry="delete from tbl_stock where stock_id='".$_GET['did']."'";
	if($Con->query($DelQry))
	{
		?>
        <script>
		alert("deleted");
		window.location="Stock.php?prid=<?php echo $_GET['did'];?>";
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
<h1>Stock</h1>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Stock</td>
      <td><label for="txt_stock"></label>
      <input type="text" name="txt_stock" id="txt_stock" /></td>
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
      <td>Stock</td>
      <td>Date</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$SelQry="select * from tbl_stock where product_id='".$_GET['prid']."'";
	$row=$Con->query($SelQry);
	while($data=$row->fetch_assoc())
	{
		$i++
		?>
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo $data['stock_date']?></td>
      <td><a href="Stock.php?did=<?php echo $data['stock_id']?>">Delete</a></td>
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