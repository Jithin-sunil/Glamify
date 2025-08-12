<?php
include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST['btn_submit']))
{
	$oldpassword=$_POST['txt_oldpassword'];
	$newpassword=$_POST['txt_newpassword'];
	$confirmpassword=$_POST['txt_confirmpassword'];

$SelQry="select seller_password from tbl_seller where seller_id='".$_SESSION['sid']."'";
$row=$Con->query($SelQry);
$data=$row->fetch_assoc();
if($data['seller_password']==$oldpassword)
{
	if($new==$confirm)
	{
		$sid=$_SESSION['sid'];
		$upQry="update tbl_seller set seller_password='".$new."'where seller_id='".$sid."'";
		if($Con->query($upQry))
		{
			?>
            <script>
			alert("password changed successfully");
			window.location="Myprofile.php";
			</script>
            <?php
		}
	}
	else
	{
		echo "New password do not match";
	}
}
else
{
	echo "Enter wrong password";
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
<h1>Changepassword</h1>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Old password</td>
      <td><label for="txt_old password"></label>
      <input type="text" name="txt_oldpassword" id="txt_oldpassword" /></td>
    </tr>
    <tr>
      <td>New password</td>
      <td><label for="txt_newpassword"></label>
      <input type="text" name="txt_newpassword" id="txt_newpassword" /></td>
    </tr>
    <tr>
      <td>Confirm password</td>
      <td><label for="txt_confirmpassword"></label>
      <input type="text" name="txt_confirmpassword" id="txt_confirmpassword" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>