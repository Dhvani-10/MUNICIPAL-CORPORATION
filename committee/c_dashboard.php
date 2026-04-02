<?php 
include 'includes/header.php'; 
include 'includes/slider.php'; 

$conn = mysqli_connect("localhost","root","","nmc");

/* ===== Data ===== */
$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM complaints"))['total'];

$feedback = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM feedback"))['total'];

$suggestion = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM suggestions"))['total'];

$scheme = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM schemes"))['total'];

$news = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM news"))['total'];

$events = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM event_participants"))['total'];
?>

<style>

/* ===== Main Section ===== */
.dashboard-section{
    margin-left:150px;
    padding:50px 30px;
    text-align:center;
}

/* ===== Heading ===== */
.dashboard-title{
    font-size:32px;
    font-weight:600;
    color:#0d3b66;
    margin-bottom:30px;
}

/* ===== Cards ===== */
.dashboard-cards{
    display:flex;
    gap:25px;
    flex-wrap:wrap;
    justify-content:center;
    margin-bottom:40px;
}

.card{
    width:240px;
    border-radius:16px;
    padding:25px;
    text-align:center;
    transition:0.3s;
    color:#333;
}

/* Light Gradient Colors */
.card:nth-child(1){
    background:linear-gradient(135deg,#dbeafe,#bfdbfe);
}
.card:nth-child(2){
    background:linear-gradient(135deg,#dcfce7,#bbf7d0);
}
.card:nth-child(3){
    background:linear-gradient(135deg,#fef3c7,#fde68a);
}
.card:nth-child(4){
    background:linear-gradient(135deg,#fce7f3,#fbcfe8);
}

.card:hover{
    transform:translateY(-5px);
}

.card h3{
    font-size:32px;
    margin:0;
    color:#0d3b66;
}

.card p{
    margin-top:8px;
    font-size:14px;
}

/* ===== Chart Center ===== */
.chart-container{
    display:flex;
    justify-content:center;
    align-items:center;
}

/* Bigger Chart */
#chart{
    max-width:420px;
    max-height:420px;
}

</style>


<div class="dashboard-section">

    <!-- 🔥 Heading -->
    <div class="dashboard-title">
        📊 Committee Dashboard
    </div>

    <!-- 🔥 Cards (Limited + Clean) -->
    <div class="dashboard-cards">

        <div class="card">
            <h3><?php echo $total; ?></h3>
            <p>Total Complaints</p>
        </div>

        <div class="card">
            <h3><?php echo $scheme; ?></h3>
            <p>Schemes</p>
        </div>

        <div class="card">
            <h3><?php echo $news; ?></h3>
            <p>News</p>
        </div>

        <div class="card">
            <h3><?php echo $feedback; ?></h3>
            <p>Feedback</p>
        </div>

    </div>

    <!-- 🔥 Centered Pie Chart -->
    <div class="chart-container">
        <canvas id="chart"></canvas>
    </div>

</div>


<!-- ===== Chart JS ===== -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('chart');

new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Complaints','Schemes','News','Feedback','Suggestions','Events'],
        datasets: [{
            data: [
                <?php echo $total; ?>,
                <?php echo $scheme; ?>,
                <?php echo $news; ?>,
                <?php echo $feedback; ?>,
                <?php echo $suggestion; ?>,
                <?php echo $events; ?>
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>