<?php
include("../Assets/Connection/Connection.php");

if(isset($_POST['btn_submit']))
{
	$title=$_POST['txt_title'];
	$content=$_POST['txt_content'];
	$file=$_FILES['file_photo']['name'];
	$path=$_FILES['file_photo']['tmp_name'];
	move_uploaded_file($path,"../Assets/File/Blog/".$file);
	$skintype=$_POST['sel_skintype'];
	
	$insQry="insert into tbl_blog(skintype_id,blog_title,blog_content,blog_file)values('".$skintype."','".$title."','".$content."','".$file."')";
	if($Con->query($insQry))
	{
        ?>
		<script>
		alert("inserted");
		window.location="Blog.php";
		</script>
        <?php
	}
}

if(isset($_GET['bid']))
{
	$DelQry="delete from tbl_blog where blog_id='".$_GET['bid']."'";
	if($Con->query($DelQry))
	{
		?>
	 <script>
        alert("Deleted");
		window.location="Blog.php";
		</script>
        <?php	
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
<h1>Blog</h1>
<form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
  <table width="200" border="1">
    <tr>
      <td>Title</td>
      <td><label for="txt_title"></label>
        <label for="txt_title2"></label>
        <input type="text" name="txt_title" id="txt_title2" />
      </tr>
    <tr>
      <td>Content</td>
      <td><label for="txt_content"></label>
      <textarea name="txt_content" id="txt_content" cols="45" rows="5"></textarea></td>
    </tr>
    <tr>
      <td>Skintype</td>
      <td><label for="sel_skintype"></label>
                    <select name="sel_skintype" id="sel_skintype">
            <option  >--Select--</option>
            <?php
			$selQry="select * from tbl_skintype";
			$res=$Con->query($selQry);
			while($data=$res->fetch_assoc())
			{
				?>
                <option value="<?php echo $data['skintype_id']?>"><?php echo $data['skintype_name']?></option>
				<?php
			}
			?>
			
      </select></td>
    </tr>
    <tr>
      <td>File</td>
      <td><label for="file_field"></label>
      <input type="file" name="file_photo" id="file_photo" /></td>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      
    </tr>
    <tr>
      
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <td>SNo</td>
      <td>Title</td>
      <td>Content</td>
      <td>Skintype</td>
      <td>File</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
    $selQry="select * from tbl_blog b inner join tbl_skintype s on s.skintype_id=b.skintype_id";
    $row=$Con->query($selQry);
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
      <td>
      <a href="Blog.php?bid=<?php echo $data['blog_id']?>">delete</a>
</td>
        </tr>
    <?php
	}
	
	?>
  </table>
   <p>&nbsp;</p>
</body>
</html>