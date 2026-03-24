<?php
// Configuration
$whatsapp_api_url = 'https://api.whatsapp.com/send';
$whatsapp_phone_number = '+27677153989'; // Replace with your WhatsApp phone number

// Get form data
$name = $_POST['name'];
$email = $_POST['phone'];
$subject = $_POST['subject'];
$message = $_POST['message'];

// Construct WhatsApp message
$message_text = "Name: $name\n
Email: $email\n
Subject: $subject\n
Message: $message"; 

// Send WhatsApp message
$ch = curl_init($whatsapp_api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(array(
    'phone' => $whatsapp_phone_number,
    'text' => $message_text
)));
$response = curl_exec($ch);
curl_close($ch);

// Handle response
if ($response === false) {
    echo 'Error sending WhatsApp message';
} else {
    echo 'WhatsApp message sent successfully!';
}

// Redirect back to contact page
header('Location: contact.html');
exit;
?>
