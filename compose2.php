<?php
use PHPMailer\PHPMailer\PHPMailer;// for the class
use PHPMailer\PHPMailer\Exception;// for the exception class

// PHPMailer files include
//require 'PHPMailer/src/PHPMailer.php'; //main php mailer file
//require 'PHPMailer/src/SMTP.php';      // for smtp protocol
//require 'PHPMailer/src/Exception.php'; //main php exception file

require 'vendor/autoload.php';

$mail=new PHPMailer(true);

try{
    //Smtp Enable
    $mail->isSMTP();

    //smtp server
    $mail->Host='smtp.gmail.com';

    //Smtp Authentication
    $mail->SMTPAuth= true;

    //gmail id
    $mail->Username= 'soumyajitsantra699@gmail.com';

    //gmail apt password
    $mail->Password= 'fwjm fllq qwtj tweu';

    //Encryption
    $mail->SMTPSecure= 'tls';

    //port
    $mail->Port = 587;

    //sender mail
    $mail->setFrom ('soumyajitsantra699@gmail.com','soumo');

    //receiver mail
    $mail-> addAddress('sunnysantra64@gmail.com');

    //subject
    $mail->Subject='mail test';

    //messege body
    $mail->Body='This is a test email using';

    //send mail
    $mail->send();

    echo "Messege sent successfully";


}
    catch(Exception $e){
        echo "Mail Not send";
    }
    ?>
