<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    // Basic validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Nama harus diisi";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email tidak valid";
    }
    
    if (empty($subject)) {
        $errors[] = "Subjek harus diisi";
    }
    
    if (empty($message)) {
        $errors[] = "Pesan harus diisi";
    }
    
    if (empty($errors)) {
        // Simulate sending email
        $to = "info@nttexplorer.com";
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        
        $email_body = "
        <html>
        <head>
            <title>Pesan dari NTT Explorer</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #2c5aa0; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f8f9fa; }
                .footer { background: #333; color: white; padding: 10px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Pesan Baru dari NTT Explorer</h2>
                </div>
                <div class='content'>
                    <p><strong>Nama:</strong> $name</p>
                    <p><strong>Email:</strong> $email</p>
                    <p><strong>Subjek:</strong> $subject</p>
                    <p><strong>Pesan:</strong></p>
                    <p>$message</p>
                </div>
                <div class='footer'>
                    <p>Pesan ini dikirim melalui formulir kontak NTT Explorer</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        // In production, uncomment to actually send email
        // mail($to, $subject, $email_body, $headers);
        
        // Log contact to file (for demo purposes)
        $log_entry = date('Y-m-d H:i:s') . " - $name ($email) - $subject\n";
        file_put_contents('contact_log.txt', $log_entry, FILE_APPEND);
        
        // Store success message in session
        $_SESSION['contact_success'] = true;
        $_SESSION['contact_message'] = "Terima kasih $name, pesan Anda telah berhasil dikirim!";
        
        // Redirect back to contact section
        header('Location: index.php#contact');
        exit;
    } else {
        // Store errors and form data in session
        $_SESSION['contact_errors'] = $errors;
        $_SESSION['contact_data'] = [
            'name' => $name,
            'email' => $email,
            'subject' => $subject,
            'message' => $message
        ];
        header('Location: index.php#contact');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>