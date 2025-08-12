<?php
$result="";

if(isset($_POST['btn_plus']))
{
	$number1=$_POST['txt_number1'];
	$number2=$_POST['txt_number2'];
	$result=$number1+$number2;
}
if(isset($_POST['btn_sub']))
{
	$number1=$_POST['txt_number1'];
	$number2=$_POST['txt_number2'];
	$result=$number1-$number2;
}
if(isset($_POST['btn_div']))
{
	$number1=$_POST['txt_number1'];
	$number2=$_POST['txt_number2'];
	$result=$number1/$number2;
}
if(isset($_POST['btn_mul']))
{
	$number1=$_POST['txt_number1'];
	$number2=$_POST['txt_number2'];
	$result=$number1*$number2;
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Calculator</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td width="95">Number 1</td>
      <td width="89"><label for="txt_number 1"></label>
      <input type="text" name="txt_number1" id="txt_number1" /></td>
    </tr>
    <tr>
      <td>Number 2</td>
      <td><label for="txt_number 2"></label>
      <input type="text" name="txt_number2" id="txt_number2" /></td>
    </tr>
    <tr>
    <td height="25" colspan="2">
     
      <div align="center">
        <input type="submit" name="btn_plus" id="btn_plus" value="+" />
        <input type="submit" name="btn_sub" id="btn_sub" value="-" />
        <input type="submit" name="btn_div" id="btn_div" value="/" />
        <input type="submit" name="btn_mul" id="btn_mul" value="*" />
      </div>
      
    </tr>
    <tr>
      <td>Result</td>
      <td><?php echo $result ?></td>
    </tr>
  </table>
</form>
</body>
</html>