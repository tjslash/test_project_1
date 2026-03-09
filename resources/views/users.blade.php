<!DOCTYPE html>
<html>
<head>
    <title>Registered Users</title>
    <style>
        .user { display: inline-block; margin: 10px; text-align: center; }
        img { max-width: 100px; max-height: 100px; border-radius: 50%; }
    </style>
</head>
<body>
    <h1>Registered Users</h1>
    @foreach($users as $index => $user)
        <div class="user">
            <p>{{ $index+1 }}.</p>
            <img src="{{ $user->avatar }}" alt="Avatar">
            <p>{{ $user->nickname }}</p>
        </div>
    @endforeach
</body>
</html>