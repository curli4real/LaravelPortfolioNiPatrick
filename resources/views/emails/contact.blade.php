<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Contact Form Submission</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: auto; padding: 20px; border: 1px solid #eee; background-color: #f9f9f9; }
        h2 { color: #2c3e50; }
        p { margin: 5px 0; }
        .label { font-weight: bold; }
        .pseudo-from { font-weight: bold; color: #2c3e50; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>New Contact Form Submission</h2>

        <!-- Pseudo sender -->
        <p class="pseudo-from">From: {{ $pseudoFrom }}</p>

        <p><span class="label">Subject:</span> {{ $data['subject'] }}</p>
        <p><span class="label">Message:</span></p>
        <p>{{ $data['message'] }}</p>
    </div>
</body>
</html>
