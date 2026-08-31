<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fatos Ambientais - Guardiões da Serra</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(180deg, #f0fdf4, #ffffff);
        }
        header {
            background: linear-gradient(135deg, #2e7d32, #388e3c);
            animation: fadeInDown 1.2s ease;
        }
        .fact-card {
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            background: #ffffff;
            animation: fadeInUp 1s ease;
        }
        .fact-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 12px 28px rgba(0,0,0,0.2);
        }
        .fact-card h4 {
            color: #2e7d32;
        }
        footer {
            background: #1b5e20;
        }
        @keyframes fadeInUp {
            from {opacity: 0; transform: translateY(30px);}
            to {opacity: 1; transform: translateY(0);}
        }
        @keyframes fadeInDown {
            from {opacity: 0; transform: translateY(-30px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

    <header class="text-white text-center py-5 shadow">
        <h1 class="display-4 fw-bold">🌱 Fatos Ambientais</h1>
        <p class="lead">Curiosidades e informações científicas sobre a Serra e sua biodiversidade</p>
        <a href="index.php" class="btn btn-light btn-lg mt-3 shadow-sm">
            <i class="bi bi-arrow-left"></i> Voltar à Página Inicial
        </a>
    </header>

    <main class="container my-5">
        <div class="row g-4">

            <div class="col-md-6">
                <div class="card fact-card p-4">
                    <h4 class="fw-bold"><i class="bi bi-fire text-danger"></i> Queimadas e Impacto</h4>
                    <p class="text-secondary">As queimadas reduzem a fertilidade do solo, liberam gases de efeito estufa e podem levar até 30 anos para que a vegetação nativa se recupere.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card fact-card p-4">
                    <h4 class="fw-bold"><i class="bi bi-tree-fill text-success"></i> Araucária em Risco</h4>
                    <p class="text-secondary">A Araucária está na lista de espécies ameaçadas. Sua reprodução depende da dispersão feita por animais como a Gralha-Azul.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card fact-card p-4">
                    <h4 class="fw-bold"><i class="bi bi-shield-check text-warning"></i> Lobo-Guará</h4>
                    <p class="text-secondary">O Lobo-Guará é uma espécie guarda-chuva: ao protegê-lo, diversas outras espécies menores também são preservadas.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card fact-card p-4">
                    <h4 class="fw-bold"><i class="bi bi-droplet-fill text-info"></i> Importância da Serra</h4>
                    <p class="text-secondary">As florestas da Serra funcionam como reservatórios de água, regulando o clima e abastecendo rios que cortam toda a região de Guarapuava.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card fact-card p-4">
                    <h4 class="fw-bold"><i class="bi bi-bird text-primary"></i> Gralha-Azul</h4>
                    <p class="text-secondary">Cada Gralha-Azul pode enterrar centenas de pinhões por temporada, regenerando as florestas de Araucária.</p>
                </div>
            </div>

           <div class="col-md-6">
    <div class="card fact-card p-4">
        <h4 class="fw-bold"><i class="bi bi-wind text-primary"></i> Queimadas no Inverno</h4>
        <p class="text-secondary">Em Guarapuava, o inverno seco e com geadas favorece o aumento das queimadas, pois a vegetação fica mais vulnerável ao fogo.</p>
    </div>
</div>


        </div>
    </main>

    <footer class="text-white text-center py-4 mt-5">
        <p class="mb-0">Projeto Científico Guardiões da Serra - Fatos Ambientais</p>
    </footer>

</body>
</html>
