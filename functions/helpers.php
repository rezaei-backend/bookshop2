<?php 
session_start();
define('BASE_URL' , "http://localhost/bookshop/");
// test: 
// echo BASE_URL."view/admin/index.php";
function Assets($url){
    return BASE_URL."public/".trim($url , " /");
}
// echo "http:// localhost/bookshop/public/css/style.css";
// echo "<br>";
// echo Assets("/css/style.css/");
// echo trim(" /book/" , " /" );
function Url($url){
    return BASE_URL.trim($url , " /");
}




function Redirect($url){
    header("location: ".BASE_URL.trim($url , " /"));
    exit();
}
// Redirect("/view/users/profile.php");


function dd($data){
    echo "<pre>";
    var_dump($data);
    exit();
}

// dd($_SERVER);




