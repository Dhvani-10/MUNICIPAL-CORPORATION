<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<?php
$conn = mysqli_connect("localhost","root","","nmc");
if(!$conn){ die("Database Connection Failed"); }

// ===== COUNTS =====
$totalUsers = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM register"))['total'];
$totalComplaints = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM complaints"))['total'];
$totalPending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM complaints WHERE status='Pending'"))['total'];
$totalProjects = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM projects"))['total'];

// Upcoming Events (date >= today)
$today = date("Y-m-d");
$totalEvents = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM events WHERE event_date >= '$today'"))['total'];

// Latest News (latest entry, ignore exact date)
$latestNewsData = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total 
    FROM news 
    WHERE newsdate = (SELECT MAX(newsdate) FROM news)
"));
$totalNews = $latestNewsData['total'];

// ===== Department-wise complaints =====
$deptData = mysqli_query($conn,"
    SELECT d.dept_name, COUNT(c.id) as total 
    FROM complaints c
    JOIN departments d ON c.department_id = d.id
    GROUP BY d.dept_name
");

$deptLabels = [];
$deptCounts = [];

while($row = mysqli_fetch_assoc($deptData)){
    $deptLabels[] = $row['dept_name'];
    $deptCounts[] = $row['total'];
}
?>

<style>
body{
    background:#f4f7fb;
    font-family:'Poppins', sans-serif;
}

/* Heading */
.dashboard-title{
    text-align:center;
    font-size:32px;
    font-weight:600;
    color:#0d3b66;
    margin-bottom:30px;
}

/* Cards */
.card-dashboard{
    border-radius:15px;
    padding:20px;
    transition:0.3s;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.card-dashboard:hover{
    transform: translateY(-5px);
}

/* Soft Colors */
.bg-soft-primary{ background:#e7f1ff; color:#0d6efd; }
.bg-soft-success{ background:#e6f7f1; color:#00a86b; }
.bg-soft-danger{ background:#ffecec; color:#dc3545; }
.bg-soft-warning{ background:#fff6e5; color:#d39e00; }
.bg-soft-info{ background:#e8f7ff; color:#0dcaf0; }
.bg-soft-dark{ background:#f1f1f1; color:#333; }

/* Chart Layout */
.chart-row{
    display:flex;
    flex-wrap:wrap;
    gap:30px;
    margin-top:50px;
}

.chart-box{
    background:#fff;
    padding:20px;
    border-radius:18px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    width:48%; /* दो chart side-by-side */
    height:400px;  /* medium size */
}

/* Responsive */
@media (max-width:768px){
    .chart-box{
        width:100%;
        height:350px;
    }
}

</style>

<div class="content-area">

<!-- HEADING -->
<h2 class="dashboard-title">Municipal Corporation Admin Dashboard</h2>

<!-- CARDS -->
<div class="row g-4">

    <div class="col-md-4">
        <div class="card-dashboard bg-soft-primary">
            <h6>Total Users</h6>
            <h2><?php echo $totalUsers; ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-dashboard bg-soft-success">
            <h6>Total Complaints</h6>
            <h2><?php echo $totalComplaints; ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-dashboard bg-soft-danger">
            <h6>Pending Complaints</h6>
            <h2><?php echo $totalPending; ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-dashboard bg-soft-warning">
            <h6>Total Projects</h6>
            <h2><?php echo $totalProjects; ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-dashboard bg-soft-info">
            <h6>Upcoming Events</h6>
            <h2><?php echo $totalEvents; ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-dashboard bg-soft-dark">
            <h6>Latest News</h6>
            <h2><?php echo $totalNews; ?></h2>
        </div>
    </div>

</div>

<!-- CHARTS -->
<div class="chart-row">

    <!-- BAR -->
    <div class="chart-box">
        <canvas id="barChart"></canvas>
    </div>

    <!-- LINE -->
    <div class="chart-box">
        <canvas id="lineChart"></canvas>
    </div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// BAR CHART (responsive, moderate size)
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: ['Users','Complaints','Projects','Events'],
        datasets: [{
            data: [
                <?php echo $totalUsers; ?>,
                <?php echo $totalComplaints; ?>,
                <?php echo $totalProjects; ?>,
                <?php echo $totalEvents; ?>
            ],
            backgroundColor: [
                '#a8c7ff',
                '#ffb3c1',
                '#9ee5c3',
                '#ffe08a'
            ],
            borderRadius:10
        }]
    },
    options: {
        responsive:true,
        maintainAspectRatio:false,
        plugins:{ legend:{display:false} },
        scales:{
            y:{ beginAtZero:true, grid:{color:'#eee'} },
            x:{ grid:{display:false} }
        }
    }
});

// LINE CHART (Department-wise complaints, dynamic)
new Chart(document.getElementById('lineChart'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($deptLabels); ?>,
        datasets: [{
            label: 'Complaints by Department',
            data: <?php echo json_encode($deptCounts); ?>,
            borderColor:'#5a9cff',
            backgroundColor:'rgba(90,156,255,0.2)',
            fill:true,
            tension:0.4,
            pointRadius:5
        }]
    },
    options: {
        responsive:true,
        maintainAspectRatio:false,
        scales:{
            y:{ beginAtZero:true, grid:{color:'#eee'} },
            x:{ grid:{display:false} }
        }
    }
});

</script>

</body>
</html>