<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transcript Verification - Beder University College</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            text-align: center;
            padding: 50px;
        }
        .container {
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 1000px;
            margin: 0 auto;
        }
        h1 {
            color: #2c3e50;
            font-size: 24px;
            margin-bottom: 20px;
        }
        p {
            color: #7f8c8d;
            font-size: 16px;
        }
        .transcript-info {
            margin-top: 30px;
            font-size: 18px;
            color: #34495e;
        }
        .transcript-info strong {
            font-weight: bold;
        }
        .university-info {
            margin-top: 40px;
            font-size: 14px;
            color: #95a5a6;
        }
        .university-info a {
            color: #2980b9;
            text-decoration: none;
        }
        .university-info a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Transcript Verification</h1>
        <p>This page confirms the authenticity of a transcript issued by <br> <strong>WESTERN BALKANS University</strong>.</p>
        <div class="transcript-info">
            <p><strong>Transcript Key:</strong> {{ $transcript->transcript_key }}</p>
            @if ($transcript->student_id != 2579 && $transcript->student_id != 3356)
                <p><strong>Issue Date:</strong> {{ $transcript->issue_date->format('F d, Y') }}</p>
            @endif
        </div>
        <p>This transcript has been officially verified and is recognized by WESTERN BALKANS University. <br> Any modifications or alterations to this transcript will void its authenticity.</p>
        <div class="university-info">
            <p>WESTERN BALKANS University<br>Official Website: <a href="https://beder.edu.al">beder.edu.al</a></p>
        </div>
    </div>
</body>
</html>

