<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capture form data
    $property_type       = $_POST['property_type'];
    $property_type_other = $_POST['property_type_other'] ?? '';
    $property_status     = $_POST['property_status'];
    $design_spaces       = isset($_POST['design_spaces']) ? implode(', ', $_POST['design_spaces']) : '';
    $design_spaces_other = $_POST['design_spaces_other'] ?? '';
    $budget_range        = $_POST['budget_range'];
    $project_timeline    = $_POST['project_timeline'];
    $completion_date     = $_POST['completion_date'];

    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    
    // Construct the email body
    $body = "
        <h3>New Design Inquiry</h3>
        <p><strong>Type of Property:</strong> $property_type " . (!empty($property_type_other) ? "($property_type_other)" : "") . "</p>
        <p><strong>Property Status:</strong> $property_status</p>
        <p><strong>Spaces to be Designed:</strong> $design_spaces " . (!empty($design_spaces_other) ? "($design_spaces_other)" : "") . "</p>
        <p><strong>Budget Range:</strong> $budget_range</p>
        <p><strong>Project Timeline:</strong> $project_timeline</p>
        <p><strong>Desired Completion Date:</strong> $completion_date</p>
        <hr>
        <p><strong>Full Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Phone:</strong> $phone</p>
    ";

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();                                            
        $mail->Host       = 'smtp.gmail.com';   
        $mail->SMTPAuth   = true;                                   
        $mail->Username   = 'nigar5678919@gmail.com';     
        $mail->Password   = 'wgeiflxihwcsdxwz';       
        $mail->SMTPSecure = 'tls';                
        $mail->Port       = 587;    
        
        // Recipients
        $mail->setFrom('nigar5678919@gmail.com', 'STOREYBOARD Enquiry');
        $mail->addAddress('info@storeyboarddesign.com');

        // Content
        $mail->isHTML(true);                                  
        $mail->Subject = 'New Storeyboard Design Inquiry';
        $mail->Body    = $body;

        $mail->send();
        header("Location: thankyou.php");
        exit;
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>
