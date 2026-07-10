
<?php 
// Retrieve and sanitize input from the URL using the GET method
$first_name = filter_input(INPUT_GET, 'first_name'); // Get the guardian's first name
$last_name = filter_input(INPUT_GET, 'last_name'); // Get the guardian's last name
$minor_name = filter_input(INPUT_GET, 'minor_name'); // Get the minor's name
$minor_age = filter_input(INPUT_GET, 'minor_age'); // Get the minor's age
$minor_birth_date = filter_input(INPUT_GET, 'minor_birthdate'); // Get the minor's birthdate
$street = filter_input(INPUT_GET, 'street'); // Get the street address
$city = filter_input(INPUT_GET, 'city'); // Get the city
$state = filter_input(INPUT_GET, 'state'); // Get the state
$zip = filter_input(INPUT_GET, 'zip'); // Get the zip code
$email = filter_input(INPUT_GET, 'email'); // Get the guardian's email address
$signature = filter_input(INPUT_GET, 'signature'); // Get the signature from the text area
$authorize_play = filter_input(INPUT_GET, 'authorize_play'); // Get the consent for games

// Error messages for each respective input field, if any
$first_name_error = filter_input(INPUT_GET, 'first_name_error'); 
$last_name_error = filter_input(INPUT_GET, 'last_name_error'); 
$minor_name_error = filter_input(INPUT_GET, 'minor_name_error'); 
$minor_age_error = filter_input(INPUT_GET, 'minor_age_error'); 
$minor_birth_date_error = filter_input(INPUT_GET, 'minor_birth_date_error'); 
$street_error = filter_input(INPUT_GET, 'street_error'); 
$city_error = filter_input(INPUT_GET, 'city_error'); 
$state_error = filter_input(INPUT_GET, 'state_error'); 
$zip_error = filter_input(INPUT_GET, 'zip_error'); 
$email_error = filter_input(INPUT_GET, 'email_error'); 
$signature_error = filter_input(INPUT_GET, 'signature_error'); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"> <!-- Character encoding for the document -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Responsive design -->
    <title>Carnival Waiver</title> <!-- Title of the webpage -->
    <link rel="stylesheet" href="styles.css"> <!-- Link to an external CSS file -->
</head>
<body>
    <h1> ZW - Carnival Waiver <img src="ferris_wheel.jpg" alt="Ferris Wheel"></h1> <!-- Main heading with image -->
    
    <div id="waiver"> <!-- Div wrapper for the waiver form -->
        <form action="results.php" method="get"> <!-- Form that submits data to results.php using the GET method -->
            Guardian first name <input type="text" name="first_name" placeholder="first name"><br> <!-- First name input -->
            <div class='errors'><?= $first_name_error ?></div> <!-- Display first name error (if any) -->
            
            Guardian last name <input type="text" name="last_name" placeholder="last name"><br> <!-- Last name input -->
            <div class='errors'><?= $last_name_error ?></div> <!-- Display last name error (if any) -->
            
            Minor's name <input type="text" name="minor_name" placeholder="minor's name"><br> <!-- Minor name input -->
            <div class='errors'><?= $minor_name_error ?></div> <!-- Display minor name error (if any) -->
            
            Minor's age <input type="text" name="minor_age" placeholder="age" size="3"><br> <!-- Minor age input -->
            <div class='errors'><?= $minor_age_error ?></div> <!-- Display minor age error (if any) -->
            
            Minor's birthdate <input type="text" name="minor_birth_date" placeholder="birth date"><br> <!-- Minor birthdate input -->
            <div class='errors'><?= $minor_birth_date_error ?></div> <!-- Display minor birthdate error (if any) -->
            
            Street <input type="text" name="street" placeholder="street"><br> <!-- Street address input -->
            <div class='errors'><?= $street_error ?></div> <!-- Display street error (if any) -->
            
            City <input type="text" name="city" placeholder="city"> <!-- City input -->
            <div class='errors'><?= $city_error ?></div> <!-- Display city error (if any) -->
            
            State <input type="text" name="state" placeholder="state" size="5"> <!-- State input -->
            <div class='errors'><?= $state_error ?></div> <!-- Display state error (if any) -->
            
            Zip <input type="text" name="zip" placeholder="zip" size="5"><br> <!-- Zip code input -->
            <div class='errors'><?= $zip_error ?></div> <!-- Display zip code error (if any) -->
            
            Guardian's email address <input type="email" name="email" placeholder="email"><br> <!-- Email input -->
            <div class='errors'><?= $email_error ?></div> <!-- Display email error (if any) -->
            
            Please type your name in the text area <br> <!-- Instruction for signature input -->
            <div class='errors'><?= $signature_error ?></div> <!-- Display signature error (if any) -->
            
            <textarea name="signature" cols="30" rows="3"></textarea><br> <!-- Text area for signature -->
            
            I agree to allow my child to play Dial-a-Fortune games <!-- Consent statement -->
            <input type="radio" name="authorize_play" value="true">Yes <!-- Consent options -->
            <input type="radio" name="authorize_play" value="false">No<br> <!-- Consent options -->
            
            <input type="submit" value="Submit"> <!-- Submit button for the form -->
        </form>
    </div>
</body>
</html>
