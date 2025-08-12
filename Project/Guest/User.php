<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$password=$_POST['txt_password'];
	$contact=$_POST['txt_contact'];
	$address=$_POST['txt_address'];
	$skintype=$_POST['txt_skintype'];
	{
	$insQry="insert into tbl_user(user_name,user_email,user_password,user_contact,user_address,skintype_id)value('".$name."','".$email."','".$password."','".$contact."','".$address."','".$skintype."')";
	if($Con->query($insQry))
	{
		?>
        <script>
		alert("inserted");
		window.location="User.php";
		</script>
        <?php
	}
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
<h1>UserRegistration</h1>


<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
    
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name"></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email"></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><label for="txt_contact"></label>
      <input type="text" name="txt_contact" id="txt_contact"></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><label for="txt_address"></label>
      <input type="text" name="txt_address" id="txt_address"></td>
    </tr>
    <tr>
      <td>Skintype</td>
      <td><label for="txt_skintype"></label>
       <select name="txt_skintype" id="txt_skintype">
          <option>Select Skintype</option>
       				
                    
     <?php
	  $selQry="select * from tbl_skintype";
	  $res=$Con->query($selQry);
	  while($data=$res->fetch_assoc())
	  {
		  ?>
          <option
          <?php
		  if($sid=$data['skintype_id'])
		  {
			  echo "selected";
		  }
		  ?>
          value="<?php echo $data['skintype_id'] ?>"><?php echo $data['skintype_name']; ?></option>
          <?php
	  }
	  ?>
      </select>
      </td>
      </tr>
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="text" name="txt_password" id="txt_password"></td>
   
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit">
      </div></td>
    </tr>
   
  </table>
</form>
</body>
</html>