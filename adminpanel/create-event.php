<?php
session_start();
$conn = mysqli_connect("localhost","root","","nmc");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

$success="";
$error="";

if(isset($_POST['create_event'])){

    $title        = mysqli_real_escape_string($conn,$_POST['title']);
    $event_date   = $_POST['event_date'];
    $days         = intval($_POST['days']);
    $description  = mysqli_real_escape_string($conn,$_POST['description']);
    $organized_by = mysqli_real_escape_string($conn,$_POST['organized_by']);
    $event_for    = $_POST['event_for'];
    $min_age      = intval($_POST['min_age']);
    $max_age      = intval($_POST['max_age']);
    $location     = mysqli_real_escape_string($conn,$_POST['location']);
    $contact      = mysqli_real_escape_string($conn,$_POST['contact']);
    $email        = mysqli_real_escape_string($conn,$_POST['email']);

    if($min_age > $max_age){
        $error = "Minimum age cannot be greater than Maximum age!";
    } else {

        $insert = mysqli_query($conn,"INSERT INTO events 
        (title,event_date,days,description,organized_by,event_for,min_age,max_age,location,contact,email)
        VALUES 
        ('$title','$event_date','$days','$description','$organized_by','$event_for','$min_age','$max_age','$location','$contact','$email')");

        if($insert){
            $success = "Event Created Successfully!";
        } else {
            $error = "Something went wrong!";
        }
    }
}
?>

<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>

<style>
.content-area{
    display:flex;
    justify-content:center;
    align-items:flex-start;
    padding:60px 40px;
}

.event-card{
    width:100%;
    max-width:900px;
    background:#ffffff;
    padding:50px 70px;
    border-radius:18px;
    box-shadow:0 20px 50px rgba(0,0,0,0.08);
}

.event-card h2{
    text-align:center;
    margin-bottom:40px;
    font-weight:600;
}

.event-card label{
    font-weight:600;
    margin-bottom:6px;
    display:block;
}

.event-card input, 
.event-card select, 
.event-card textarea{
    width:100%;
    padding:14px;
    margin-bottom:22px;
    border:1px solid #dcdcdc;
    border-radius:10px;
    font-size:15px;
}

.event-card textarea{
    resize:none;
}

.event-row{
    display:flex;
    gap:25px;
}

.event-row .col{
    flex:1;
}

.event-card button{
    background:#0d6efd;
    color:#fff;
    padding:14px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
    width:100%;
}

.success{
    background:#d4edda;
    color:#155724;
    padding:14px;
    margin-bottom:25px;
    border-radius:8px;
}

.error{
    background:#f8d7da;
    color:#721c24;
    padding:14px;
    margin-bottom:25px;
    border-radius:8px;
}
</style>

<div class="event-card">

<h2>Create New Event</h2>

<?php if($success!=""){ echo "<div class='success'>$success</div>"; } ?>
<?php if($error!=""){ echo "<div class='error'>$error</div>"; } ?>

<form method="POST" id="eventForm">

<label>Event Title</label>
<input type="text" name="title" required minlength="3">

<div class="event-row">
<div class="col">
<label>Event Date</label>
<input type="date" name="event_date" id="event_date" required>
</div>

<div class="col">
<label>Days</label>
<input type="number" name="days" required min="1" max="30">
</div>
</div>

<label>Description</label>
<textarea name="description" rows="4" required minlength="10"></textarea>

<div class="event-row">
<div class="col">
<label>Organized By</label>
<input type="text" name="organized_by" required minlength="3">
</div>

<div class="col">
<label>Event For</label>
<select name="event_for" required>
<option value="">Select</option>
<option value="Adults">Adults</option>
<option value="Kids">Kids</option>
<option value="All">All</option>
</select>
</div>
</div>

<div class="event-row">
<div class="col">
<label>Minimum Age</label>
<input type="number" name="min_age" required min="6" max="60">
</div>

<div class="col">
<label>Maximum Age</label>
<input type="number" name="max_age" required min="6" max="60">
</div>
</div>

<label>Location</label>
<input type="text" name="location" required minlength="5">

<div class="event-row">
<div class="col">
<label>Contact Number</label>
<input type="text" name="contact" required pattern="[6-9][0-9]{9}">
</div>

<div class="col">
<label>Email</label>
<input type="email" name="email" required>
</div>
</div>

<button type="submit" name="create_event">
Create Event
</button>

</form>
</div>

<script>
// 🔥 FUTURE DATE ONLY
let today = new Date().toISOString().split("T")[0];
document.getElementById("event_date").setAttribute("min", today);

// 🔥 FORCE BROWSER VALIDATION (YELLOW POPUP)
document.getElementById("eventForm").addEventListener("submit", function(e) {

    if (!this.checkValidity()) {
        e.preventDefault();
        this.reportValidity(); // 👈 यही yellow popup दिखाएगा
    }

});
</script>

</body>
</html>