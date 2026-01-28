
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Submission</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f6f6f6;
      color: #333;
      padding: 20px;
    }
    .container {
      background: #ffffff;
      border-radius: 6px;
      padding: 20px;
      max-width: 600px;
      margin: 0 auto;
    }
    h2 {
      color: #3498db;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    th, td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: left;
    }
    .footer {
      margin-top: 30px;
      font-size: 12px;
      color: #999;
      text-align: center;
    }
    .btn {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background-color: #3498db;
      color: #fff;
      border-radius: 4px;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Hello, {{ $user_name }}</h2>

    <p>A user has submitted a message through the contact form:</p>

    <table>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Message</th>
      </tr>
      <tr>
        <td>{{ $visitorUser->name ?? 'N/A' }}</td>
        <td>{{ $visitorUser->email ?? 'N/A' }}</td>
        <td>{{ $visitorUser->phone ?? 'N/A' }}</td>
        <td>{{ $visitorUser->message ?? 'N/A' }}</td>
      </tr>
    </table>

    <a href="{{ url('/') }}" class="btn">Visit FutureStarr.com</a>

    <div class="footer">
      © {{ date('Y') }} FutureStarr.com — All rights reserved.<br>
      This message was automatically sent from the contact form.
    </div>
  </div>
</body>
</html>
