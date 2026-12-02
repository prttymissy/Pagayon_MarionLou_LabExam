<?php
session_start(); require 'config.php'; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
 if(!filter_var($email,FILTER_VALIDATE_EMAIL)||$pass==='') $error='Enter a valid email and password.';
 else{
  $q=$pdo->prepare('SELECT * FROM users WHERE email=?'); $q->execute([$email]); $u=$q->fetch();
  if($u && password_verify($pass,$u['password'])){session_regenerate_id(true);$_SESSION['user_id']=$u['id'];$_SESSION['full_name']=$u['full_name'];header('Location: dashboard.php');exit;}
  $error='The email or password is incorrect.';
 }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>BlushBloom Login</title><link rel="stylesheet" href="assets/style.css"></head><body><main class="layout"><aside><a class="brand" href="login.php"><i>b</i> blush & bloom</a><div class="story"><small>A LITTLE SPACE TO BE YOURSELF</small><h1>Make room<br>for lovely things.</h1><p>A softer way to manage your account. Simple, secure, and made for you.</p><blockquote>Your day, your pace, your place.</blockquote></div><small class="foot">BLUSHBLOOM · MEMBER ACCESS</small></aside><section><div class="form"><div class="mobile brand"><i>b</i> blush & bloom</div><small>WELCOME BACK</small><h2>Welcome back, lovely!</h2><p class="sub">We’re happy to see you again.</p><?php if($error):?><div class="error"><?=htmlspecialchars($error)?></div><?php endif;?><form method="post"><label>Email address</label><input name="email" type="email" placeholder="you@example.com" required><label>Password</label><input name="password" type="password" placeholder="Enter your password" required><div class="options"><label class="check"><input type="checkbox"> Remember me</label><a href="#" onclick="alert('Please contact your administrator to reset your password.');return false">Forgot password?</a></div><button>Log in</button></form><p class="switch">New to Blush & Bloom? <a href="register.php">Create an account</a></p><p class="legal">By continuing, you agree to our Terms & Privacy Policy.</p></div></section></main></body></html>
