<?php
$name="";
$rollno="";
 $gender="";
 $dept="";
 $address="";
 $totalmark="";
 $percentage="";
 $grade="";
 
 
if(isset($_POST['btn_submit']))
{
	$firstname=$_POST['txt_firstname'];
	$lastname=$_POST['txt_lastname'];
	$name="$firstname" . "$lastname";
 $rollno=$_POST['txt_rollno'];
 $gender=$_POST['rb_gender'];
 $dept=$_POST['sel_dept'];
 $address=$_POST['txt_address'];
 $mark1=$_POST['txt_mark1'];
 $mark2=$_POST['txt_mark2'];
 $mark3=$_POST['txt_mark3'];
 $totalmark=$mark1+$mark2+$mark3;
 $percentage=($totalmark/300)*100;
 if($percentage>=90)
 {
	 $grade="A+";
 }
	 else if($percentage<=90)
	 {
		 $grade="B+";
	 }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>RankList</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>First Name</td>
      <td><label for="txt_firstname"></label>
        <input type="text" name="txt_firstname" id="txt_first name" /></td>
    </tr>
    <tr>
      <td>Last Name </td>
      <td><label for="txt_lastname"></label>
        <input type="text" name="txt_lastname" id="txt_last name" /></td>
    </tr>
    <tr>
      <td>Roll No</td>
      <td><label for="txt_rollno"></label>
      <input type="text" name="txt_rollno" id="txt_rollno" /></td>
    </tr>
    <tr>
    <td>Gender</td>
<td>
 			<input type="radio" name="rb_gender" id="rb_gender" value="Male">Male
      			<input type="radio" name="rb_gender" id"rb_gender2" value="Female">Female
                <label for="rb_gender2"></label>
                <label for="rb_gender"></label>
                </p></td>
	</tr>
    <tr>
      <td>Dept</td>
 		<td><label for="sel_dept"></label>
        <div align="center">
     			<select name="sel_Dept">
       				<option>--sel_dept--</option>
       				<option value="bcom">Bcom</option>
       				<option value="bca">BCA</option>
                    <option value="bba">BBA</option>
     			</select>
                </div>	      
  		</td>
    </tr>
    <tr>
      <td>Address</td>
      <td><label for="txt_address"></label>
      <input type="text" name="txt_address" id="txt_address" /></td>
    </tr>
    <tr>
      <td>Mark 1</td>
      <td>
      <label for="txt_mark 1"></label>
      <input type="text" name="txt_mark1" id="txt_mark 1" /></td>
    </tr>
    <tr>
      <td>Mark 2</td>
      <td><label for="txt_mark 2"></label>
      <input type="text" name="txt_mark2" id="txt_mark 2" /></td>
    </tr>
    <tr>
      <td>Mark 3</td>
      <td><label for="txt_mark 3"></label>
      <input type="text" name="txt_mark3" id="txt_mark 3" /></td>
    </tr>
    <tr>
    <td colspan="2">
    <div align="center">
    <div align="center">
      <input type="submit" name="btn_submit" value="Submit">
      <input type="reset"  name="btn_reset"  value="Cancel">
    </td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td width="97">Name</td>
      <td width="87"><?php echo $name ?></td>
      </tr>
    <tr>
      <td>Roll no</td>
      <td><?php echo $rollno ?></td>
    </tr>
    <tr>
      <td>Gender</td>
      <td><?php echo $gender ?></td>
    </tr>
    <tr>
      <td>Dept</td>
      <td><?php echo $dept ?></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><?php echo $address ?></td>
    </tr>
    <tr>
      <td>Total Marks</td>
      <td><?php echo $totalmark ?></td>
    </tr>
    <tr>
      <td>Percentage</td>
      <td><?php echo $percentage ?></td>
    </tr>
    <tr>
      <td>Grade</td>
      <td><?php echo $grade ?></td>
    </tr>
  </table>
  
</form>
</body>
</html> 