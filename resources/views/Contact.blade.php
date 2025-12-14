<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        header { background: #333; color: white; padding: 1rem; text-align: center; }
        nav a { color: white; margin: 0 1rem; text-decoration: none; }
        main { padding: 2rem; }
        form { max-width: 600px; margin: 0 auto; }
        label { display: block; margin: 0.5rem 0; }
        input, textarea { width: 100%; padding: 0.5rem; margin-bottom: 1rem; }
        button { padding: 0.5rem 1rem; background: #333; color: white; border: none; }
        footer { background: #333; color: white; text-align: center; padding: 1rem; position: fixed; bottom: 0; width: 100%; }
    </style>
</head>
<body>
    <header>
        <h1>My Sample Website</h1>
    </header>
    <main>
        <h2>Contact Us</h2>
        <p>Feel free to reach out to us using the form below.</p>
        <form>
            <label>Name:</label>
            <input type="text" name="name">
            
            <label>Email:</label>
            <input type="email" name="email">
            
            <label>Message:</label>
            <textarea name="message" rows="5"></textarea>
            
            <button type="submit">Send Message</button>
        </form>
    </main>
    <footer>
        &copy; 2025 My Sample Website
    </footer>
</body>
</html>