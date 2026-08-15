<?php
// Get the protocol (http or https)
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on' ? 'https' : 'http';

// Get the host (domain)
$host = $_SERVER['HTTP_HOST'];

// Get the request URI (the path and query string)
$request_uri = $_SERVER['REQUEST_URI'];

// Combine all to form the full URL
$full_url = $protocol . '://' . $host . $request_uri;

?>

<div class="banner_form">
    <h2>Get In Touch With Our Expert</h2>
    <p>To schedule a consultation please send us your details or call now</p>
    <a href="tel:+18557224165">(855) 722-4165</a>
 <form action="submit_form.php" method="post">
    <div style="position: absolute; left: -9999px;">
        <input class="form-control" type="text" id="honeypot" name="honeypot">
    </div>
    <input type="hidden" name="zf_referrer_name" value="">
    <input type="hidden" name="zf_redirect_url" value="">
    <input type="hidden" name="link" value="<?= $full_url ?>">

    <input type="text" maxlength="255" name="Name_First" placeholder="Enter Your Name" required>
    <input type="email" maxlength="255" name="Email" placeholder="Enter Email here" required>
    <input type="tel" name="PhoneNumber_countrycode" class="phone"  maxlength="20" placeholder="Phone Number"
                            required>
    <input name="MultiLine" maxlength="65535" col="4" row="3"  placeholder="Enter message here"></textarea>

    <input type="submit" name="submit" value="Submit">
                    </form>
</div>

      
