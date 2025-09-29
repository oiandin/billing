<!-- Sidebar Modern -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
  body {
    margin: 0;
    font-family: Arial, sans-serif;
    display: flex;
  }
  .sidebar {
    width: 80px;
    background: #1e293b; /* warna dark modern */
    height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding-top: 20px;
    position: fixed;
    left: 0;
    top: 0;
  }
  .sidebar a {
    color: #cbd5e1;
    text-decoration: none;
    margin: 20px 0;
    font-size: 24px;
    transition: 0.3s;
  }
  .sidebar a:hover {
    color: #38bdf8;
    transform: scale(1.2);
  }
  .content {
    margin-left: 80px; /* geser konten ke kanan */
    padding: 20px;
    width: 100%;
  }
</style>

<div class="sidebar">
  <a href="index.php"><i class="fa-solid fa-house"></i></a>
  <a href="billing.php"><i class="fa-solid fa-file-invoice-dollar"></i></a>
  <a href="reports.php"><i class="fa-solid fa-chart-line"></i></a>
  <a href="users.php"><i class="fa-solid fa-users"></i></a>
  <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i></a>
</div>
