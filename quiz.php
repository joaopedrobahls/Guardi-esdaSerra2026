<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Quiz Guardiões da Serra</title>
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1b3d2f, #244d3b);
            background-attachment: fixed;
            color: #fff;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            border-radius: 15px;
            background: rgba(255,255,255,0.9);
            animation: fadeIn 1s ease;
        }
        .btn {
            transition: transform 0.2s ease, background 0.3s ease;
        }
        .btn:hover {
            transform: scale(1.05);
        }
        #quiz-container, #final-container {
            animation: fadeInUp 0.8s ease;
        }
        @keyframes fadeIn {
            from {opacity: 0;}
            to {opacity: 1;}
        }
        @keyframes fadeInUp {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
        input.form-control {
            border-radius: 10px;
            border: 2px solid #198754;
            transition: box-shadow 0.3s ease;
        }
        input.form-control:focus {
            box-shadow: 0 0 10px #198754;
        }
    </style>
</head>
<body class="py-5">
    <div class="container text-center" style="max-width: 600px;">
        <div class="card p-4 shadow">
            <h2 class="mb-4 text-success">🎮 Jogo da Prevenção</h2>
            <div id="quiz-container">
                <p id="pergunta" class="fs-5 fw-bold"></p>
                <div id="alternativas" class="d-grid gap-2"></div>
            </div>
            
            <div id="final-container" class="d-none">
                <h3 class="text-success">Parabéns! Você terminou!</h3>
                <p class="fs-4">Sua pontuação: <span id="pontos-finais">0</span>/5</p>
                <form action="salvar_ranking.php" method="POST" class="mt-3">
                    <input type="hidden" name="pontos" id="input-pontos">
                    <div class="mb-3">
                        <input type="text" name="nome" class="form-control" placeholder="🌱 Seu Nome" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="escola" class="form-control" placeholder="🏫 Sua Escola">
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-bold">
                        <i class="bi bi-trophy-fill"></i> Salvar no Ranking da Feira
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const perguntas = [
            { p: "Qual o principal agente causador de incêndios no inverno em Guarapuava?", a: ["Balões e fogueiras", "Raios", "Frio"], c: 0 },
            { p: "Qual ave ajuda a plantar a Araucária na nossa região?", a: ["Lobo-Guará", "Gralha-Azul", "Quati"], c: 1 },
            { p: "O que fazer ao ver fumaça suspeita na mata?", a: ["Tentar apagar sozinho", "Ignorar", "Avisar os bombeiros (193) ou usar o site"], c: 2 },
            { p: "Qual animal é considerado símbolo da preservação da Serra?", a: ["Onça-parda", "Tatu-bola", "Tamanduá-bandeira"], c: 0 },
            { p: "Qual atitude ajuda a prevenir queimadas?", a: ["Queimar lixo doméstico", "Não soltar balões e denunciar focos de fogo", "Deixar fogueiras acesas"], c: 1 }
        ];

        let indexAtual = 0;
        let score = 0;

        function carregarPergunta() {
            if (indexAtual >= perguntas.length) {
                document.getElementById('quiz-container').classList.add('d-none');
                document.getElementById('final-container').classList.remove('d-none');
                document.getElementById('pontos-finais').innerText = score;
                document.getElementById('input-pontos').value = score;
                return;
            }
            let q = perguntas[indexAtual];
            document.getElementById('pergunta').innerText = q.p;
            let altDiv = document.getElementById('alternativas');
            altDiv.innerHTML = '';
            q.a.forEach((opt, i) => {
                altDiv.innerHTML += `<button class="btn btn-outline-success text-start fw-bold" onclick="checar(${i})">${opt}</button>`;
            });
        }

        function checar(escolha) {
            if (escolha === perguntas[indexAtual].c) score++;
            indexAtual++;
            carregarPergunta();
        }

        carregarPergunta();
    </script>
</body>
</html>
