<?php
session_start();

$conn = mysqli_connect("localhost","root","","nmc");
if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

$messageType="";
$messageText="";

/* ================= DELETE (Public Only) ================= */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);

    $check = mysqli_query($conn,"SELECT newsfor FROM news WHERE newsid=$id");
    $rowCheck = mysqli_fetch_assoc($check);

    if($rowCheck && $rowCheck['newsfor']=="Public"){
        mysqli_query($conn,"DELETE FROM news WHERE newsid=$id");
        header("Location: committee-news.php?type=public&msg=deleted");
        exit();
    }
}

/* ================= UPDATE (Public Only) ================= */
if(isset($_POST['update'])){
    $id       = intval($_POST['newsid']);
    $newsdate = $_POST['newsdate'];
    $heading  = trim($_POST['heading']);
    $details  = trim($_POST['details']);

    mysqli_query($conn,"UPDATE news SET
        newsdate='$newsdate',
        heading='$heading',
        details='$details'
        WHERE newsid=$id AND newsfor='Public'
    ");

    header("Location: committee-news.php?type=public&msg=updated");
    exit();
}

/* ================= MESSAGE ================= */
if(isset($_GET['msg'])){
    if($_GET['msg']=="deleted"){
        $messageType="success";
        $messageText="Public News Deleted Successfully!";
    }
    if($_GET['msg']=="updated"){
        $messageType="success";
        $messageText="Public News Updated Successfully!";
    }
}

/* ================= EDIT FETCH ================= */
$editData=null;
if(isset($_GET['edit'])){
    $id=intval($_GET['edit']);
    $result=mysqli_query($conn,"SELECT * FROM news WHERE newsid=$id AND newsfor='Public'");
    $editData=mysqli_fetch_assoc($result);
}

/* ================= TYPE CHECK ================= */
$type = isset($_GET['type']) ? $_GET['type'] : 'public';
?>

<!DOCTYPE html>
<html>
<head>
<title>Committee Panel - News</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body{
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
    margin:0;
}

/* CENTER FIX */
.main-content{
    margin-left:230px;
    padding:40px 0;
    display:flex;
    justify-content:center;
}

/* MAIN BOX */
.box{
    width:75%;
    max-width:1100px;
    background:#fff;
    padding:35px;
    border-radius:12px;
    box-shadow:0 0 20px rgba(0,0,0,0.08);
}

/* FORM */
form{
    margin-top:25px;
}

form input, form textarea{
    width:100%;
    padding:12px;
    margin-bottom:18px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:15px;
}

form button{
    background:#27ae60;
    color:#fff;
    padding:12px 25px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-size:15px;
}

form button:hover{
    background:#219150;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:25px;
}

th,td{
    border:1px solid #ddd;
    padding:12px;
    text-align:left;
}

th{
    background:#27ae60;
    color:#fff;
}

.details-col{
    white-space:normal;
    word-break:break-word;
}

.action-link{
    color:#2980b9;
    font-weight:bold;
    text-decoration:none;
    margin-right:10px;
}

.action-link:hover{
    text-decoration:underline;
}
</style>
</head>
<body>

<?php include 'includes/header.php'; ?>
<?php include 'includes/slider.php'; ?>

<div class="box">

<?php if($type == "public"){ ?>

<h3 style="text-align:center;">Manage Public News</h3>

<?php if($editData){ ?>
<form method="POST">
<input type="hidden" name="newsid" value="<?php echo $editData['newsid']; ?>">

<label>Date</label>
<input type="date" name="newsdate" value="<?php echo $editData['newsdate']; ?>" required>

<label>Heading</label>
<input type="text" name="heading" value="<?php echo $editData['heading']; ?>" required>

<label>Details</label>
<textarea name="details" rows="5" required><?php echo $editData['details']; ?></textarea>

<button type="submit" name="update">Update News</button>
</form>
<hr>
<?php } ?>

<table>
<tr>
<th>Date</th>
<th>Heading</th>
<th>Details</th>
<th>Action</th>
</tr>

<?php
$result=mysqli_query($conn,"SELECT * FROM news WHERE newsfor='Public' ORDER BY newsdate DESC");
while($row=mysqli_fetch_assoc($result)){
echo "<tr>";
echo "<td>".$row['newsdate']."</td>";
echo "<td>".$row['heading']."</td>";
echo "<td class='details-col'>".$row['details']."</td>";
echo "<td>
<a class='action-link' href='?type=public&edit=".$row['newsid']."'>Edit</a>
<a class='action-link' href='?type=public&delete=".$row['newsid']."' onclick=\"return confirm('Are you sure?')\">Delete</a>
</td>";
echo "</tr>";
}
?>
</table>

<?php } else { ?>

<h3 style="text-align:center;">Committee Only News (View Only)</h3>

<table>
<tr>
<th>Date</th>
<th>Heading</th>
<th>Details</th>
</tr>

<?php
$result=mysqli_query($conn,"SELECT * FROM news WHERE newsfor='Committee' ORDER BY newsdate DESC");
while($row=mysqli_fetch_assoc($result)){
echo "<tr>";
echo "<td>".$row['newsdate']."</td>";
echo "<td>".$row['heading']."</td>";
echo "<td class='details-col'>".$row['details']."</td>";
echo "</tr>";
}
?>
</table>

<?php } ?>

</div>

<?php if($messageType=="success"){ ?>
<script>
Swal.fire({
    icon: 'success',
    title: '<?php echo $messageText; ?>',
    showConfirmButton: false,
    timer: 2000
});
</script>
<?php } ?>

</body>
</html>
