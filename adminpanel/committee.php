<?php
$conn = mysqli_connect("localhost","root","","nmc");
if(!$conn){ die("Connection Failed: ".mysqli_connect_error()); }

// Initialize variables for edit
$edit_id = 0;
$edit_name = '';
$edit_designation = '';
$edit_department = '';
$edit_role_description = '';
$edit_status = '';
$msg = '';

// Add / Update member
if(isset($_POST['submit'])){
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $designation = mysqli_real_escape_string($conn,$_POST['designation']);
    $department = mysqli_real_escape_string($conn,$_POST['department']);
    $role_description = mysqli_real_escape_string($conn,$_POST['role_description']);
    $status = mysqli_real_escape_string($conn,$_POST['status']);

    if(isset($_POST['edit_id']) && !empty($_POST['edit_id'])){
        $edit_id = intval($_POST['edit_id']);
        $update = mysqli_query($conn,"UPDATE committee_members SET 
            name='$name',
            designation='$designation',
            department='$department',
            role_description='$role_description',
            status='$status'
            WHERE id='$edit_id'");
        $msg = $update ? "Member updated successfully!" : "Error updating member: ".mysqli_error($conn);
    } else {
        $insert = mysqli_query($conn,"INSERT INTO committee_members 
            (name, designation, department, role_description, status)
            VALUES ('$name','$designation','$department','$role_description','$status')");
        $msg = $insert ? "Member added successfully!" : "Error adding member: ".mysqli_error($conn);
    }
}

// Delete member
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn,"DELETE FROM committee_members WHERE id='$id'");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Edit member request
if(isset($_GET['edit'])){
    $edit_id = intval($_GET['edit']);
    $res = mysqli_query($conn,"SELECT * FROM committee_members WHERE id='$edit_id'");
    if(mysqli_num_rows($res)==1){
        $row = mysqli_fetch_assoc($res);
        $edit_name = $row['name'];
        $edit_designation = $row['designation'];
        $edit_department = $row['department'];
        $edit_role_description = $row['role_description'];
        $edit_status = $row['status'];
    }
}

// Fetch all members
$members = mysqli_query($conn,"SELECT * FROM committee_members ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Committee Members</title>
<style>
body{
    font-family: Arial, sans-serif;
    background:#f4f6f9;
    margin:0;
    padding:0;
}
h2{
    text-align:center;
    margin:20px 0;
    color:#333;
}

/* Form Styling */
.form-container{
    width:60%;
    max-width:700px;
    margin:20px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 6px 15px rgba(0,0,0,0.1);
}

.form-container label{
    display:block;
    margin-top:15px;
    font-weight:bold;
    color:#333;
}

.form-container input,
.form-container select,
.form-container textarea{
    width:100%;
    padding:10px;
    margin-top:5px;
    border-radius:5px;
    border:1px solid #ccc;
    font-size:14px;
}

.form-container button{
    margin-top:20px;
    background:#4CAF50;
    color:white;
    padding:10px 20px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;
}

.form-container button:hover{
    background:#45a049;
}

.msg{
    width:60%;
    max-width:700px;
    margin:10px auto;
    text-align:center;
    color:green;
    font-weight:bold;
}

/* Table Styling */
.table-container{
    width:90%;
    margin:30px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 6px 15px rgba(0,0,0,0.1);
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th, table td{
    padding:12px;
    text-align:left;
    border-bottom:1px solid #ddd;
    font-size:14px;
}

table th{
    background:#f4f6f9;
}

.action-btn{
    background:#2196F3;
    color:white;
    padding:5px 10px;
    border:none;
    border-radius:5px;
    text-decoration:none;
    font-size:13px;
    margin-right:5px;
}

.action-btn:hover{
    background:#0b7dda;
}

.delete-btn{
    background:#f44336;
}

.delete-btn:hover{
    background:#da190b;
}
</style>
</head>
<body>

<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<h2>Committee Members - Admin Panel</h2>

<?php if(!empty($msg)){ echo "<div class='msg'>$msg</div>"; } ?>

<!-- Add / Edit Member Form -->
<div class="form-container">
    <form method="post">
        <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?>">

        <label for="name">Full Name:</label>
        <input type="text" id="name" name="name" placeholder="Enter Full Name" value="<?php echo htmlspecialchars($edit_name); ?>" required>

        <label for="designation">Designation:</label>
        <select id="designation" name="designation" required>
            <option value="">-- Select Designation --</option>
            <option value="Municipal Commissioner" <?php if($edit_designation=='Municipal Commissioner') echo 'selected'; ?>>Municipal Commissioner</option>
            <option value="Deputy Municipal Commissioner" <?php if($edit_designation=='Deputy Municipal Commissioner') echo 'selected'; ?>>Deputy Municipal Commissioner</option>
            <option value="Mayor" <?php if($edit_designation=='Mayor') echo 'selected'; ?>>Mayor / प्रमुख</option>
            <option value="Deputy Mayor" <?php if($edit_designation=='Deputy Mayor') echo 'selected'; ?>>Deputy Mayor / उप प्रमुख</option>
            <option value="Member" <?php if($edit_designation=='Member') echo 'selected'; ?>>Member / सदस्य</option>
            <option value="Standing Committee Chairperson" <?php if($edit_designation=='Standing Committee Chairperson') echo 'selected'; ?>>Standing Committee Chairperson</option>
        </select>

        <label for="department">Department / Wing:</label>
        <input type="text" id="department" name="department" placeholder="Enter Department" value="<?php echo htmlspecialchars($edit_department); ?>" required>

        <label for="role_description">Role Description:</label>
        <textarea id="role_description" name="role_description" placeholder="Enter Role / Responsibilities" required><?php echo htmlspecialchars($edit_role_description); ?></textarea>

        <label for="status">Status:</label>
        <select id="status" name="status" required>
            <option value="">-- Select Status --</option>
            <option value="Active" <?php if($edit_status=='Active') echo 'selected'; ?>>Active</option>
            <option value="Inactive" <?php if($edit_status=='Inactive') echo 'selected'; ?>>Inactive</option>
        </select>

        <button type="submit" name="submit"><?php echo $edit_id ? 'Update Member' : 'Add Member'; ?></button>
    </form>
</div>

<!-- Members Table -->
<div class="table-container">
    <table>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Designation</th>
            <th>Department</th>
            <th>Role</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php $i=1; while($row = mysqli_fetch_assoc($members)){ ?>
        <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['designation']; ?></td>
            <td><?php echo $row['department']; ?></td>
            <td><?php echo $row['role_description']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <a class="action-btn" href="?edit=<?php echo $row['id']; ?>">Edit</a>
                <a class="action-btn delete-btn" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>