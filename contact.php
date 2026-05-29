<?php
// A simple, single-file contact form script.

// This variable will hold a success message after the form is submitted.
$success_message = '';

// Check if the form has been submitted using the POST method.
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic sanitization for the input data.
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));

    // In a real application, you would now:
    // 1. Validate the data more thoroughly.
    // 2. Send an email.
    // 3. Save the data to a database.

    // For this example, we'll just set a success message.
    if (!empty($name) && !empty($email)) {
        $success_message = 'Thank you for contacting us, ' . $name . '! Your form has been submitted successfully.';
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Contact Form</title>
        <style>
            body { font-family: sans-serif; }
            .container { width: 500px; margin: 0 auto; }
            .form-group { margin-bottom: 15px; }
            label { display: block; margin-bottom: 5px; }
            input[type="text"], input[type="email"] { width: 100%; padding: 8px; }
            .success { color: green; font-weight: bold; margin-bottom: 15px; }
        </style>
    </head>
    <body>
        <div class="container">
            <h2>Contact Us</h2>

            <?php if ($success_message): ?>
                <p class="success"><?php echo $success_message; ?></p>
            <?php endif; ?>

            <form method="POST" action="contact.php">
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone:</label>
                    <input type="text" id="phone" name="phone">
                </div>
                
                <button type="submit">Submit</button>
            </form>
        </div>
    </body>
</html>
