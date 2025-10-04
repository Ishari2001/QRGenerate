<!DOCTYPE html>
<html>
<head>
    <title>QR Code Details</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; }
        .card {
            max-width: 500px;
            margin: auto;
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 8px;
        }
        h1 { text-align: center; }
    </style>
</head>
<body>
    <div class="card">
        <h1>QR Code Details</h1>
        <p><strong>Email:</strong> {{ $submission->email }}</p>
        <p><strong>Type:</strong> {{ $submission->type ?? 'N/A' }}</p>
        <p><strong>Submitted At:</strong> {{ $submission->created_at }}</p>
    </div>
</body>
</html>
