<?php
include("../Assets/Connection/Connection.php");

$pid="";
$disid="";
$pname="";
if(isset($_POST['btn_submit']))
{
	$district=$_POST['sel_district'];
	$placename=$_POST['txt_place'];
	$pid=$_POST['txt_id'];
	if($id=="")
	{
	$insQry="insert into tbl_place(district_id,place_name)values('".$district."','".$placename."')";
	if($Con->query($insQry))
	{
        ?>
		<script>
		alert("inserted");
		window.location="Place.php";
		</script>
        <?php
	}
}
else
{
	$UpQry="update tbl_place set place_name='".$placename."',district_id='".$district."' where place_id='".$pid."'";
	if($Con->query($UpQry))
	{
		?>
		<script>
		alert("Updated");
		windo.location="Place.php";
		</script>
		<?php
	}
}
}
if(isset($_GET['did']))
{
	$delQry="delete from tbl_place where place_id='".$GET['did']."'";
	if($Con->query($delQry))
	?>
	<script>
	alert("deleted");
	window.location="place.php"
	</script>
	<?php
}
if(isset($_GET['eid']))
{
	$SelQry="select * from tbl_place where place_id='".$_GET['eid']."'";
	$row=$Con->query($SelQry);
	$editdata=$row->fetch_assoc();
	$pname=$editdata['place_name'];
	$pid=$editdata['place_id'];
	$disid=$editdata['district_id'];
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
<h1>Place</h1>
  <table width="200" border="1">
    <tr>
      <td align="center">District</td>
      <td align="center"><label for="sel_district"></label>
      <select name="sel_district" id="sel_district">
      <option>Select District</option>
      <?php
	  $selQryd="select * from tbl_district";
	  $res=$Con->query($selQryd);
	  while($data=$res->fetch_assoc())
	  {
		  ?>
          <option
          <?php
		  if($disid=$data['district_id'])
		  {
			  echo "selected";
		  }
		  ?>
          value="<?php echo $data['district_id'] ?>"><?php echo $data['district_name']; ?></option>
          <?php
	  }
	  ?>
      </select></td>
      
    </tr>
    <tr>
      <td>Place</td>
      <td><label for="txt_place"></label>
      <input type="hidden" name="txt_id" value="<?php echo $pid; ?>"/>
      <input type="text" name="txt_place" id="txt_place" value="<?php echo $pname; ?>"/>
      </td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        <input type="reset" name="txt_clear" id="txt_clear" values="Clear"/>
    </tr>
  </table>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>SLNo</td>
      <td><p>DistrictName</p></td>
      <td>PlaceName</td>
      <td>Action</td>
    </tr>
    <?php
	$SelQry="select * from tbl_place p inner join tbl_district d on p.district_id=d.district_id";
	$row=$Con->query($SelQry);
	$i=0;
	while($data=$row->fetch_assoc())
	{
		$i++;
		?>
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo $data['district_name']?></td>
      <td><?php echo $data['place_name']?></td>
      <td>
      <a href="Place.php?did=<?php echo $data['place_id']?>">delete</a>
      <a href="Place.php?eid=<?php echo $data['place_id']?>">edit</a>
      </td>
    </tr>
    <?php
	}
	?>
  </table>
</form>
</body>
</html>