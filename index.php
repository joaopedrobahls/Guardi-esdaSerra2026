<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guardiões da Serra - Preservação Ambiental</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        .hero-section {
            background: linear-gradient(135deg, rgba(20,40,20,0.85), rgba(40,80,40,0.9)), url('https://unsplash.com');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 80px 0;
        }
        .bio-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .bio-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }
        .bio-img {
            height: 220px;
            object-fit: cover;
            filter: grayscale(20%);
            transition: all 0.5s ease;
        }
        .bio-card:hover .bio-img {
            filter: grayscale(0%);
            scale: 1.05;
        }
    </style>
</head>
<body class="bg-light">

    <header class="hero-section text-center shadow">
        
        <div class="container">
            <h1 class="display-3 fw-bold mb-3">Guardiões da Serra</h1>
            <p class="lead fs-4 mb-4">Monitoramento Comunitário de Queimadas e Biodiversidade no Parque das Araucárias</p>
         <div class="d-flex justify-content-center gap-3 flex-wrap">
    <a href="alerta.php" class="btn btn-danger btn-lg px-4 shadow-sm">
        <i class="bi bi-exclamation-triangle"></i> Denunciar Queimada / Fumaça
    </a>
    <a href="quiz.php" class="btn btn-warning btn-lg px-4 text-dark shadow-sm">
        <i class="bi bi-controller"></i> Jogar Quiz Educativo
    </a>
    <a href="dashboard.php" class="btn btn-success btn-lg px-4 shadow-sm">
        <i class="bi bi-display"></i> Ver Painel de Monitoramento
    </a>
    <a href="fatos.php" class="btn btn-info btn-lg px-4 text-dark shadow-sm">
        <i class="bi bi-book"></i> Fatos Ambientais
    </a>
</div>

    </header>

    <main class="container my-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark">🌳 Guia da Fauna e Flora Local</h2>
            <p class="text-muted">Conheça as principais espécies da nossa região ameaçadas pelos incêndios de inverno em Guarapuava.</p>
        </div>

        <div class="row g-4 justify-content-center">
            
            <div class="col-md-4">
                <div class="card h-100 bio-card">
                    <img src="https://tse1.explicit.bing.net/th/id/OIP.wxEzIpSq3eQxUrtLv2LW9wHaE8?r=0&rs=1&pid=ImgDetMain&o=7&rm=3" class="card-img-top bio-img" alt="Araucária">
                    <div class="card-body">
                        <span class="badge bg-success mb-2">Flora Nativa</span>
                        <h4 class="card-title fw-bold">Araucária (Pinheiro-do-Paraná)</h4>
                        <p class="card-text text-secondary">Árvore símbolo do nosso ecossistema. Suas sementes (pinhão) alimentam dezenas de animais e são fundamentais para a economia e cultura da região serrana.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 bio-card">
                    <img src="https://tse1.mm.bing.net/th/id/OIP.V8RFFrl4697m3Nj-CqumdQHaE8?r=0&rs=1&pid=ImgDetMain&o=7&rm=3" class="card-img-top bio-img" alt="Gralha-Azul">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">Ave Símbolo</span>
                        <h4 class="card-title fw-bold">Gralha-Azul</h4>
                        <p class="card-text text-secondary">A maior reflorestadora da natureza. Ela enterra os pinhões da Araucária no solo para comer depois, mas acaba esquecendo alguns, permitindo o nascimento de novas florestas nativas.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 bio-card">
                    <img src="https://i.pinimg.com/originals/f7/d3/2f/f7d32fd34a520afbf927bceb7a3bee55.jpg" class="card-img-top bio-img" alt="Lobo-Guará">
                    <div class="card-body">
                        <span class="badge bg-warning text-dark mb-2">Mamífero Ameaçado</span>
                        <h4 class="card-title fw-bold">Lobo-Guará</h4>
                        <p class="card-text text-secondary">O maior canídeo da América do Sul. Anda pelos campos de Guarapuava caçando pequenos roedores e frutos selvagens. Sofre intensamente com as queimadas que destroem seu habitat original.</p>
                    </div>
                </div>
            </div>

            
            <div class="col-md-4">
                <div class="card h-100 bio-card">
                    <img src="https://tse1.mm.bing.net/th/id/OIP.8a106qLj_zxnBBGyBSZP0gHaFy?r=0&rs=1&pid=ImgDetMain&o=7&rm=3" class="card-img-top bio-img" alt="Onça Parda">
                    <div class="card-body">
                        <span class="badge bg-danger mb-2">Símbolo da Preservação</span>
                        <h4 class="card-title fw-bold">Onça Parda</h4>
                        <p class="card-text text-secondary">Considerada o animal símbolo da preservação da Serra. Predador topo de cadeia que mantém o equilíbrio ecológico, sendo essencial para a saúde dos ecossistemas locais.</p>
                    </div>
                </div>
            </div>

      
            <div class="col-md-4">
                <div class="card h-100 bio-card">
                    <img src="https://tse2.mm.bing.net/th/id/OIP.SkJe9JDe5_O6meEcnuyc1gHaE8?r=0&rs=1&pid=ImgDetMain&o=7&rm=3" class="card-img-top bio-img" alt="Prevenção de Queimadas">
                    <div class="card-body">
                        <span class="badge bg-secondary mb-2">Prevenção</span>
                        <h4 class="card-title fw-bold">Atitude que Ajuda a Prevenir Queimadas</h4>
                        <p class="card-text text-secondary">Não soltar balões e denunciar imediatamente focos de fogo são atitudes fundamentais para proteger nossas florestas e evitar tragédias ambientais.</p>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <footer class="bg-dark text-white text-center py-4 border-top border-success border-3 mt-5">
        <p class="mb-0">Projeto Científico Guardiões da Serra - ODS 15: Vida Terrestre</p>

</body>
</html>
