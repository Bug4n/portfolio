<!doctype html>
<html lang="en">
<body>
    <h1>New portfolio contact message</h1>
    <p><strong>Name:</strong> {{ $name }}</p>
    <p><strong>Email:</strong> {{ $email }}</p>
    @if ($company)
        <p><strong>Company:</strong> {{ $company }}</p>
    @endif
    <h2>Message</h2>
    <p style="white-space: pre-wrap">{{ $contactMessage }}</p>
</body>
</html>
