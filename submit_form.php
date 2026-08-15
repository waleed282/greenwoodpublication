<?php
if(isset($_POST['submit'])) {
    
    $maxFileSize = 3 * 1024 * 1024; // 3MB in bytes
    // File upload handling
    if (isset($_FILES['uploaded_file']) && $_FILES['uploaded_file']['error'] == UPLOAD_ERR_OK) {
        $fileSize = $_FILES['uploaded_file']['size'];
        $uploadDir = 'uploads/'; // Make sure this folder exists and is writable
        $originalName = basename($_FILES['uploaded_file']['name']);
        $targetFile = $uploadDir . time() . '_' . $originalName;
       
        // Validate file size
        if ($fileSize > $maxFileSize) {
            die("File is too large. Max size is 3MB.");
        }
    
        
        
        if (move_uploaded_file($_FILES['uploaded_file']['tmp_name'], $targetFile)) {
            $uploadedFilePath = 'https://greenwoodpublishinggroupinc.com/'.$targetFile;
        } else {
            die("File upload failed.");
        }
    } else {
        $uploadedFilePath = ''; // Or handle error accordingly
    }

    
    
    // Collect form data
    $from = $_POST['Email']; // Sender's Email address
    $fullname = $_POST['Name_First']; // Full Name (First Name)
    $phone = $_POST['PhoneNumber_countrycode']; // Phone Number
    $message = $_POST['MultiLine']; // Message field
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $link = $_POST['link'];
    $honeypot = $_POST['honeypot'];
    
    if($fullname == 'RobertFag' || $fullname == ' RobertFag' || $fullname == 'Robert Fag' || $fullname == 'RobertFag ')
    {
        die();    
    }
    if(!empty($honeypot))
    {
        die();
    }
    
    $data = [
        'name' => $fullname,
        'email' => $from,
        'phone' => $phone,
        'message' => $message,
        'user_ip' => $ip_address,
        'link' => $link,
        'brand_name' => 'Greenwood Publishing',
        'brand_link' => 'https://greenwoodpublishinggroupinc.com',
        'email_to' => 'info@greenwoodpublishinggroupinc.com',
        'file_path' => $uploadedFilePath ?? ''
    ];
    
    
    $curl = curl_init();
 
    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://crm.casperpublications.com/api/sendmail',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS => $data,
    ));
     
    $response = curl_exec($curl);
     
    curl_close($curl);
    $res = json_decode($response);
    // var_dump($res);
    // die();
    if($res->status == 'success'){
        header('Location: thankyou.php');
    } else {
        die();    
    }
    
        
    // Optional: Redirect to a thank you page
    
}
?>