<!DOCTYPE html>
<html>
<head>
    <title>Municipal Admin Panel</title>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f1f4f9;
            margin: 0;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            height: 100vh;
            width: 240px;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #1e3c72, #2a5298);
            padding-top: 20px;
            color: white;
        }

        .sidebar a {
            color: #ffffff;
            text-decoration: none;
            display: block;
            padding: 14px 20px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
            padding-left: 25px;
        }

        /* ===== MAIN AREA ===== */
        .main-wrapper {
            margin-left: 240px;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            background: white;
            padding: 15px 25px;
            box-shadow: 0px 2px 10px rgba(0,0,0,0.1);
        }

        /* ===== CONTENT AREA ===== */
        .content-area {
            padding: 25px;
            min-height: 100vh;
        }

    </style>
</head>
<body>


<!-- Main Wrapper -->
<div class="main-wrapper">

    <!-- Topbar -->
    <div class="topbar">
        <h5 class="mb-0">Welcome Admin</h5>
    </div>

    <!-- Content Area Start -->
    <div class="content-area">
    