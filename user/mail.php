<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'mail.php';
    header("location:../log.php?redirect=$redirect");
    exit();
}

//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

//required files
require '../phpmailer/src/Exception.php';
require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/SMTP.php';

//Create an instance; passing `true` enables exceptions
if (isset($_POST["send"])) {

    $mail = new PHPMailer(true);

    //Server settings
    $mail->isSMTP();                              //Send using SMTP
    $mail->Host = 'smtp.gmail.com';       //Set the SMTP server to send through
    $mail->SMTPAuth = true;             //Enable SMTP authentication
    $mail->Username = 'tripura090103@gmail.com';   //SMTP write your email
    $mail->Password = 'kajg yweu lzrn wvjn';      //SMTP password
    $mail->SMTPSecure = 'ssl';            //Enable implicit SSL encryption
    $mail->Port = 465;

    //Recipients
    $mail->setFrom($_POST["email"], $_POST["name"]); // Sender Email and name
    $mail->addAddress('tripura090103@gmail.com');     //Add a recipient email  
    $mail->addReplyTo($_POST["email"], $_POST["name"]); // reply to sender email

    //Content
    $mail->isHTML(true);               //Set email format to HTML
    $mail->Subject = $_POST["subject"];   // email subject headings
    $mail->Body = $_POST["message"]; //email message

    // Success sent message alert
    $mail->send();
    echo
        " 
    <script> 
     alert('Message was sent successfully!');
     document.location.href = '../index.php';
    </script>
    ";
}
?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        @import url(https://fonts.googleapis.com/css?family=Open+Sans:400italic,400,300,600);

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {



            background: url("../includes/pics/12.jpg");
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;

        }

        .container {
            max-width: 650px;
            width: 100%;
            height: 110vh;
            margin: 0 auto;
            position: relative;
            border-radius: 20px;

        }

        .container h1 {
            text-align: center;
            text-decoration: underline;
            font-size: 35px;
            color: #fff;
        }

        #contact input {
            font: 400 12px/16px;
            width: 100%;

            background: rgba(0, 0, 0, 0.4);
            margin: 10 5px;
            padding: 10px;
            border-radius: 20px;
            color: #fff;

        }

        #contact input::placeholder {
            color: #fff;
        }

        h1 {
            margin-bottom: 30px;
            font-size: 30px;
        }

        #contact {

            background: rgba(0, 0, 0, 0.5);
            padding: 25px;
            margin: 150px 0;
            border-radius: 30px;
        }


        fieldset {
            border: medium none !important;
            margin: 0 0 10px;
            min-width: 100%;
            padding: 0;
            width: 100%;
        }

        textarea {
            height: 100px;
            max-width: 100%;
            resize: none;
            width: 100%;
            color: white;

            background: rgba(0, 0, 0, 0.4);
            border-radius: 20px;
            padding: 20px;

        }

        textarea::placeholder {
            color: #fff;
        }

        button {
            cursor: pointer;
            width: 100%;
            border: none;
            background: rgba(0, 0, 0, 0.7);
            color: #FFF;
            margin: 0 0 5px;
            padding: 20px;
            font-size: 15px;
            border-radius: 20px;

        }

        button:hover {
            background-color: rgb(15, 95, 42);
        }

        @media screen and (max-width:568px) {

            .container {
                max-width: 450px;
                width: 100%;
                height: 90vh;
                margin: 0 auto;
                position: relative;
                border-radius: 20px;

            }

            body {
                max-width: 100%;
                width: 600px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <form id="contact" action="" method="post">
            <h1>IF You Have Any Queries ,send us your message</h1>

            <fieldset>
                <input placeholder="Your name" name="name" type="text" tabindex="1" autofocus>
            </fieldset>
            <fieldset>
                <input placeholder="Your Email Address" name="email" type="email" tabindex="2">
            </fieldset>
            <fieldset>
                <input placeholder="Type your subject line" type="text" name="subject" tabindex="4">
            </fieldset>
            <fieldset>
                <textarea name="message" placeholder="Type your Message Details Here..." tabindex="5"></textarea>
            </fieldset>

            <fieldset>
                <button type="submit" name="send" id="contact-submit">Submit Now</button>
            </fieldset>
        </form>
    </div>
</body>

</html>