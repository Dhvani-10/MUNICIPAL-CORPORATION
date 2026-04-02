<?php
$conn = mysqli_connect("localhost","root","","nmc");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

if(isset($_POST['add_department']))
{
    $dept_name = $_POST['dept_name'];
    $slug = strtolower(str_replace(" ","-", $dept_name));
    $short_desc = $_POST['short_description'];
    $full_desc = $_POST['full_description'];
    $head = $_POST['head_officer'];
    $contact = $_POST['contact_number'];
    $email = $_POST['email'];
    $address = $_POST['office_address'];
    $hours = $_POST['working_hours'];
    $services = $_POST['services'];
    $complaints = $_POST['complaint_types'];
    $status = $_POST['status'];

    $image = $_FILES['dept_image']['name'];
    $tmp_name = $_FILES['dept_image']['tmp_name'];
    move_uploaded_file($tmp_name,"uploads/".$image);

    $query = "INSERT INTO departments 
    (dept_name, dept_slug, dept_image, short_description, full_description, 
    head_officer, contact_number, email, office_address, working_hours, 
    services, complaint_types, status)
    
    VALUES 
    ('$dept_name','$slug','$image','$short_desc','$full_desc',
    '$head','$contact','$email','$address','$hours',
    '$services','$complaints','$status')";

    if(mysqli_query($conn,$query)){
        echo "<script>alert('Department Added Successfully');</script>";
    } else {
        echo "<script>alert('Error');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Department</title>

<style>
body{
    font-family: Arial, sans-serif;
    background:#f4f6f9;
    margin:0;
    padding:0;
}
.container{
    width:80%;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:8px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
h2{
    text-align:center;
    margin-bottom:30px;
}
.form-group{
    margin-bottom:20px;
}
label{
    display:block;
    font-weight:bold;
    margin-bottom:6px;
}
input, textarea, select{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
    font-size:14px;
}
textarea{
    resize:vertical;
    height:100px;
}
.add-btn{
    width:200px;
    background: linear-gradient(135deg, #0d3b66, #145da0);
    color:#ffffff;
    padding:12px 25px;
    border:none;
    border-radius:8px;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
}
.row{
    display:flex;
    gap:20px;
}
.col{
    flex:1;
}

/* 🔥 CUSTOM POPUP */
.error-popup {
    position: absolute;
    background: #fff8e1;
    border: 1px solid #f0ad4e;
    color: #333;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 13px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    z-index: 9999;
}
.error-popup::after {
    content: "";
    position: absolute;
    top: -6px;
    left: 10px;
    border-width: 6px;
    border-style: solid;
    border-color: transparent transparent #f0ad4e transparent;
}
</style>
</head>
<body>

<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<div class="container">
<h2>Add Department</h2>

<form method="POST" enctype="multipart/form-data" id="deptForm">

<!-- SAME FIELDS (NO CHANGE) -->
<div class="form-group">
<label>Department Name</label>
<input type="text" name="dept_name" required minlength="5" maxlength="100" pattern="[A-Za-z ]+">
</div>

<div class="form-group">
<label>Department Image</label>
<input type="file" name="dept_image" required>
</div>

<div class="form-group">
<label>Short Description</label>
<textarea name="short_description" required minlength="10"></textarea>
</div>

<div class="form-group">
<label>Full Description</label>
<textarea name="full_description" required minlength="10"></textarea>
</div>

<div class="form-group">
<label>Head Officer</label>
<input type="text" name="head_officer" required minlength="3" pattern="[A-Za-z ]+">
</div>

<div class="form-group">
<label>Contact Number</label>
<input type="tel" name="contact_number" required pattern="[6-9][0-9]{9}">
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" required>
</div>

<div class="form-group">
<label>Office Address</label>
<textarea name="office_address" required minlength="10"></textarea>
</div>

<div class="form-group">
<label>Working Hours</label>
<input type="text" name="working_hours" required minlength="3">
</div>

<div class="form-group">
<label>Services</label>
<textarea name="services" required minlength="5"></textarea>
</div>

<div class="form-group">
<label>Complaint Types</label>
<textarea name="complaint_types" required minlength="5"></textarea>
</div>

<div class="form-group">
<label>Status</label>
<select name="status" required>
<option value="">Select Status</option>
<option value="Active">Active</option>
<option value="Inactive">Inactive</option>
</select>
</div>

<div class="form-group" style="text-align:center;">
<button type="submit" class="add-btn">Add Department</button>
</div>

</form>
</div>

<!-- 🔥 FINAL WORKING JS -->
<script>
document.getElementById("deptForm").addEventListener("submit", function(e){

    let fields = this.querySelectorAll("input, textarea, select");
    document.querySelectorAll(".error-popup").forEach(el => el.remove());

    for(let field of fields){

        let value = field.value.trim();

        if(field.hasAttribute("required") && value===""){
            showError(field, "Please fill out this field");
            e.preventDefault();
            return;
        }

        if(field.pattern && value!==""){
            let regex = new RegExp("^" + field.pattern + "$");
            if(!regex.test(value)){
                showError(field, "Please match the required format");
                e.preventDefault();
                return;
            }
        }

        if(field.minLength > 0 && value.length < field.minLength){
            showError(field, "Please enter more characters");
            e.preventDefault();
            return;
        }
    }

});

function showError(field, message){

    let popup = document.createElement("div");
    popup.className = "error-popup";
    popup.innerText = message;

    document.body.appendChild(popup);

    let rect = field.getBoundingClientRect();

    popup.style.top = (window.scrollY + rect.top - 45) + "px";
    popup.style.left = (window.scrollX + rect.left) + "px";

    field.focus();
}
</script>

</body>
</html>