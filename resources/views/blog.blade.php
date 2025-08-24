<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Blog</title>
</head>
<body>
    @forelse ($artikel as $data )
        <h2>{{ $data['judul'] }}</h2>
        <h2>{{ $data['isi'] }}</h2>
    @empty
    <h3>data belum ada</h3>
        
    @endforelse
</body>
</html>