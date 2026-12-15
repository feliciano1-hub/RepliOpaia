<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>

<body>
    <h2>Nova Candidatura</h2>

    <p><strong>Nome:</strong> {{ $dados['first-name'] }} {{$dados['last-name']}}</p>
    <p><strong>Idade:</strong> {{ 2026 - $dados['year-birth'] }}</p>
    <p><strong>Nacionalidade:</strong> {{ $dados['nationality'] }}</p>
    <p><strong>Pais de Residência:</strong> {{ $dados['residence'] }}</p>
    <p><strong>Educação:</strong> {{ $dados['education'] }}</p>
    <p><strong>Email:</strong> {{ $dados['email'] }}</p>
    <p><strong>Telefone:</strong> {{ $dados['mobile-phone'] }}</p>
    <p><strong>Curso:</strong> {{ $dados['degree'] }}</p>
    <p><strong>Licensa de condução:</strong>
        @if (isset($dados['licensebox']))
        Sim
        @else
        Não
        @endif
    </p>
    <p><strong>Primeiro Trabalho:</strong>
        @if (isset($dados['jobbox']))
        Sim
        @else
        Não
        @endif
    </p>


    @if(intval($dados['jobs'])>0)
       <h2>Experiencia de Trabalho</h2>
        @for ($i =1 ; $i<=intval($dados['jobs']); $i++)
            <p><strong>Empresa:</strong> {{ $dados['company-'.$i] }}</p>
            <p><strong>Início:</strong> {{ $dados['start-year-'.$i] }}</p>
            <p><strong>Fim:</strong> {{ $dados['end-year-'.$i] }}</p>
            <p style="width: 500px"><strong>Descrição:</strong> {{ $dados['description-'.$i] }}</p>
        @endfor
    @endif

</body>

</html>