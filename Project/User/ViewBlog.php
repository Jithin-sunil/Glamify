<?php
include("../Assets/Connection/Connection.php");
session_start();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<h1>ViewBlog</h1>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
  
    <tr>
      <td>SNo</td>
      <td>Title</td>
      <td>Content</td>
      <td>Skintype</td>
      <td>File</td>
    </tr>
    
    <?php
	$i=0;
	$SelQry = "select * from tbl_blog b inner join tbl_skintype s on s.skintype_id=b.skintype_id ";  
	$row=$Con->query($SelQry);
	while($data=$row->fetch_assoc())
	
	{
		$i++
		?>
        
        
        
        
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo $data['blog_title']?></td>
      <td><?php echo $data['blog_content']?></td>
      <td><?php echo $data['skintype_name']?></td>
      <td><img src="../Assets/File/Blog/<?php echo $data['blog_file']?>" width="150" height="150"/></td>
    </tr>
    
    <?php
	}
	?>
    
  </table>
</form>
</body>
</html>