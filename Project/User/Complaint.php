<?php
$complaintcontent="";
$complainttitle="";
$complaintid="";
include("../Assets/Connection/Connection.php");
session_start();
if(isset($_SESSION['user_id']))
{
	$user_id=$_SESSION['user_id'];
}
if(isset($_POST['btn_submit']))
{
	$complaintid=$_POST['txt_id'];
	$complainttitle=$_POST['txt_title'];
	$complaintcontent=$_POST['txt_content'];
	if($complaintid=="")
	{
		$insQry="insert into tbl_complaint(complaint_title,complaint_content,user_id)values('".$complainttitle."','".$complaintcontent."','".$userid."')";
		if($Con->query($insQry))
		{
			?>
            <script>
			alert("inserted");
			window.location="Complaint.php";
			</script>
            <?php
		}
	}
	else
	{
		$upQry="update tbl_complaint set complaint_content='".$complaintcontent."',complaint_title='".$complainttitle."'where complaint_id='".$cid."'";
		if($Con->query($upQry))
		{
			?>
            <script>
			alert("updated");
			window.location="Complaint.php";
			</script>
            <?php
		}
	}
}
if(isset($_GET["did"]))
{
	$delQry="delete from tbl_complaint where complaint_id='".$_GET['did']."'";
	if($Con->query($delQry))
	?>
	<script>
	window.loctaion="Complaint.php";
	</script>
    <?php
}
if(isset($_GET['eid']))
{
	$SelQry="select * from tbl_complaint where complaint_id='".$_GET['eid']."'";
	$row=$Con->query($SelQry);
	$data=$row->fetch_assoc();
	$complaintid=$data['complaint_id'];
	$complainttitle=$data['complaint_title'];
	$complaintcontent=$data['complaint_content'];
}
	?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<h1>Complaint</h1>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Title</td>
      <td><label for="txt_title"></label>
      <input type="text" name="txt_title" id="txt_title" /></td>
    </tr>
    <tr>
      <td>Content</td>
      <td><label for="txt_content"></label>
      <textarea name="txt_content" id="txt_content" cols="45"rows="5">
      <?php echo $complaintcontent?></textarea>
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
      <td>SINo</td>
      <td>Title</td>
      <td>Content</td>
      <td>Reply</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$SelQry="select * from tbl_complaint";
	$row=$Con->query($SelQry);
	while($data=$row->fetch_assoc())
	{
		$i++
		?>
        
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo $data['complaint_title']?></td>
      <td><?php echo $data['complaint_content']?></td>
      <td></td>
      <td><a href="Complaint.php?did=<?php echo $data['complaint_id']?>">Delete</a>
          <a href="Complaint.php?eid=<?php echo $data['complaint_id']?>">Edit</a></td>
    </tr>
    <?php
	}
	?>
  </table>
</form>
</body>
</html>