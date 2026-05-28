<?php
// 1. INITIALIZE VARIABLES
$name = $email = $message = "";
$errors = [];
$success_message = "";

// 2. PROCESS FORM SUBMISSION (Only runs when the form is POSTed)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitize inputs to prevent XSS
    $name    = htmlspecialchars(trim($_POST['name']));
    $email   = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars(trim($_POST['message']));

    // Validate inputs
    if (empty($name)) {
        $errors[] = "Name is required.";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "A valid email address is required.";
    }
    
    if (empty($message)) {
        $errors[] = "Message cannot be empty.";
    }

    // If no errors, process the data (e.g., save to DB or send email)
    if (empty($errors)) {
        // logic to send email or insert into database goes here
        
        $success_message = "Thank you, $name! Your message has been received.";
        
        // Clear form fields after success
        $name = $email = $message = "";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>One-Page PHP Form</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 40px; color: #333; }
        .container { max-width: 500px; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin: 0 auto; }
        h2 { margin-top: 0; color: #4A90E2; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #4A90E2; color: white; border: none; padding: 12px 20px; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
        button:hover { background: #357ABD; }
        .error { color: #D9534F; background: #F2DEDE; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .success { color: #3C763D; background: #DFF0D8; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Contact Us</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p style="margin: 5px 0;"><?php echo $error; ?></p>
            <?php endofach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success_message)): ?>
        <div class="success">
            <p style="margin: 0;"><?php echo $success_message; ?></p>
        </div>
    <?php endif; ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?php echo $name; ?>">
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo $email; ?>">
        </div>

        <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5"><?php echo $message; ?></textarea>
        </div>

        <button type="submit">Submit</button>
    </form>
</div>

</body>
</html>
