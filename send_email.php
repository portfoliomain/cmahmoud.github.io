<?php
// Load PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $mail = new PHPMailer(true);
    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'afathy.eldiary@gmail.com'; // Your email
        $mail->Password = 'ikfxhrqqewvfptzq'; // App password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Sender and Recipient
        $mail->setFrom('webrisehub@gmail.com', 'Support');
        $mail->addReplyTo($email, $name);
        $mail->addAddress('webrisehub@gmail.com', 'Support'); // Recipient's email

        // Email Content
        $mail->isHTML(false);
        $mail->Subject = 'Contact Us Form Submission from Nutrition & Gym System';
        $mail->Body    = "Name: $name\nEmail: $email\n\nMessage:\n$message";

        $mail->send();
        
        // Success message and redirect
        echo "
        <div class='alert alert-success text-center' role='alert'>
            Thank you for contacting us! We will get back to you soon.
        </div>
        <script>
            setTimeout(function() {
                window.location.href = 'help.php';
            }, 3000);
        </script>";
        
    } catch (Exception $e) {
        echo "There was an error sending your message. Mailer Error: {$mail->ErrorInfo}";
    }
}

// FAQ Section
$faq = [
    "What should I eat before a workout?",
    "How many calories should I consume daily?",
    "What are the best sources of protein?",
    "How can I lose weight effectively?",
    "What are the benefits of strength training?",
    "How often should I workout each week?",
    "What is the importance of hydration during exercise?",
    "What are the best exercises for building muscle?",
    "How do I maintain a balanced diet?",
    "What supplements should I consider for my fitness goals?"
];
?>
