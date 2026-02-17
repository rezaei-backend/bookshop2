<?php
require_once "../../functions/helpers.php";
require_once "../../functions/pdo.php";
$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$username = $_POST['username'];
$password = $_POST['password'];
$repassword = $_POST['repassword'];
$error = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (
        isset($firstname) && $firstname != ""
        && isset($lastname) && $lastname != ""
        && isset($username) && $username != ""
        && isset($password) && $password != ""
        && isset($repassword) && $repassword != ""
    ) {
        if ($password === $repassword) {
            if (strlen($password > 4)) {
                $user = $conn->query("SELECT * FROM `users` WHERE `username`= '$username'")->fetch();
                if (!$user) {
                    $password_hash = password_hash($password, PASSWORD_DEFAULT);
                    $query = "INSERT INTO `users` (`firstname` , `lastname` , `username` , `password`) VALUES (? , ? , ? , ?)";
                    $stm = $conn->prepare($query);
                    $stm->execute([$firstname, $lastname, $username, $password_hash]);
                    $done="با موفقیت ثبت نام انجام شد";
                    $_SESSION['done']=$done;
                } else {
                    $error = "نام کاربری تکراری میباشد!";
                    $_SESSION['error'] = $error;
                    Redirect("auth/register.php");
                }
            } else {
                $error = "کلمه عبور حداقل 5 کارکتر باید باشد!";
                $_SESSION['error'] = $error;
                Redirect("auth/register.php");
            }
        } else {
            $error = "کلمه عبور و تکرار کلمه عبور یکسان نیست!";
            $_SESSION['error'] = $error;
            Redirect("auth/register.php");
        }
    } else {
        $error = "همه موارد اجباری میباشد!";
        $_SESSION['error'] = $error;
        Redirect("auth/register.php");
    }
} else {
    $error = "دسترسی غیر مجاز";
    $_SESSION['error'] = $error;
    Redirect("auth/register.php");
}
