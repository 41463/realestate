<?php
include 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    
    $fullname = $first . " " . $last;

    
    $sql = "INSERT INTO contacts (name, email, message)
            VALUES ('$fullname', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        
        echo '
        <html>
        <head>
          <style>
            body {
              font-family: "Poppins", sans-serif;
              background-color: #f4f6f8;
              display: flex;
              justify-content: center;
              align-items: center;
              height: 100vh;
            }
            .msg-box {
              background: #e6ffed;
              border: 2px solid #28a745;
              padding: 30px 50px;
              border-radius: 15px;
              text-align: center;
              box-shadow: 0 4px 12px rgba(0,0,0,0.1);
              animation: fadeIn 0.5s ease-in-out;
            }
            .msg-box h2 {
              color: #218838;
              margin-bottom: 10px;
            }
            .msg-box p {
              color: #555;
              margin-bottom: 15px;
            }
            .msg-box a {
              text-decoration: none;
              background: #28a745;
              color: white;
              padding: 8px 16px;
              border-radius: 6px;
              transition: background 0.3s;
            }
            .msg-box a:hover {
              background: #218838;
            }
            @keyframes fadeIn {
              from { opacity: 0; transform: scale(0.95); }
              to { opacity: 1; transform: scale(1); }
            }
          </style>
        </head>
        <body>
          <div class="msg-box">
            <h2>✅ Message Sent Successfully!</h2>
            <p>Thank you for contacting us. We’ll get back to you soon.</p>
            <a href="contact.html">Go Back</a>
          </div>
        </body>
        </html>
        ';
    } else {
        echo "❌ Error: " . $conn->error;
    }

    $conn->close();
}
?>
