
<?php
$errors = []; // Initialize an empty array to hold error messages
$user_data = []; // Initialize an empty array to hold user data

// Get the first name from the GET request
$first_name = filter_input(INPUT_GET, 'first_name'); 
if ($first_name == null) { 
    // Check if first name is empty
    $errors[] = 'first_name_error=' . urlencode('First name is required'); // Add error message
} elseif (strlen(trim($first_name)) < 3) { 
    // Check if first name is less than 3 characters
    $errors[] = 'first_name_error=' . urlencode('First name must be longer than 2 chars'); // Add error message
} 
$user_data[] = 'first_name=' . urlencode($first_name); // Append the valid first name to user_data

// ---------------------------------------------------------------------
// Get the last name from the GET request
$last_name = filter_input(INPUT_GET, 'last_name'); 
if ($last_name == null) { 
    // Check if last name is empty
    $errors[] = 'last_name_error=Last name is required'; // Add error message
} elseif (strlen($last_name) < 3) { 
    // Check if last name is less than 3 characters
    $errors[] = 'last_name_error=Last name must be longer than 2 chars'; // Add error message
} 
$user_data[] = "last_name=" . urlencode($last_name); // Append valid last name to user_data

// ---------------------------------------------------------------------
// Get the minor's name from the GET request
$minor_name = filter_input(INPUT_GET, 'minor_name'); 
if ($minor_name == null) { 
    // Check if minor's name is empty
    $errors[] = 'minor_name_error=Minor name is required'; // Add error message
} elseif (strlen($minor_name) < 3) { 
    // Check if minor's name is less than 3 characters
    $errors[] = 'minor_name_error=Last name must be longer than 2 chars'; // Add error message
}
$user_data[] = "minor_name=" . urlencode($minor_name); // Append valid minor's name to user_data

// ---------------------------------------------------------------------
// Get the minor's age from the GET request and ensure it's an integer
$minor_age = filter_input(INPUT_GET, 'minor_age', FILTER_VALIDATE_INT); 
if ($minor_age == null) { 
    // Check if minor's age is empty
    $errors[] = 'minor_age_error=Minor age is required'; // Add error message
} elseif (!$minor_age) { 
    // Check if minor's age is not a valid number
    $errors[] = 'minor_age_error=Minors age must be all numbers'; // Add error message
} elseif ($minor_age > 17) { 
    // Check if minor's age exceeds 17 years
    $errors[] = 'minor_age_error=Minor is NOT a minor'; // Add error message
}
$user_data[] = "minor_age=" . urlencode($minor_age); // Append valid minor's age to user_data

// ---------------------------------------------------------------------
// Get the minor's birthdate from the GET request
$minor_birth_date = filter_input(INPUT_GET, 'minor_birthdate'); 
if ($minor_birth_date == null) { 
    // Check if minor's birthdate is empty
    $errors[] = 'minor_birth_date_error=Minor birthdate is required'; // Add error message
} 
$user_data[] = "minors_birth_date=" . urlencode($minor_birth_date); // Append valid birthdate to user_data

// ---------------------------------------------------------------------
// Get the street from the GET request
$street = filter_input(INPUT_GET, 'street'); 
if ($street == null) { 
    // Check if street is empty
    $errors[] = 'street_error=Street is required'; // Add error message
} 
$user_data[] = "street=" . urlencode($street); // Append valid street to user_data

// ---------------------------------------------------------------------
// Get the city from the GET request
$city = filter_input(INPUT_GET, 'city'); 
if ($city == null) { 
    // Check if city is empty
    $errors[] = 'city_error=City is required'; // Add error message
} 
$user_data[] = "city=" . urlencode($city); // Append valid city to user_data

// ---------------------------------------------------------------------
// Get the state from the GET request
$state = filter_input(INPUT_GET, 'state'); 
if ($state == null) { 
    // Check if state is empty
    $errors[] = 'state_error=State is required'; // Add error message
} 
$user_data[] = "state=" . urlencode($state); // Append valid state to user_data

// ---------------------------------------------------------------------
// Get the zip code from the GET request and ensure it's an integer
$zip = filter_input(INPUT_GET, 'zip', FILTER_VALIDATE_INT); 
if ($zip == null) { 
    // Check if zip code is empty
    $errors[] = 'zip_error=Zip is required'; // Add error message
} elseif (!$zip) { 
    // Check if zip code is not a valid number
    $errors[] = 'zip_error=Zip must be numbers'; // Add error message
} 
$user_data[] = "zip=" . urlencode($zip); // Append valid zip code to user_data

// ---------------------------------------------------------------------
// Get the email from the GET request and validate its format
$email = filter_input(INPUT_GET, 'email', FILTER_VALIDATE_EMAIL); 
if ($email == null) { 
    // Check if email is empty
    $errors[] = "email_error=Email is required"; // Add error message
} elseif (!$email) { 
    // Check if email format is invalid
    $errors[] = 'email_error=Email formatting required'; // Add error message
} 
$user_data[] = "email=" . urlencode($email); // Append valid email to user_data

// ---------------------------------------------------------------------
// Get the signature from the GET request
$signature = filter_input(INPUT_GET, 'signature'); 
if ($signature == null) { 
    // Check if signature is empty
    $errors[] = 'signature_error=Signature is required'; // Add error message
} elseif (strlen($signature) < 3) { 
    // Check if signature is less than 3 characters
    $errors[] = 'signature_error=Signature must be longer than 3 chars'; // Add error message
} 
$user_data[] = "signature=" . urlencode($signature); // Append valid signature to user_data

// ---------------------------------------------------------------------
// Get the authorization for play
$authorize_play = filter_input(INPUT_GET, 'authorize_play', FILTER_VALIDATE_BOOLEAN); 
$page = "waiver.php?"; // Base URL for redirection

// Check if there are any errors
if (count($errors) > 0) {
    foreach ($errors as $error) { 
        // Append each error to the URL
        $page .= $error . '&'; 
    } 
    foreach ($user_data as $data) { 
        // Append each user data to the URL
        $page .= $data . '&'; 
    } 
    header("Location: $page"); // Redirect to the page with errors and data
} 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="styles.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carnival Waiver</title>
</head>
<body>
    <h1 id="head_waiver">ZW - Carnival Waiver Result<img src="ferris_wheel.jpg" alt="Ferris Wheel"></h1>
    <div id="results.php">
        <?php 
        if ($authorize_play) { // Check if authorization is granted
            echo "Congratulations your minor ($minor_name) is cleared to play"; // Display success message
        } else { 
            echo 'Sorry, your permission is required :('; // Display failure message
        } 
        ?>
    </div>         
</body>
</html>
