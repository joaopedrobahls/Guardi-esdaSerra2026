<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tipo = $_POST['tipo'];
    $descricao = $_POST['descricao'];
    $lat = $_POST['latitude'];
    $lng = $_POST['longitude'];
    
   
    $extensao = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $novo_nome = md5(uniqid()) . "." . $extensao;
    $diretorio = "uploads/";
    
    if (move_uploaded_file($_FILES['foto']['tmp_name'], $diretorio . $novo_nome)) {
        $stmt = $conn->prepare("INSERT INTO alertas (tipo, descricao, latitude, longitude, imagem) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $tipo, $descricao, $lat, $lng, $novo_nome);
        $stmt->execute();
        echo "<script>alert('Alerta enviado com sucesso!'); window.location.href='index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Guardiões da Serra - Enviar Alerta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #1b3d2f, #244d3b);
            background-attachment: fixed;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            border-radius: 15px;
            animation: fadeIn 1s ease;
            background: rgba(255,255,255,0.95);
        }
        .card-header {
            font-size: 1.3rem;
            font-weight: bold;
            text-align: center;
            animation: slideDown 0.8s ease;
        }
        .btn {
            transition: transform 0.2s ease, background 0.3s ease;
        }
        .btn:hover {
            transform: scale(1.05);
        }
        input.form-control, textarea.form-control, select.form-select {
            border-radius: 10px;
            border: 2px solid #198754;
            transition: box-shadow 0.3s ease;
        }
        input.form-control:focus, textarea.form-control:focus, select.form-select:focus {
            box-shadow: 0 0 10px #198754;
        }
        @keyframes fadeIn {
            from {opacity: 0;}
            to {opacity: 1;}
        }
        @keyframes slideDown {
            from {transform: translateY(-20px); opacity: 0;}
            to {transform: translateY(0); opacity: 1;}
        }
    </style>
</head>
<body>
    <div class="container my-5" style="max-width: 600px;">
        <div class="card shadow">
            <div class="card-header bg-danger text-white"><h3>🚨 Canal de Alerta Popular</h3></div>
            <div class="card-body">
                <form action="alerta.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tipo de Ocorrência</label>
                        <select name="tipo" class="form-select" required>
                            <option value="fumaca">Foco de Fumaça / Incêndio</option>
                            <option value="animal">Animal Silvestre Ferido</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Relato / Detalhes</label>
                        <textarea name="descricao" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Foto da Ocorrência</label>
                        <input type="file" name="foto" class="form-control" accept="image/*" required>
                    </div>
                    
                 
                    <input type="hidden" name="latitude" id="latitude">
                    <input type="hidden" name="longitude" id="longitude">

                    <button type="submit" class="btn btn-danger w-100 fw-bold">
                        <i class="bi bi-send-fill"></i> Enviar Alerta Ecológico
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
   
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;
            }, function() {
                alert("Para o alerta funcionar melhor, ative o GPS do seu dispositivo.");
            });
        }
    </script>
</body>
</html>
