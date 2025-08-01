<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div style="border: 1px solid black; padding: 20px; margin: 20px;">
        <h1>Profile</h1>
        <form action="/update-profile/{{ $user->id }}" method="POST">
            @csrf
            @method('PUT')
            <label for="title">Name:</label><br>
            <input type="text" id="title" name="name" value="{{ $user->name }}"><br>
            <label for="body">email:</label><br>
            <input type="email" id="title" name="email" value="{{ $user->email }}"><br>
            <button type="submit">Update Profile</button>
        </form>
    </div>
</body>
</html>
