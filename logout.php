<?php
require_once __DIR__.'/includes/functions.php';
$_SESSION=[];
if (ini_get('session.use_cookies')) { $params=session_get_cookie_params(); setcookie(session_name(),'',time()-42000,['path'=>$params['path'],'domain'=>$params['domain'],'secure'=>$params['secure'],'httponly'=>$params['httponly'],'samesite'=>'Lax']); }
session_destroy();
session_start(); flash('success','You have been logged out.'); redirect('login.php');
