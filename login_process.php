<?php
// 1. Start a secure PHP session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. Check if the form was actually submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 3. Retrieve and sanitize inputs
    $email    = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'];

    if (!$email || empty($password)) {
        header("Location: login.html?error=invalid_input");
        exit();
    }

    // 4. Setup clean Firebase URL with query parameters (FIXED SYNTAX TYPO HERE)
    $queryURL = "https://link-1b3f5-default-rtdb.firebaseio.com/users.json?orderBy=%22email%22&equalTo=%22" . urlencode($email) . "%22";

    // 5. Initialize cURL request
    $ch = curl_init();

    // 6. Set cURL options
    curl_setopt($ch, CURLOPT_URL, $queryURL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Fixes local XAMPP SSL error issues

    // 7. Execute request and capture response
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    // --- DEBUGGING BLOCK ---
    echo "<h3>Debugging Mode:</h3>";
    echo "HTTP Status Code: " . $httpCode . "<br>";
    
    if (curl_errno($ch)) {
        echo "<strong>cURL Error:</strong> " . curl_error($ch) . "<br>";
        curl_close($ch);
        exit();
    }
    
    curl_close($ch); // Securely close cURL channel

    // 8. Process Firebase Response Data
    $userData = json_decode($response, true);

    if ($httpCode === 200 && !empty($userData)) {
        
        // Extract the user data nested inside the unique Firebase key node
        $firebaseKey = array_key_first($userData);
        $userRecord  = $userData[$firebaseKey];

        // 9. Verify password against hashed password in Firebase
        if (password_verify($password, $userRecord['password'])) {
            
            session_regenerate_id(true); // Secure session against fixation attacks

            // Store user session details
            $_SESSION['user_id']   = $firebaseKey;
            $_SESSION['user_name'] = $userRecord['fullName'];
            $_SESSION['user_type'] = $userRecord['userType'];
            $_SESSION['logged_in'] = true;

            // Remove debug script to seamlessly redirect on success
            echo "<script>alert('Login Successful!'); window.location.href='dashboard.php';</script>";
            exit();
        } else {
            echo "<b style='color:red;'>Password does not match our records!</b><br>";
        }
    } else {
        echo "<b style='color:red;'>No account found with this email structure or database offline.</b><br>";
    }

    echo "<br><pre>Raw Database Output: ";
    print_r($userData);
    echo "</pre>";
    exit();

} else {
    header("Location: login.html");
    exit();
}
?>