<?php include('layouts/header.php'); ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg text-center">
            <div class="card-body">
                <?php
                // 1. Verifica se a data de nascimento foi enviada pelo formulário
                if (isset($_POST['data_nascimento']) && !empty($_POST['data_nascimento'])) {
                    $data_nascimento_str = $_POST['data_nascimento'];
                    
                    // Cria um objeto DateTime para manipular a data de nascimento
                    $data_nascimento = new DateTime($data_nascimento_str);
                    
                    // Extrai apenas o dia e o mês (formato dd/mm)
                    $dia_mes_nascimento = $data_nascimento->format('d/m');

                    // 2. Carrega o arquivo XML (como solicitado no roteiro original)
                    $santos = simplexml_load_file("santos.xml");
                    $santo_encontrado = null;

                    // 3. Itera sobre cada tag <santo> no XML
                    foreach ($santos->santo as $santo) {
                        
                        // Cria objetos DateTime para as datas de início e fim do período do santo
                        // Usamos um ano fictício (ex: 2000) para que o PHP possa comparar as datas
                        $dataInicio = DateTime::createFromFormat('d/m', (string)$santo->dataInicio);
                        $dataFim = DateTime::createFromFormat('d/m', (string)$santo->dataFim);
                        $nascimento = DateTime::createFromFormat('d/m', $dia_mes_nascimento);

                        // Lógica para períodos que cruzam o ano (ex: 25/12 a 24/01)
                        // Se a data de início for MAIOR que a data de fim, significa que o período
                        // atravessa a virada do ano.
                        if ($dataInicio > $dataFim) {
                            // O nascimento está no período se for MAIOR que o início OU MENOR que o fim
                            if ($nascimento >= $dataInicio || $nascimento <= $dataFim) {
                                $santo_encontrado = $santo;
                                break;
                            }
                        } else {
                            // Período normal (ex: 25/01 a 24/02)
                            // O nascimento está no período se for MAIOR que o início E MENOR que o fim
                            if ($nascimento >= $dataInicio && $nascimento <= $dataFim) {
                                $santo_encontrado = $santo;
                                break;
                            }
                        }
                    }

                    // 4. Exibe o resultado
                    if ($santo_encontrado) {
                        echo '<h2 class="card-title">Seu Santo Padroeiro é <strong>'. $santo_encontrado->santoNome . '</strong></h2>';
                        echo '<p class="card-text mt-4">'. $santo_encontrado->descricao . '</p>';
                    } else {
                        echo '<div class="alert alert-warning" role="alert">Não foi possível determinar seu santo padroeiro. Verifique se o seu arquivo "santos.xml" cobre todas as datas do ano.</div>';
                    }
                } else {
                    // Caso o usuário tente acessar a página diretamente
                    echo '<div class="alert alert-danger" role="alert">Data de nascimento não informada. Por favor, volte e preencha o formulário.</div>';
                }
                ?>
                <div class="mt-5 d-grid gap-2">
                    <a href="index.php" class="btn btn-secondary btn-lg">Voltar ao Início</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('layouts/footer.php'); ?>
