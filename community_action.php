<?php
require_once __DIR__.'/config/db.php';require_once __DIR__.'/includes/functions.php';require_login();
if($_SERVER['REQUEST_METHOD']==='POST'){if(!verify_csrf())flash('error','Invalid security token.');else{$title=trim($_POST['title']??'');$body=trim($_POST['body']??'');$category=trim($_POST['category']??'Career Corner');if($title&&$body){$pdo->prepare('INSERT INTO forum_topics(user_id,title,body,category) VALUES(?,?,?,?)')->execute([(int)$_SESSION['user_id'],$title,$body,$category]);flash('success','Topic created.');}}redirect('community.php');}
