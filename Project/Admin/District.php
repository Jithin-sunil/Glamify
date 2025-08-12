<?php
include("../Assets/Connection/Connection.php");
$dname="";
$did="";
if(isset($_POST['btn_submit']))
{
	$districtname=$_POST['txt_district'];
	$did=$_POST['txt_id'];
	if($did =="")
	{
		
	$insQry="insert into tbl_district(district_name)values('".$districtname."')";
	if($Con->query($insQry))
	{
		//echo"inserted";
		?>
        <script>
		alert("inserted")
		window.location="District.php"
		</script>
        <?php
		
	}
	}
else
{
	$UpQry="update tbl_district set district_name='".$districtname."'where district_id='".$did."'";
	if($Con->query($UpQry))
	{
		?>
		<script>
		alert("Updated")
		window.location="District.php";
		</script>
		<?php
	}
}
}

if(isset($_GET['Did']))
{
	$DelQry="delete from tbl_district where district_id='".$_GET['Did']."'";
	if($Con->query($DelQry))
	{
		?>
        <script>
		alert("Deleted")
		window.location="District.php"
		</script>
        <?php
		
	}
	
}
if(isset($_GET['eid']))
{
	$SelQry="select * from tbl_district where district_id='".$_GET['eid']."'";
	$row=$Con->query($SelQry);
	$editdata=$row->fetch_assoc();
	$dname=$editdata['district_name'];
	$did=$editdata['district_id'];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>District</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
<h1>District</h1>
  <table width="200" border="1">
    <tr>
      <td>DistrictName</td>
      <td><label for="txt_district"></label>
      <input type="text" name="txt_district" id="txt_district" values="<?php echo $dname?>" />
	  <input type="hidden" name="txt_id" id="txt_id" value="<?php echo $did?>"/>
	  </td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  </form>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>SNo</td>
      <td>DistrictName</td>
      <td>Action</td>
    </tr>
	<?php
	$SelQry="select * from tbl_district";
	$row=$Con->query($SelQry);
	$i=0;
	while($data=$row->fetch_assoc())
	{
		$i++;
		
		?>
    
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo $data['district_name']?></td>
      <td>
		<a href="District.php?Did=<?php echo $data['district_id']?>">delete</a>
        <a href="District.php?eid=<?php echo $data['district_id']?>">Edit</a>
      </td>
    </tr>
    <?php
	}
	?>
  </table>
  <p>&nbsp;</p>
</body>
</html>
