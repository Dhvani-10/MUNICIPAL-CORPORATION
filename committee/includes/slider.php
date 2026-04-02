<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
.sidebar {
    height: 100vh;
    background-color: #0d3b66;
    color: #fff;
    position: fixed;
    width: 220px;
    overflow-y: auto;
}

.sidebar h4 {
    background-color: #082c4a;
    margin: 0;
    font-weight: 600;
    letter-spacing: 1px;
    padding: 15px;
    text-align: center;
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
    width: 18px;
    text-align: center;
}

/* Dropdown */
.dropdown-btn {
    cursor: pointer;
}

.dropdown-container {
    display: none;
    background-color: #0b2f52;
}

.dropdown-container a {
    padding-left: 45px;
    font-size: 14px;
}

.active-dropdown {
    display: block;
}

.rotate {
    transform: rotate(180deg);
    transition: 0.3s;
}
</style>

<div class="sidebar">

    <h4>Committee Panel</h4>

    <a href="c_dashboard.php">
        <i class="fas fa-home"></i> Dashboard
    </a>

    <a href="complaint-dashboard.php">
        <i class="fas fa-tasks"></i> Complaints
    </a>

    <!-- 🔽 NEW BIRTH CERTIFICATE DROPDOWN -->
    <a class="dropdown-btn">
        <i class="fas fa-file-medical"></i> Birth Services
        <i class="fas fa-chevron-down float-end arrow-icon"></i>
    </a>

    <div class="dropdown-container">
        <a href="birth_applications.php">
            <i class="fas fa-folder-open"></i> Manage Applications
        </a>

        <a href="birth_applications.php?status=approved">
            <i class="fas fa-check-circle"></i> Approved Certificates
        </a>
    </div>

    <a href="event-participate.php">
        <i class="fas fa-calendar-check"></i> Event Participation
    </a>

    <!-- 🔽 NEWS DROPDOWN -->
    <a class="dropdown-btn">
        <i class="fas fa-newspaper"></i> News
        <i class="fas fa-chevron-down float-end arrow-icon"></i>
    </a>

    <div class="dropdown-container">
        <a href="committee-news.php?type=public">
            <i class="fas fa-edit"></i> Manage Public News
        </a>

        <a href="committee-news.php?type=committee">
            <i class="fas fa-eye"></i> View Committee News
        </a>
    </div>

    <a href="feedback.php">
        <i class="fas fa-comments"></i> Feedback
    </a>

   <a href="manage_scheme.php">
    <i class="fas fa-file-alt"></i> Scheme
   </a>

   <a href="view_suggestion.php">
    <i class="fas fa-lightbulb"></i> Suggestion
   </a>


    <a href="committee_logout.php">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>

</div>

<div class="main-content">

<script>
document.addEventListener("DOMContentLoaded", function () {

    var dropdown = document.getElementsByClassName("dropdown-btn");

    for (var i = 0; i < dropdown.length; i++) {

        dropdown[i].addEventListener("click", function () {

            var allContainers = document.getElementsByClassName("dropdown-container");
            var allArrows = document.getElementsByClassName("arrow-icon");

            for (var j = 0; j < allContainers.length; j++) {
                if (allContainers[j] !== this.nextElementSibling) {
                    allContainers[j].classList.remove("active-dropdown");
                }
            }

            for (var k = 0; k < allArrows.length; k++) {
                if (allArrows[k] !== this.querySelector(".arrow-icon")) {
                    allArrows[k].classList.remove("rotate");
                }
            }

            this.nextElementSibling.classList.toggle("active-dropdown");
            this.querySelector(".arrow-icon").classList.toggle("rotate");

        });
    }

});
</script>