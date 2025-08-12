<?php
include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST['btn_submit']))
{
			$email=$_POST['txt_email'];
			$password=$_POST['txt_password'];
			
			$seladmin="select * from tbl_admin where admin_email='".$email."'and admin_password='".$password."'";
			$rowadmin=$Con->query($seladmin);
			
			$selseller="select * from tbl_seller where seller_email='".$email."'and seller_password='".$password."'";
			$rowseller=$Con->query($selseller);
			
			echo $seluser="select * from tbl_user where user_email='".$email."' and user_password='".$password."'";
			$rowuser=$Con->query($seluser);
			
		if($dataadmin=$rowadmin->fetch_assoc())
		{
				$_SESSION['aid']=$dataadmin['admin_id'];
				$_SESSION['aname']=$dataadmin['admin_name'];
				header("location:../Admin/Homepage.php");
			}
		else if($dataseller=$rowseller->fetch_assoc())
		{
				$_SESSION['sid']=$dataseller['seller_id'];
				$_SESSION['sname']=$dataseller['seller_name'];
				header("location:../Seller/Homepage.php");
		}
		else if($datauser=$rowuser->fetch_assoc())
		{
				$_SESSION['uid']=$datauser['user_id'];
				$_SESSION['name']=$datauser['user_name'];
				header("location:../User/Homepage.php");
		}
		else
		{
			?>
            <script>
			//alert("Invalid Login");
			//window.location="Login.php";
			</script>
            <?php
		}
}
?>





<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Glamify::Login</title>
</head>

<body>
<form id="form" name="form" method="post" action="">
<h1 align="center">Login</h1>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1" align="center">
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email" /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="text" name="txt_password" id="txt_password" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        <input type="submit" name="btn_cancel" id="btn_cancel" value="Cancel" />
      </div></td>
    </tr>
  </table>
</form>
<p>&nbsp;</p>
</body>
</html>