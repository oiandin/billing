<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link class = "bg-info" rel="icon" type="svg" href="<?= BASE_URL ?>/public/images/comments-dollar-solid.svg">
    <title class ="bold">Billing App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white mb-4">
    <div class="container justify-content-center">
        <a class="navbar-brand fw-bold" href="<?php echo BASE_URL; ?>/dashboard" style="color: #214250ff;"> 
        <i class="fa-solid fa-comments-dollar" style="color: #214250ff;"></i>
        Billing App
        </a>
    </div>
    </nav>

<div class="sidebar">
  <a href="<?php echo BASE_URL; ?>/dashboard"><i class="fa-solid fa-house"></i></i></a> 
  <a href="<?php echo BASE_URL; ?>/invoice"><i class="fa-solid fa-cash-register"></i></i></a> 
  <a href="<?php echo BASE_URL; ?>/product"><i class="fa-solid fa-boxes-packing"></i></a> 
  <a href="<?php echo BASE_URL; ?>/customer"><i class="fa-solid fa-people-roof"></i></a> 
  <a href="<?php echo BASE_URL; ?>/report"><i class="fa-solid fa-file-invoice-dollar"></i></a> 
  <!-- <a href="users.php"><i class="fa-solid fa-users"></i></a> -->
  <a href="<?php echo BASE_URL; ?>/auth/logout"><i class="fa-solid fa-right-from-bracket "></i></a>
</div>

<div class="container">
  <?php require_once __DIR__ . '/../templates/alert.php'; ?>

<style>
    body { background-color: #f6f7f8ff; }
    .navbar { box-shadow: 0 0px 2px rgba(0,0,0,.1); }
    .card { border: none; box-shadow: 0 0 15px rgba(0,0,0,.1); }

  .sidebar {
    width: 60px;
    background: #ffffffff; /* warna dark modern */
    height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding-top: 40px;
    position: fixed;
    left: 0;
    top: 0;
  }
  .sidebar a {
    color: #7f8894ff;
    text-decoration: none;
    margin: 14px 0;
    font-size: 20px;
    transition: 0.3s;
  }
  .sidebar a:hover {
    color: #214250ff;
    transform: scale(1.2);
  }
</style>
