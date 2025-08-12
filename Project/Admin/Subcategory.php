<?php
include("../Assets/Connection/Connection.php");
$categoryid="";
$subcategoryname="";
if(isset($_POST['btn_submit']))
{
	$categoryid=$_POST['sel_category'];
	$subcategoryname=$_POST['txt_subcategory'];
	$
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>CategoryName</td>
      <td><label for="txt_categoryname"></label>
      <input type="text" name="txt_categoryname" id="txt_categoryname" /></td>
    </tr>
    <tr>
      <td colspan="2">&nbsp;</td>
    </tr>
  </table>
</form>
</body>
</html>