<?php
$conn = mysqli_connect("localhost","root","","nmc");
if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

$success = "";
$error = "";
$edit_id = "";
$edit_title = "";
$edit_description = "";

/* ------------------ ADD NOTICE ------------------ */
if(isset($_POST['add_notice'])){
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    if(empty($title) || empty($description)){
        $error = "Both Title and Description are required!";
    } else {
        $query = "INSERT INTO notice (title, description, created_at) 
                  VALUES ('$title','$description',NOW())";
        if(mysqli_query($conn,$query)){
            $success = "Notice added successfully!";
        } else {
            $error = "Database Error!";
        }
    }
}

/* ------------------ DELETE NOTICE ------------------ */
if(isset($_GET['delete_id'])){
    $del_id = $_GET['delete_id'];
    mysqli_query($conn,"DELETE FROM notice WHERE id='$del_id'");
    header("Location: notice_admin.php");
    exit();
}

/* ------------------ EDIT FETCH ------------------ */
if(isset($_GET['edit_id'])){
    $edit_id = $_GET['edit_id'];
    $result = mysqli_query($conn,"SELECT * FROM notice WHERE id='$edit_id'");
    $data = mysqli_fetch_assoc($result);

    $edit_title = $data['title'];
    $edit_description = $data['description'];
}

/* ------------------ UPDATE NOTICE ------------------ */
if(isset($_POST['update_notice'])){
    $id = $_POST['notice_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    $update = "UPDATE notice SET 
               title='$title',
               description='$description'
               WHERE id='$id'";

    if(mysqli_query($conn,$update)){
        $success = "Notice updated successfully!";
        header("Location: notice_admin.php");
        exit();
    } else {
        $error = "Update failed!";
    }
}

$notices = mysqli_query($conn,"SELECT * FROM notice ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Manage Notices</title>

<style>
/* same CSS as before */
body{font-family: Arial;background:#f4f6f9;margin:0}
.container{width:85%;margin:40px auto}
.card{background:white;padding:20px;border-radius:8px;box-shadow:0 0 10px rgba(0,0,0,0.1);margin-bottom:20px}
input,textarea{width:100%;padding:10px;margin-top:5px;margin-bottom:15px;border:1px solid #ccc;border-radius:5px}
button{background:#007bff;color:white;padding:10px 20px;border:none;border-radius:5px;cursor:pointer}
button:hover{background:#0056b3}
table{width:100%;border-collapse:collapse;margin-top:15px}
table th,table td{border:1px solid #ddd;padding:10px;text-align:center}
table th{background:#007bff;color:white}
.btn-delete{background:#dc3545;color:white;padding:5px 10px;border-radius:4px;text-decoration:none}
.btn-edit{background:#28a745;color:white;padding:5px 10px;border-radius:4px;text-decoration:none;margin-right:5px}
.alert-success{background:#d4edda;color:#155724;padding:10px;margin-bottom:15px;border-radius:5px}
.alert-danger{background:#f8d7da;color:#721c24;padding:10px;margin-bottom:15px;border-radius:5px}
</style>

</head>
<body>
<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<div class="container">

<h3>Manage Notices</h3>

<?php if($success!=""){ ?><div class="alert-success"><?php echo $success; ?></div><?php } ?>
<?php if($error!=""){ ?><div class="alert-danger"><?php echo $error; ?></div><?php } ?>

<div class="card">
<form method="post">

<input type="hidden" name="notice_id" value="<?php echo $edit_id; ?>">

<label>Title</label>
<input type="text" name="title" value="<?php echo $edit_title; ?>" required>

<label>Description</label>
<textarea name="description" rows="4" required><?php echo $edit_description; ?></textarea>

<?php if($edit_id!=""){ ?>
<button type="submit" name="update_notice">Update Notice</button>
<?php } else { ?>
<button type="submit" name="add_notice">Add Notice</button>
<?php } ?>

</form>
</div>

<div class="card">
<h4>Existing Notices</h4>
<table>
<tr>
<th>ID</th>
<th>Title</th>
<th>Description</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($notices)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['title']); ?></td>
<td><?php echo htmlspecialchars($row['description']); ?></td>
<td><?php echo $row['created_at']; ?></td>
<td>
<a class="btn-edit" href="notice_admin.php?edit_id=<?php echo $row['id']; ?>">Edit</a>
<a class="btn-delete" href="notice_admin.php?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php } ?>

</table>
</div>

</div>
</body>
</html>