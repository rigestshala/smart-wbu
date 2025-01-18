<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            background-color: #f8f8f8;
            margin: 0;
            padding: 0;
        }
        h1 {
            color: #4CAF50;
        }
        h3 {
            color: #555;
        }
        .birthday-gif {
            width: 80%;
            max-width: 400px;
            border-radius: 8px;
        }
        footer {
            margin-top: 20px;
            font-size: 12px;
            color: #888;
        }
    </style>
</head>
<body>
    <div>
        <h1>Dear {{ $name }},</h1>
        <h3>Happy Birthday from Bedër University College!</h3>
        <p>On this special day, we wish you all the happiness, success, and joy in both your academic journey and future career.</p>
        <p>May your day be filled with celebration and wonderful moments with your loved ones!</p>
        <img class="birthday-gif" src="https://i.pinimg.com/originals/c5/89/1e/c5891ee6a3c3fe70ccc85e99e2d8a5de.gif" alt="Happy Birthday GIF">
        <footer>
            <p>Best regards, <br> The Bedër University College Team</p>
        </footer>
    </div>
</body>
</html>
