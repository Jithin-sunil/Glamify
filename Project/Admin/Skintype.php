<?php
include("../Assets/Connection/Connection.php");
$sname="";
$sid="";
if(isset($_POST['btn_submit']))
{
	$skintypename=$_POST['txt_skintype'];
	$sid=$_POST['txt_id'];
	if($sid=="")
	{
		$insQry="insert into tbl_skintype(skintype_name)value('".$skintypename."')";
		
		if($Con->query($insQry))
	{
		//echo "inserted";
	?>
	<script>
	alert("inserted");
	window.location="Skintype.php";
	</script>
	<?php
	}
}
if(isset($_GET['sid']))
{
	$SelQry="select * from tbl_skintype where skintype_id='".$_GET['sid']."'";
	$row=$Con->query($SelQry);
	$editdata=$row->fetch_assoc();
	$sname=$editdata['skintype_name'];
	$sid=$editdata['skintype_id'];
}
if(isset($_GET['Did']))
$DelQry="delete from tbl_skintype where skintype_id='".$_GET['Did']."'";
	if($Con->query($DelQry))
	{
		?>
        <script>
		alert("Deleted")
		window.location="Skintype.php"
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
<h1>Skintype</h1>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Skintype</td>
      <td><label for="txt_skintype"></label>
      <input type="text" name="txt_skintype" id="txt_skintype" />
      <input type="hidden" name="txt_id" id="txt_id" value="<?php echo $sid?>"
      </td>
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
      <td>Skintype</td>
      <td>Action</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </table>
  <p>&nbsp;</p>
 
</form>
<p>&nbsp;</p>
</body>
</html>