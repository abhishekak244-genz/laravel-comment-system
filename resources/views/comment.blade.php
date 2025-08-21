<!DOCTYPE html>
<html>
<head>
    <title>Laravel Form</title>
</head>
<body>
    <h2>Submit Your Comment</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('comment.store') }}" method="post">
        @csrf
        <label>Name:</label>
        <input type="text" name="name"><br><br>

        <label>Email:</label>
        <input type="email" name="email"><br><br>

        <label>Message:</label>
        <textarea name="message"></textarea><br><br>

        <button type="submit">Submit</button>
    </form>
</body>
</html>
