<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    @auth
        <p>Congrats you are logged in. Welcome.</p>
        <div border-style="solid" style="border: 1px solid black; padding: 20px; margin: 20px;">
            <form action="/create-post" method="POST">
                @csrf
                <p>Create Post</p>
                <input type="text" name="title" placeholder="Enter post title"><br>
                <textarea name="body" placeholder="Enter post content"></textarea><br>
                <button type="submit">Create Post</button>
            </form>
        </div>
        <h2>Post</h2>
        <div border-style="solid" style="border: 1px solid black; padding: 20px; margin: 20px;">
            @foreach($posts as $post)
                <div>
                    <h2>{{$post['title']}} by {{$post->user->name}}</h2>
                    <p>{{$post['body']}}</p>
                    <p><a href="/edit-post/{{$post->id}}">Edit</a></p>
                    <form action="/delete-post/{{$post->id}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
        <p><a href="/profile/{{$users->id}}">Profile</a></p>
        <form action="/logout" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>

    @else
        <div border-style="solid" style="border: 1px solid black; padding: 20px; margin: 20px;">
            <form action="/register" method="POST">
                @csrf
                <p>Register</p>
                <input type="text" name="name" placeholder="Enter your name"><br>
                <input type="email" name="email" placeholder="Enter your email"><br>
                <input type="password" name="password" placeholder="Enter your password"><br>
                <button type="submit">Register</button>
            </form>
        </div>
        <div border-style="solid" style="border: 1px solid black; padding: 20px; margin: 20px;">
            <form action="/login" method="POST">
                @csrf
                <p>Login</p>
                <input type="text" name="login-name" placeholder="Enter your name"><br>
                <input type="password" name="login-password" placeholder="Enter your password"><br>
                <button type="submit">Login</button>
            </form>
        </div>
    @endauth
</body>
</html>
