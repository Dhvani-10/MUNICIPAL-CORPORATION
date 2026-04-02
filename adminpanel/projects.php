<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<?php
$conn = mysqli_connect("localhost","root","","nmc");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

$uploadDir = "../mainpanel/assets/img/projects/";

/* DELETE */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    mysqli_query($conn,"DELETE FROM projects WHERE id='$id'");
    echo "<script>window.location='projects.php';</script>";
    exit();
}

/* INSERT */
if(isset($_POST['insert'])){

    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $short_desc = mysqli_real_escape_string($conn,$_POST['short_desc']);
    $full_desc = mysqli_real_escape_string($conn,$_POST['full_desc']);

    $image1="";
    $image2="";
    $image3="";

    if(!empty($_FILES['image1']['name'])){
        $image1 = time()."_1_".$_FILES['image1']['name'];
        move_uploaded_file($_FILES['image1']['tmp_name'],$uploadDir.$image1);
    }

    if(!empty($_FILES['image2']['name'])){
        $image2 = time()."_2_".$_FILES['image2']['name'];
        move_uploaded_file($_FILES['image2']['tmp_name'],$uploadDir.$image2);
    }

    if(!empty($_FILES['image3']['name'])){
        $image3 = time()."_3_".$_FILES['image3']['name'];
        move_uploaded_file($_FILES['image3']['tmp_name'],$uploadDir.$image3);
    }

    $query="INSERT INTO projects(title,category,short_desc,full_desc,image1,image2,image3)
            VALUES('$title','$category','$short_desc','$full_desc','$image1','$image2','$image3')";

    mysqli_query($conn,$query);

    echo "<script>window.location='projects.php';</script>";
    exit();
}

/* UPDATE */
if(isset($_POST['update'])){

    $id=$_POST['id'];

    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $short_desc = mysqli_real_escape_string($conn,$_POST['short_desc']);
    $full_desc = mysqli_real_escape_string($conn,$_POST['full_desc']);

    $update="UPDATE projects SET
            title='$title',
            category='$category',
            short_desc='$short_desc',
            full_desc='$full_desc'";

    if(!empty($_FILES['image1']['name'])){
        $image1=time()."_1_".$_FILES['image1']['name'];
        move_uploaded_file($_FILES['image1']['tmp_name'],$uploadDir.$image1);
        $update.=", image1='$image1'";
    }

    if(!empty($_FILES['image2']['name'])){
        $image2=time()."_2_".$_FILES['image2']['name'];
        move_uploaded_file($_FILES['image2']['tmp_name'],$uploadDir.$image2);
        $update.=", image2='$image2'";
    }

    if(!empty($_FILES['image3']['name'])){
        $image3=time()."_3_".$_FILES['image3']['name'];
        move_uploaded_file($_FILES['image3']['tmp_name'],$uploadDir.$image3);
        $update.=", image3='$image3'";
    }

    $update.=" WHERE id='$id'";

    mysqli_query($conn,$update);

    echo "<script>window.location='projects.php';</script>";
    exit();
}
?>

<style>
 /* ====== Body ====== */ 
 body { 
    background: #eef2f7; 
    font-family: 'Segoe UI', sans-serif; 
    margin: 0;
    padding: 20px; 
} 
    
/* ====== Page Title ====== */ 

.page-title { 
    font-size: 24px; 
    font-weight: 600; 
    color: #1e3a8a; 
    margin-bottom: 20px; 
} 

/* ====== Card Box ====== */ 

.card-box { 
    background: #fff; 
    padding: 25px; 
    border-radius: 12px; 
    box-shadow: 0 6px 20px rgba(0,0,0,0.08); m
    argin-bottom: 30px; 
    border-left: 5px solid #2563eb; 
} 

/* ====== Labels ====== */ 

label { 
    font-weight: 600; 
    margin-bottom: 6px; 
    display: block; 
    color: #374151; 
} 

/* ====== Inputs & Textareas ====== */ 

.form-control { 
    width: 100%; 
    padding: 10px 12px; 
    border: 1px solid #d1d5db; 
    border-radius: 8px; 
    margin-bottom: 18px; 
    transition: 0.3s; 
    font-size: 14px; 
} 

.form-control:focus { 
    border-color: #2563eb; 
    box-shadow: 0 0 0 3px rgba(37,99,235,0.15); 
    outline: none; 
} 
        
/* ====== Buttons ====== */ 
.btn-blue { 
    background: #2563eb; 
    color: #fff; 
    padding: 10px 20px; 
    border-radius: 8px; 
    border: none; 
    font-weight: 500; 
    cursor: pointer; 
    transition: 0.3s; 
} 

.btn-blue:hover { 
    background: #1e40af; 
} 

.btn-secondary { 
    background: #6b7280; 
    color: #fff; 
    padding: 10px 18px; 
    border-radius: 8px; 
    text-decoration: none; 
    display: inline-block; 
    margin-left: 10px; 
} 

.btn-warning { 
    background: #f59e0b; 
    color: #fff; 
    padding: 6px 12px; 
    border-radius: 6px; 
    text-decoration: none; 
    font-size: 13px; 
} 

