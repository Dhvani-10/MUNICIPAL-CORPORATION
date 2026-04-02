<?php
$base_url = "/MUNICIPAL%20CORPORATION/adminpanel/";
?>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
.sidebar {
    height: 100vh;
    background-color: #0d3b66;
    color: #fff;
    position: fixed;
    width: 220px;
}

.sidebar h4 {
    background-color: #082c4a;
    margin: 0;
    font-weight: 600;
    letter-spacing: 1px;
}

.sidebar a {
    display: block;
    color: #d9e6f2;
    padding: 12px 20px;
    text-decoration: none;
    transition: 0.3s;
    font-size: 15px;
}

.sidebar a:hover {
    background-color: #145da0;
    color: #fff;
}

.sidebar i {
    margin-right: 8px;
}

.dropdown-btn {
    cursor: pointer;
}

.dropdown-container {
    display: none;
    background-color: #0b2f52;
}

.dropdown-container a {
    padding-left: 40px;
    font-size: 14px;
}

.active-dropdown {
    display: block;
}
</style>

<div class="sidebar p-0">
    <h4 class="text-center py-3">Admin Panel</h4>

    <a href="<?= $base_url ?>dashboard.php">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="<?= $base_url ?>user.php">
        <i class="bi bi-people"></i> Manage Users
    </a>

    <a href="<?= $base_url ?>monitor-complaint.php">
        <i class="bi bi-exclamation-circle"></i> Complaints
    </a>

    <a href="<?= $base_url ?>committee.php">
        <i class="bi bi-building"></i> Committee
    </a>

    <!-- 🔽 NEWS DROPDOWN -->
    <a class="dropdown-btn">
        <i class="bi bi-newspaper"></i> News
        <i class="bi bi-chevron-down float-end"></i>
    </a>

    <div class="dropdown-container">
        <a href="<?= $base_url ?>add-news.php?section=create">
            <i class="bi bi-plus-circle"></i> Create News
        </a>

        <a href="<?= $base_url ?>add-news.php?section=manage">
            <i class="bi bi-list-check"></i> Manage Committee News
        </a>
    </div>

    <!-- 🔽 EVENTS DROPDOWN -->
    <a class="dropdown-btn">
        <i class="bi bi-calendar-event"></i> Events
        <i class="bi bi-chevron-down float-end"></i>
    </a>

    <div class="dropdown-container">
        <a href="<?= $base_url ?>create-event.php">
            <i class="bi bi-plus-circle"></i> Create Event
        </a>

        <a href="<?= $base_url ?>view-participate.php">
            <i class="bi bi-list-check"></i> View Participants
        </a>
    </div>

    <a href="<?= $base_url ?>projects.php">
        <i class="bi bi-folder"></i> Projects
    </a>

    <a href="<?= $base_url ?>payU/payment_dashboard.php">
        <i class="bi bi-receipt"></i> Tax
    </a>

    <a href="<?= $base_url ?>department-add.php">
        <i class="bi bi-building-gear"></i> Department
    </a>

    <a href="<?= $base_url ?>notice_admin.php">
         <i class="bi bi-bell"></i> Notice
    </a>

    <a href="admin_logout.php">
    <i class="bi bi-box-arrow-right"></i> Logout
</a>

</div>

<script>
var dropdown = document.getElementsByClassName("dropdown-btn");

for (var i = 0; i < dropdown.length; i++) {
    dropdown[i].addEventListener("click", function () {

        var containers = document.getElementsByClassName("dropdown-container");

        for (var j = 0; j < containers.length; j++) {
            if (containers[j] !== this.nextElementSibling) {
                containers[j].classList.remove("active-dropdown");
            }
        }

        this.nextElementSibling.classList.toggle("active-dropdown");
    });
}
</script>