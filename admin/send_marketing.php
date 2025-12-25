<!-- admin/send_marketing.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Send Marketing Email</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        form { max-width: 600px; margin: auto; }
        input, textarea { width: 100%; margin-bottom: 10px; padding: 10px; }
        button { background: #28a745; color: white; border: none; padding: 10px 20px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Send Newsletter to All Subscribers</h2>
    <form action="process_send.php" method="POST">
        <input type="text" name="subject" placeholder="Email Subject" required>
        <textarea name="message" rows="10" placeholder="Write your HTML or Text message here..." required></textarea>
        <button type="submit">Send to All Subscribers</button>
    </form>
</body>
</html>