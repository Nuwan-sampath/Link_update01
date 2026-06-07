<?php
// 1. Check if the form was actually submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 2. Retrieve and sanitize form inputs
    $userType  = filter_input(INPUT_POST, 'userType', FILTER_SANITIZE_SPECIAL_CHARS);
    $fullName  = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_SPECIAL_CHARS);
    $email     = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password  = $_POST['password']; // In production, never store raw passwords. Use password_hash().

    // Validate email integrity
    if (!$email) {
        die("Invalid email address.");
    }

    // 3. Prepare the data array to send to Firebase
    $userData = [
        'userType'  => $userType,
        'fullName'  => $fullName,
        'email'     => $email,
        'password'  => password_hash($password, PASSWORD_BCRYPT), // Securely hashing password
        'createdAt' => date('c') // ISO 8601 date format
    ];

    // Convert data array to JSON format
    $jsonData = json_encode($userData);

    // 4. Set up Firebase Realtime Database REST API URL
    // Replace 'YOUR_PROJECT_ID' with your actual Firebase project ID.
    // The '.json' extension at the end is required by Firebase's REST API.
    $databaseURL = "https://link-1b3f5-default-rtdb.firebaseio.com/users.json";

    // 5. Initialize cURL request
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $databaseURL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);                 // Specify a POST request
    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);       // Attach JSON payload
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'                   // Inform Firebase it is receiving JSON
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);        // Ensure secure SSL connection

    // 6. Execute request and capture response
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    // Check for cURL errors
    if (curl_errno($ch)) {
        $error_msg = curl_error($ch);
    }

    curl_close($ch);

    // 7. Handle the result
    if (isset($error_msg)) {
        echo "cURL Error: " . $error_msg;
    } elseif ($httpCode === 200) {
        // Firebase successfully recorded data
        echo "<script>
                alert('Registration successful!'); 
                window.location.href='index.html';
              </script>";
    } else {
        // Firebase returned an error code
        echo "Firebase API Error. HTTP Status Code: " . $httpCode . "<br>";
        echo "Response: " . $response;
    }

} else {
    // If someone tries accessing register.php directly without submitting form
    header("Location: index.html");
    exit();
}
?>