.btn-warning:hover { 
    background: #d97706; 
} 

.btn-danger { 
    background: #ef4444; 
    color: #fff; 
    padding: 6px 12px; 
    border-radius: 6px; 
    text-decoration: none; 
    font-size: 13px; 
} 

.btn-danger:hover { 
    background: #dc2626; 
} 

/* ====== Table ====== */ 

.table { 
    width: 100%; 
    border-collapse: collapse; 
    background: #fff; 
    border-radius: 12px; 
    overflow: hidden; 
    box-shadow: 0 6px 20px rgba(0,0,0,0.08); 
} 

.table thead { 
    background: #2563eb; 
    color: #fff; 
} 

.table th, .table td { 
    padding: 12px 15px; 
    text-align: left; 
    font-size: 14px; 
    vertical-align: middle; 
} 

.table tbody tr { 
    border-bottom: 1px solid #e5e7eb; 
    transition: 0.2s; 
} 

.table tbody tr:hover { 
    background: #f1f5f9; 
} 

.table img { 
    border-radius: 8px; 
    margin-right: 5px; b
    order: 1px solid #ddd; 
    width: 50px; 
    height: auto; 
    object-fit: cover; 
} 

</style>

<h4 class="page-title">Manage Projects</h4>
<a href="projects.php?add=1" class="btn-blue">+ Add Project</a>
<br><br>

<?php
if(isset($_GET['add']) || isset($_GET['edit'])){
    $title = $category = $short_desc = $full_desc = $id = "";

    if(isset($_GET['edit'])){
        $id = $_GET['edit'];
        $data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM projects WHERE id='$id'"));
        $title = $data['title'];
        $category = $data['category'];
        $short_desc = $data['short_desc'];
        $full_desc = $data['full_desc'];
    }
?>

<div class="card-box">
<form method="post" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $id; ?>">

<label>Title</label>
<input type="text" name="title" value="<?php echo $title; ?>" 
required pattern="[A-Za-z0-9() ]{3,100}" title="3 to 100 characters only"
class="form-control">

<label>Category</label>
<select name="category" class="form-control" required>
<option value="">Select Category</option>
<option value="filter-construction" <?php if($category=="filter-construction") echo "selected"; ?>>Construction</option>
<option value="filter-remodeling" <?php if($category=="filter-remodeling") echo "selected"; ?>>Remodeling</option>
<option value="filter-repairs" <?php if($category=="filter-repairs") echo "selected"; ?>>Repairs</option>
<option value="filter-design" <?php if($category=="filter-design") echo "selected"; ?>>Design</option>
</select>

<label>Short Description</label>
<textarea name="short_desc" class="form-control"
required minlength="10" title="Minimum 10 characters"><?php echo $short_desc; ?></textarea>

<label>Full Description</label>
<textarea name="full_desc" class="form-control"
required minlength="20" title="Minimum 20 characters"><?php echo $full_desc; ?></textarea>

<label>Image 1</label>
<input type="file" name="image1" class="form-control" accept="image/*" required>

<label>Image 2</label>
<input type="file" name="image2" class="form-control" accept="image/*">

<label>Image 3</label>
<input type="file" name="image3" class="form-control" accept="image/*">

<br>
<?php if(isset($_GET['edit'])){ ?>
<button type="submit" class="btn-blue">Update Project</button>
<input type="hidden" name="update" value="1">
<?php } else { ?>
<button type="submit" class="btn-blue">Add Project</button>
<input type="hidden" name="insert" value="1">
<?php } ?>
<a href="projects.php" class="btn btn-secondary">Cancel</a>
</form>
</div>

<?php } ?>

<!-- ✅ THIS WAS MISSING (NOW ADDED) -->
<table class="table">
<thead>
<tr>
<th>ID</th>
<th>Title</th>
<th>Category</th>
<th>Short Description</th>
<th>Full Description</th>
<th>Images</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php
$result = mysqli_query($conn,"SELECT * FROM projects ORDER BY id DESC");
while($row = mysqli_fetch_assoc($result)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['category']; ?></td>
<td><?php echo strlen($row['short_desc'])>50 ? substr($row['short_desc'],0,50)."..." : $row['short_desc']; ?></td>
<td><?php echo strlen($row['full_desc'])>50 ? substr($row['full_desc'],0,50)."..." : $row['full_desc']; ?></td>
<td>
<?php
if($row['image1']!="") echo '<img src="../mainpanel/assets/img/projects/'.$row['image1'].'" width="50">';
if($row['image2']!="") echo '<img src="../mainpanel/assets/img/projects/'.$row['image2'].'" width="50">';
if($row['image3']!="") echo '<img src="../mainpanel/assets/img/projects/'.$row['image3'].'" width="50">';
?>
</td>
<td>
<a href="projects.php?edit=<?php echo $row['id']; ?>" class="btn-warning">Edit</a>
<a href="projects.php?delete=<?php echo $row['id']; ?>" class="btn-danger" onclick="return confirm('Delete this project?')">Delete</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>