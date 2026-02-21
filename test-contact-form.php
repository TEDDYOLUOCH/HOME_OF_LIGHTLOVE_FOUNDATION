<!DOCTYPE html>
<html>
<head>
    <title>Test Contact Form</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 300px; padding: 8px; border: 1px solid #ccc; }
        button { background: #6B46C1; color: white; padding: 10px 20px; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Test Contact Form</h1>
    
    <form action="handlers/contact_handler.php" method="POST">
        <div class="form-group">
            <label for="name">Name *</label>
            <input type="text" id="name" name="name" required value="Test User">
        </div>
        
        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" required value="test@example.com">
        </div>
        
        <div class="form-group">
            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" value="Test Subject">
        </div>
        
        <div class="form-group">
            <label for="message">Message *</label>
            <textarea id="message" name="message" required rows="5">This is a test message to verify the contact form is working properly.</textarea>
        </div>
        
        <button type="submit">Send Test Message</button>
    </form>
    
    <hr>
    
    <h2>Quick Test Links:</h2>
    <p><a href="contact.php">Go to Contact Page</a></p>
    <p><a href="test-contact.php">Run PHP Tests</a></p>
</body>
</html>
