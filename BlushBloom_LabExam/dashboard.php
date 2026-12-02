<?php
session_start();if(!isset($_SESSION['user_id'])){header('Location: login.php');exit;}
?><!doctype html><html><head><meta charset="utf-8"><link rel="stylesheet" href="assets/style.css"><title>BlushBloom</title></head><body class="welcome"><div><i>b</i><small>YOU'RE SIGNED IN</small><h1>Hello, <?=htmlspecialchars($_SESSION['full_name'])?>!</h1><p>Your Blush & Bloom account is ready.</p><a class="logout" href="logout.php">Log out</a></div></body></html>
