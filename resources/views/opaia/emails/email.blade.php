<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Novo contacto</h2>

<p><strong>Nome:</strong> {{ $dados['name'] }}</p>

<p><strong>Email:</strong> {{ $dados['email'] }}</p>
<p><strong>Subject:</strong>{{$dados['subject']}}</p>

<p><strong>Mensagem:</strong></p>

<p>{{ $dados['message']}}</p>
</body>
</html>