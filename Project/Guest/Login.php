<?php
include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST['btn_submit']))
{
	$email=$_POST['txt_email'];
	$password=$_POST['txt_password'];
	$selQry="select * from tbl_admin where admin_email='".$email."' and admin_password='".$password."'";
	$row=$Con->query($selQry);
	
	$SelQeury="select * from tbl_seller where seller_email='".$email."' and seller_password='".$password."'";
	$rrow=$Con->query($SelQeury);
	
	$SelectQuery="select * from tbl_user where user_email='".$email."' and user_password='".$password."'";
	$roww=$Con->query($SelectQuery);
	if($data=$row->fetch_assoc())
	{
		$_SESSION['aid']=$data['admin_id'];
		$_SESSION['aname']=$data['admin_name'];
		header("location:../Admin/Homepage.php");
	}
	else if($daata=$rrow->fetch_assoc())
	{
		
		$_SESSION['sid']=$daata['seller_id'];
		$_SESSION['sname']=$daata['seller_name'];
		header("location:../Seller/Homepage.php");
     }
		else if($dataaa=$roww->fetch_assoc())
		{
			$_SESSION['uid']=$dataaa['user_id'];
			$_SESSION['uname']=$dataaa['user_name'];
			header("location:../User/Homepage.php");
		}
	
	else
	{
		?>
        <script>
		alert("invalid login");
		window.location="Login.php";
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
<h1>Login</h1>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="email" name="txt_email" id="txt_email" placeholder="Enter Email" required="required" /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="password" name="txt_password" id="txt_password" placeholder="Enter Password" required="required" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
      <a href="Seller.php">NewSeller</a>/ <a href="User.php">NewUser</a>
      </td>
    </tr>
  </table>
</form>
</body>
</html>