<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
{
	$adminname=$_POST['txt_name'];
	$adminemail=$_POST['txt_email'];
	$adminpassword=$_POST['txt_password'];
	
	{
	$insQry="insert into tbl_admin(admin_name,admin_email,admin_password)value('".$adminname."','".$adminemail."','".$adminpassword."')";
	if($Con->query($insQry))
	{
		//echo "inserted";
		?>
        <script>
		alert("inserted");
		window.location="Admin.php";
		</script>
        <?php
	}
}

if(isset($_GET['Did']))
{
	$DelQry="delete from tbl_admin where admin_id='".$_GET['Did']."'";
	if($Con->query($DelQry))
	{
		?>
        <script>
		alert("Deleted")
		window.location="Admin.php"
		</script>
        <?php
		
	}
}
if(isset($_GET['eid']))
{
	$SelQry="select * from tbl_district where district_id='".$_GET['eid']."'";
}
?>
		
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>district</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
<h1>Admin</h1>
  <table width="200" border="1">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" values="<?php echo $aname?>"/>
      <input type="hidden" name="txt_id" id="txt_id" value="<?php echo $aid?>"/>
      </td>
      </tr>
     <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email" values="<?php echo $email?>"/>
      </td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="text" name="txt_password" id="txt_password" values="<?php echo $password?>"/>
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
      <td>SNo</td>
      <td>DistrictName</td>
      <td>Action</td>
    </tr>
    <?php
	$SelQry="select * from tbl_admin";
	$row=$Con->query($SelQry);
	$i=0;
	while($data=$row->fetch_assoc())
	{
		$i++;
		
		?>
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo $data['admin_name']?></td>
       <td><?php echo $data['admin_email']?></td>
        <td><?php echo $data['admin_password']?></td>
      <td>
      <a href="Admin.php?Did=<?php echo $data['admin_id']?>">delete</a>
        <a href="Admin.php?eid=<?php echo $data['admin_id']?>">Edit</a>
      </td>
    </tr>
    <?php
	}
}
	?>
    <tr>
  </table>
 </form>
</body>
</html>
