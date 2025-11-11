<!-- contact.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - Box Cricket Slot Provider</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f9f9f9;
      color: #333;
    }

    header {
      background-color: #008080;
      padding: 15px 0;
      text-align: center;
    }

    header nav a {
      margin: 0 15px;
      color: #fff;
      text-decoration: none;
      font-size: 18px;
      font-weight: 500;
    }

    header nav a:hover {
      text-decoration: underline;
    }

    .contact-container {
      max-width: 900px;
      margin: 50px auto;
      padding: 20px;
      text-align: center;
    }

    .contact-container h1 {
      font-size: 36px;
      margin-bottom: 15px;
      color: #1f2323ff;
    }

    .contact-container p {
      font-size: 18px;
      margin-bottom: 25px;
      color: #555;
    }

    form {
      max-width: 600px;
      margin: 0 auto;
      text-align: left;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
      color: #333;
    }

    input, textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
    }

    textarea {
      resize: none;
      height: 120px;
    }

    button {
      background-color: #008080;
      color: #fff;
      border: none;
      padding: 12px 30px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 18px;
    }

    button:hover {
      background-color: #006666;
    }

    .info {
      margin-top: 40px;
      font-size: 16px;
      color: #444;
    }
  </style>
</head>
<body>

  <div class="contact-container">
    <h1>Contact Us</h1>
    <p>Have questions about booking cricket slots? Get in touch with us today!</p>

    <form action="submit_contact.php" method="POST">
      <label for="name">Full Name</label>
      <input type="text" id="name" name="name" placeholder="Enter your full name" required>

      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" placeholder="Enter your email" required>

      <label for="message">Message</label>
      <textarea id="message" name="message" placeholder="Write your message..." required></textarea>

      <button type="submit">Send Message</button>
    </form>

    <div class="info">
      <p><strong>Email:</strong> support@playhouse.com</p>
      <p><strong>Phone:</strong> +91 900000000</p>
      <p><strong>Location:</strong> Surat, Gujarat, India</p>
    </div>
  </div>
</body>
</html>
