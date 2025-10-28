<?php include('layouts/header.php'); ?>
<head>
    <body>
<h1 class="text-center mb-4">Descubra o seu Santo Padrinho</h1>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-lg">
            <div class="card-body">
                <p class="card-text text-center">Insira sua data de nascimento para descobrir o seu Santo amigo do céu,no qual lhe acompanhará durante todo este ano. </p>
            
                <form id="santo-form" method="POST" action="show_saint.php" class="mt-4">
                    <div class="mb-3">
                        <label for="data_nascimento" class="form-label">Data de Nascimento:</label>
                        
                        <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" required>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">Consultar Santo Padrinho</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</head>
<?php include('layouts/footer.php'); ?>
