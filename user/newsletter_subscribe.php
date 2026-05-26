<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email']);
    exit();
}

try {
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM newsletter_subscribers WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'This email is already subscribed!']);
        exit();
    }
    
    // Insert new subscriber
    $stmt = $pdo->prepare("INSERT INTO newsletter_subscribers (email, is_active) VALUES (?, 1)");
    $stmt->execute([$email]);
    
    $discount_code = 'WELCOME15';
    
    // Try to send email using PHPMailer (if available)
    $email_sent = false;
    $email_error = '';
    
    // Check if PHPMailer is available
    if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
        try {
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            
            // SMTP Configuration
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';           // Your SMTP server
            $mail->SMTPAuth   = true;
            $mail->Username   = 'your-email@gmail.com';     // Your Gmail
            $mail->Password   = 'your-app-password';        // Gmail App Password
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            
            $mail->setFrom('noreply@bluvibe.com', 'BLUVIBE');
            $mail->addAddress($email);
            
            $mail->isHTML(true);
            $mail->Subject = '🎉 Welcome to BLUVIBE! Your 15% Discount Code';
            $mail->Body    = get_email_html($discount_code);
            
            $mail->send();
            $email_sent = true;
            
        } catch (Exception $e) {
            $email_error = $mail->ErrorInfo;
        }
    } else {
        // Fallback to simple mail() function
        try {
            $subject = '🎉 Welcome to BLUVIBE! Your 15% Discount Code';
            $message = get_email_html($discount_code);
            
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers .= "From: BLUVIBE <noreply@bluvibe.com>" . "\r\n";
            
            $email_sent = @mail($email, $subject, $message, $headers);
            
        } catch (Exception $e) {
            $email_error = $e->getMessage();
        }
    }
    
    // Return response
    if ($email_sent) {
        echo json_encode([
            'success' => true, 
            'message' => '🎉 Thank you for subscribing! Check your email for 15% off code.',
            'discount_code' => $discount_code,
            'email_sent' => true
        ]);
    } else {
        // Email failed but subscription saved - show code directly
        echo json_encode([
            'success' => true,
            'message' => '✅ Subscribed successfully! Your code: ' . $discount_code,
            'discount_code' => $discount_code,
            'email_sent' => false,
            'email_error' => $email_error
        ]);
    }
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Something went wrong. Please try again.']);
}

// Email HTML Template
function get_email_html($discount_code) {
    return '
    <html>
    <head>
        <style>
            body { font-family: "Arial", sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background: #f4f4f4; }
            .container { max-width: 600px; margin: 20px auto; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
            .header { background: linear-gradient(135deg, #e91e63, #ff6f00); color: white; padding: 40px 20px; text-align: center; }
            .header h1 { margin: 0; font-size: 2rem; }
            .content { padding: 40px 20px; }
            .code-box { background: #fff; border: 3px dashed #e91e63; padding: 25px; text-align: center; font-size: 2.2rem; font-weight: bold; color: #e91e63; margin: 25px 0; border-radius: 12px; letter-spacing: 2px; }
            .button { display: inline-block; background: linear-gradient(135deg, #e91e63, #ff6f00); color: white; padding: 15px 40px; text-decoration: none; border-radius: 50px; margin: 20px 0; font-weight: bold; font-size: 1.1rem; }
            .features { background: #f9f9f9; padding: 25px; border-radius: 8px; margin: 25px 0; }
            .features h3 { margin-top: 0; color: #e91e63; }
            .features ul { list-style: none; padding: 0; }
            .features li { padding: 10px 0; border-bottom: 1px solid #eee; }
            .features li:before { content: "✓"; color: #4CAF50; font-weight: bold; margin-right: 10px; }
            .footer { text-align: center; color: #999; font-size: 0.85rem; padding: 25px 20px; background: #333; color: #fff; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>🎉 Welcome to BLUVIBE!</h1>
                <p style="margin: 10px 0 0 0; font-size: 1.1rem;">Thank you for subscribing to our newsletter</p>
            </div>
            <div class="content">
                <p style="font-size: 1.1rem;">Hi there,</p>
                <p>Welcome to the BLUVIBE family! We\'re excited to have you on board.</p>
                <p>As a thank you for subscribing, here\'s your exclusive <strong>15% OFF</strong> discount code:</p>
                
                <div class="code-box">' . $discount_code . '</div>
                
                <p style="text-align: center; color: #666; font-size: 1.1rem;">Use this code at checkout to get 15% off on your first order!</p>
                
                <div style="text-align: center;">
                    <a href="http://' . $_SERVER['HTTP_HOST'] . '/E-comm/user/index.php" class="button">Shop Now</a>
                </div>
                
                <div class="features">
                    <h3>Why shop with us?</h3>
                    <ul>
                        <li>Premium quality products</li>
                        <li>Free shipping on orders over $50</li>
                        <li>Easy 30-day returns</li>
                        <li>24/7 customer support</li>
                        <li>Secure payment options</li>
                    </ul>
                </div>
                
                <p style="margin-top: 30px; font-size: 1.1rem;">Happy Shopping! 🛍️</p>
                <p><strong>The BLUVIBE Team</strong></p>
            </div>
            <div class="footer">
                <p>© ' . date('Y') . ' BLUVIBE. All rights reserved.</p>
                <p>123 Fashion Street, New York | support@bluvibe.com</p>
            </div>
        </div>
    </body>
    </html>
    ';
}
?>