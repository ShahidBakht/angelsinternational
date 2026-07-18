<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $to = "shahidbakht217@gmail.com";
    $body = "Name: $name\nEmail: $email \nPone: $phone \nSubject: $subject \nMessage: $message";

    if(mail($to, $subject, $body))
    {
        header('location:contact?msg');
    }
    else{
        header('location:contact?error');
    }
}
?>