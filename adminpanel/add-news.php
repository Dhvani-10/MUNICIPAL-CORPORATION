<?php
session_start();

// Database Connection
$conn = mysqli_connect("localhost", "root", "", "nmc");
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

$messageType = "";
$messageText = "";

/* DELETE */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM news WHERE newsid=$id");
    header("Location: add-news.php?section=manage&msg=deleted");
    exit();
}

/* INSERT */
if (isset($_POST['submit'])) {

    $newsdate = $_POST['newsdate'];
    $heading  = trim($_POST['heading']);
    $details  = trim($_POST['details']);
    $newstype = $_POST['newstype'];
    $newsby   = trim($_POST['newsby']);
    $newsfor  = $_POST['newsfor'];
    $status   = "Published";

    $stmt = $conn->prepare("INSERT INTO news (newsdate, heading, details, newstype, newsby, newsfor, status) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param("sssssss", $newsdate, $heading, $details, $newstype, $newsby, $newsfor, $status);

    if ($stmt->execute()) {
        header("Location: add-news.php?section=manage&msg=published");
        exit();
    }
    $stmt->close();
}

/* UPDATE */
if(isset($_POST['update'])){
    $id       = intval($_POST['newsid']);
    $newsdate = $_POST['newsdate'];
    $heading  = trim($_POST['heading']);
    $details  = trim($_POST['details']);
    $newstype = $_POST['newstype'];

    mysqli_query($conn, "UPDATE news SET 
        newsdate='$newsdate',
        heading='$heading',
        details='$details',
        newstype='$newstype'
        WHERE newsid=$id");

    header("Location: add-news.php?section=manage&msg=updated");
    exit();
}

/* MESSAGE */
if(isset($_GET['msg'])){
    if($_GET['msg']=="deleted"){
        $messageType = "success";
        $messageText = "News Deleted Successfully!";
    }
    if($_GET['msg']=="published"){
        $messageType = "success";
        $messageText = "News Published Successfully!";
    }
    if($_GET['msg']=="updated"){
        $messageType = "success";
        $messageText = "News Updated Successfully!";
    }
}

/* EDIT */
$editData = null;
if(isset($_GET['edit'])){
    $id = intval($_GET['edit']);
    $resultEdit = mysqli_query($conn, "SELECT * FROM news WHERE newsid=$id");
    $editData = mysqli_fetch_assoc($resultEdit);
}

/* SECTION */
$section = isset($_GET['section']) ? $_GET['section'] : "create";
if(isset($_GET['edit']) || isset($_GET['msg'])){
    $section = "manage";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - News</title>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
/* ONLY NEWS PAGE FIX */

.main-wrapper {
    margin-left: 240px;
}

.content-area {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding-top: 40px;
}

.box {
    width: 70%;
    max-width: 900px;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.08);
}

.box h3 {
    text-align: center;
    margin-bottom: 25px;
    color: #0d3b66;
}

form input,
form textarea,
form select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

form button {
    width: 100%;
    padding: 12px;
    background: #0d3b66;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

form button:hover {
    background: #145da0;
}
</style>
</head>
<body>

<?php include("header.php"); ?>
<?php include('sidebar.php'); ?>

<?php if($section=="create"){ ?>

<div class="box">
    <h3>Create News</h3>
    <form method="POST" id="newsForm">
        <label>News Date</label>
        <input type="date" name="newsdate" id="newsdate" required>

        <label>Heading</label>
        <input type="text" name="heading" required>

        <label>Details</label>
        <textarea name="details" rows="5" required></textarea>

        <label>News Type</label>
        <select name="newstype">
            <option value="General">General</option>
            <option value="Urgent">Urgent</option>
            <option value="Announcement">Announcement</option>
        </select>

        <label>News By</label>
        <input type="text" name="newsby" value="Admin" readonly>

        <label>News For</label>
        <select name="newsfor">
            <option value="Public">Public</option>
            <option value="Committee">Committee</option>
        </select>

        <button type="submit" name="submit">Publish News</button>
    </form>
</div>

<?php } ?>

<?php if($section=="manage"){ ?>
  <div class="box">
    <h3>Manage Committee News</h3>

    <?php if($editData){ ?>
    <form method="POST">
        <input type="hidden" name="newsid" value="<?php echo $editData['newsid']; ?>">

        <label>News Date</label>
        <input type="date" name="newsdate"
        value="<?php echo $editData['newsdate']; ?>"
        min="<?php echo date('Y-m-d'); ?>"
        max="<?php echo date('Y-m-d'); ?>"
    required>

        <label>Heading</label>
        <input type="text" name="heading"
        value="<?php echo $editData['heading']; ?>"
        required minlength="5" maxlength="100"
        pattern="[A-Za-z0-9 ]+">

        <label>Details</label>
        <textarea name="details" rows="4" required
        minlength="10" maxlength="500"
        pattern="[A-Za-z0-9.,!? ]+"><?php echo $editData['details']; ?></textarea>

        <label>News Type</label>
        <select name="newstype" required>
            <option value="General" <?php if($editData['newstype']=="General") echo "selected"; ?>>General</option>
            <option value="Urgent" <?php if($editData['newstype']=="Urgent") echo "selected"; ?>>Urgent</option>
            <option value="Announcement" <?php if($editData['newstype']=="Announcement") echo "selected"; ?>>Announcement</option>
        </select>

        <button type="submit" name="update">Update News</button>
    </form>
    <hr>
    <?php } ?>

    <div class="news-list">
        <table class="table table-bordered">
            <tr>
                <th>Date</th>
                <th>Heading</th>
                <th>Type</th>
                <th>Actions</th>
            </tr>

            <?php
            $result = mysqli_query($conn, "SELECT * FROM news WHERE newsfor='Committee' ORDER BY newsdate DESC");
            while($row = mysqli_fetch_assoc($result)){
                echo "<tr>";
                echo "<td>".$row['newsdate']."</td>";
                echo "<td>".$row['heading']."</td>";
                echo "<td>".$row['newstype']."</td>";
                echo "<td>
                        <a href='add-news.php?section=manage&edit=".$row['newsid']."'>Edit</a> | 
                        <a href='add-news.php?section=manage&delete=".$row['newsid']."' onclick=\"return confirm('Are you sure?')\">Delete</a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
</div>

<?php } ?>

<?php if($messageType!=""){ ?>
<script>
Swal.fire({
    icon: '<?php echo $messageType; ?>',
    title: '<?php echo $messageText; ?>',
    confirmButtonColor: '#0d3b66'
});
</script>
<?php } ?>

<!-- 🔥 DATE VALIDATION -->
<script>
document.addEventListener("DOMContentLoaded", function(){

    let today = new Date().toISOString().split('T')[0];
    let dateInput = document.getElementById("newsdate");

    if(dateInput){
        dateInput.setAttribute("min", today);
    }

    document.getElementById("newsForm").addEventListener("submit", function(e){
        let selectedDate = dateInput.value;

        if(selectedDate < today){
            alert("Past date not allowed!");
            e.preventDefault();
        }
    });

});
</script>

</body>
</html>