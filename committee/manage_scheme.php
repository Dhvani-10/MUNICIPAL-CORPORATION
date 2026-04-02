<?php
$conn = mysqli_connect("localhost","root","","nmc");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

// ADD
if(isset($_POST['add'])){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $link = $_POST['link'];

    $q = "INSERT INTO schemes(title,description,link) VALUES('$title','$description','$link')";

    if(mysqli_query($conn,$q)){
        echo "<script>alert('Scheme Added Successfully'); window.location='manage_scheme.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// DELETE
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    if(mysqli_query($conn,"DELETE FROM schemes WHERE id='$id'")){
        echo "<script>alert('Deleted Successfully'); window.location='manage_scheme.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// EDIT FETCH
$edit_data = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $res = mysqli_query($conn,"SELECT * FROM schemes WHERE id='$id'");
    $edit_data = mysqli_fetch_assoc($res);
}

// UPDATE
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $link = $_POST['link'];

    $q = "UPDATE schemes SET title='$title', description='$description', link='$link' WHERE id='$id'";

    if(mysqli_query($conn,$q)){
        echo "<script>alert('Updated Successfully'); window.location='manage_scheme.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<html>
<head>
<title>Manage Schemes</title>

<link rel="stylesheet" href="style.css">

<style>
body{
    font-family: Arial;
    background:#f4f7fb;
}

.add-btn{
    display:block;
    width:200px;
    margin:10px auto;
    text-align:center;
    background:#28a745;
    color:white;
    padding:8px;
    border-radius:5px;
    text-decoration:none;
}

.form-box{
    background:white;
    padding:20px;
    width:400px;
    margin:20px auto;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

input, textarea{
    width:100%;
    padding:8px;
    margin-top:5px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    background:#007bff;
    color:white;
    border:none;
    padding:10px;
    width:100%;
    border-radius:5px;
    margin-top:10px;
}

table{
    width:90%;
    margin:20px auto;
    border-collapse:collapse;
    background:white;
}

th{
    background:#007bff;
    color:white;
}

td, th{
    padding:10px;
    text-align:center;
    border:1px solid #ddd;
}

a{
    text-decoration:none;
}

.edit{ color:green; }
.delete{ color:red; }
.link{ color:#007bff; }
</style>

</head>

<body>

<?php include("includes/header.php"); ?>
<?php include("includes/slider.php"); ?>

<h2 style="text-align:center;">Manage Schemes</h2>

<a href="manage_scheme.php" class="add-btn">+ Add New Scheme</a>

<div class="form-box">
<form method="post">

<input type="hidden" name="id" value="<?php echo $edit_data['id'] ?? ''; ?>">

<label>Title</label>
<input type="text" name="title" value="<?php echo $edit_data['title'] ?? ''; ?>" required>

<label>Description</label>
<textarea name="description" required><?php echo $edit_data['description'] ?? ''; ?></textarea>

<label>Link</label>
<input type="text" name="link" value="<?php echo $edit_data['link'] ?? ''; ?>" required><br></br>

<?php if($edit_data){ ?>
    <button type="submit" name="update">Update Scheme</button>
<?php } else { ?>
    <button type="submit" name="add">Add Scheme</button>
<?php } ?>

</form>
</div>

<table>
<tr>
<th>ID</th>
<th>Title</th>
<th>Description</th>
<th>Link</th>
<th>Action</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM schemes ORDER BY id DESC");

while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['description']; ?></td>

<td>
<a href="<?php echo $row['link']; ?>" target="_blank" class="link">Open</a>
</td>

<td>
<a href="?edit=<?php echo $row['id']; ?>" class="edit">Edit</a> |
<a href="?delete=<?php echo $row['id']; ?>" class="delete" onclick="return confirm('Delete?')">Delete</a>
</td>

</tr>

<?php } ?>

</table>

<?php include("includes/footer.php"); ?>

</body>
</html>