<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ficha PEI enviada</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body {
            min-height: 100vh;
            background: #f4f6f9;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .success-card {
            width: 100%;
            max-width: 650px;
            margin: 20px;
            background: #ffffff;
            border-radius: 12px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.10);
        }

        .success-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: #198754;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            font-weight: bold;
        } </style>
</head>
<body>
<div class="success-card">
    <div class="success-icon"> ✓</div>
    <h1 class="mb-3">Ficha PEI enviada!</h1>
    <p class="lead"> As informações foram recebidas com sucesso. </p>
    <p class="text-muted"> A ficha de <strong>{{ $ficha->nome_crianca }}</strong> foi registrada e finalizada. </p>
    <div class="alert alert-success mt-4 mb-0"> Obrigado por preencher as informações.</div>
</div>
</body>
</html>
