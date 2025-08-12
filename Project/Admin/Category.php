<?php
include("../Assets/Connection/Connection.php");
$cname="";
$cid="";
if(isset($_POST['btn_submit']))
{
	$categoryname=$_POST['txt_category'];
	$cid=$_POST['txt_id'];
	if($cid =="")
	{
	$insQry="insert into tbl_category(category_name)value('".$categoryname."')";
	if($Con->query($insQry))
	{
		//echo "inserted";
	?>
	<script>
	alert("inserted");
	window.location="Category.php";
	</script>
	<?php
	}
}
else
{
	$UpQry="update tbl_category set category_name='".$categoryname."'where district_id='".$did."'";
	if($Con->query($UpQry))
	{
		?>
		<script>
		alert("Updated")
		window.location="Category.php";
		</script>
		<?php
	}
}
}

if(isset($_GET['Did']))
{
	$DelQry="delete from tbl_category where category_id='".$_GET['Did']."'";
	if($Con->query($DelQry))
	{
		?>
        <script>
		alert("Deleted")
		window.location="Category.php"
		</script>
        <?php
		
	}
	
}
if(isset($_GET['eid']))
{
	$SelQry="select * from tbl_category where category_id='".$_GET['eid']."'";
	$row=$Con->query($SelQry);
	$editdata=$row->fetch_assoc();
	$cname=$editdata['category_name'];
	$cid=$editdata['category_id'];
}
?>	
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>


<body>
<form id="form1" name="form1" method="post" action="">
<h1>Category</h1>
  <table width="200" border="1">
    <tr>
      <td>Category Name</td>
      <td><label for="txt_category"></label>
      <input type="text" name="txt_category" id="txt_category" values="<?php echo $cname ?>"/>
      <input type="hidden" name="txt_id" id="txt_id" values="<?php echo $cid ?>"/>
      </td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>SNo</td>
      <td>DistrictName</td>
      <td>Action</td>
    </tr>
    	<?php
	$SelQry="select * from tbl_category";
	$row=$Con->query($SelQry);
	$i=0;
	while($data=$row->fetch_assoc())
	{
		$i++;
		
		?>
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo $data['category_name']?></td>
      <td>
      <a href="Category.php?Did=<?php echo $data['category_id']?>">delete</a>
      <a href="Category.php?eid=<?php echo $data['category_id']?>">Edit</a>
      </td>
       </tr>
    <?php
	}
	?>
    </table>
  <p>&nbsp;</p>
</body>
</html>