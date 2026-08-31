<?php
include('config.php');


$alertas = $conn->query("SELECT * FROM alertas ORDER BY data_envio DESC");


$ranking = $conn->query("SELECT * FROM ranking_quiz ORDER BY pontuacao DESC, data_jogo ASC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Controle - Guardiões da Serra</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .navbar-brand {
            font-size: 1.4rem;
        }
        .card {
            border-radius: 12px;
            overflow: hidden;
        }
        .card-header {
            font-weight: bold;
        }
        .list-group-item {
            transition: background 0.2s ease;
        }
        .list-group-item:hover {
            background: #000000;
        }
        .map-link {
            transition: all 0.2s ease;
        }
        .map-link:hover {
            transform: scale(1.05);
        }
        .badge {
            font-size: 0.9rem;
        }
        table thead {
            background: #e9ecef;
        }
        table tbody tr:hover {
            background: #f8f9fa;
        }
    </style>
</head>
<body>

  
    <nav class="navbar navbar-dark bg-dark shadow mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-success" href="index.php">🌲 Guardiões da Serra</a>
            <span class="navbar-text text-white">Painel Central de Monitoramento</span>
        </div>
    </nav>

    <div class="container mb-5">
        <div class="row g-4">
            
           
            <div class="col-lg-7">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="bi bi-shield-fire text-danger"></i> Alertas da População</h4>
                        <span class="badge bg-danger"><?php echo $alertas->num_rows; ?> Registrados</span>
                    </div>
                    <div class="card-body p-0" style="max-height: 600px; overflow-y: auto;">
                        <?php if($alertas->num_rows == 0): ?>
                            <div class="p-4 text-center text-muted">Nenhum foco de fumaça ou animal ferido relatado ainda.</div>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php while($row = $alertas->fetch_assoc()): ?>
                                    <div class="list-group-item p-3">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h5 class="mb-1 text-capitalize">
                                                <?php echo $row['tipo'] == 'fumaca' ? '🚨 Foco de Fumaça / Incêndio' : '🦊 Animal Silvestre Ferido'; ?>
                                            </h5>
                                            <small class="text-muted"><?php echo date('d/m H:i', strtotime($row['data_envio'])); ?></small>
                                        </div>
                                        <p class="mb-2 text-secondary"><?php echo htmlspecialchars($row['descricao']); ?></p>
                                        
                                        <div class="d-flex align-items-center gap-3 mt-2">
                                            <img src="uploads/<?php echo $row['imagem']; ?>" class="rounded border shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                                            <div>
                                                <a href="https://www.google.com/maps?q=<?php echo $row['latitude']; ?>,<?php echo $row['longitude']; ?>" 
                                                   target="_blank" class="btn btn-sm btn-outline-danger map-link">
                                                    <i class="bi bi-geo-alt-fill"></i> Ver Localização no Mapa
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

          
            <div class="col-lg-5">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="bi bi-trophy-fill text-warning"></i> Melhores Guardiões (Quiz)</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Posição</th>
                                        <th>Nome</th>
                                        <th>Escola</th>
                                        <th class="text-end">Pontos</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $pos = 1;
                                    while($row = $ranking->fetch_assoc()): 
                                    ?>
                                        <tr>
                                            <td>
                                                <?php 
                                                if($pos == 1) echo '🥇';
                                                elseif($pos == 2) echo '🥈';
                                                elseif($pos == 3) echo '🥉';
                                                else echo $pos . 'º';
                                                ?>
                                            </td>
                                            <td class="fw-bold"><?php echo htmlspecialchars($row['nome']); ?></td>
                                            <td class="text-muted small"><?php echo htmlspecialchars($row['escola']); ?></td>
                                            <td class="text-end text-success fw-bold"><?php echo $row['pontuacao']; ?> / 3</td>
                                        </tr>
                                    <?php 
                                    $pos++;
                                    endwhile; 
                                    if($ranking->num_rows == 0):
                                    ?>
                                        <tr><td colspan="4" class="text-center text-muted py-3">Nenhum jogador cadastrado no ranking.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>