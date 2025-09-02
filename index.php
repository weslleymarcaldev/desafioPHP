<?php
// index.php
declare(strict_types=1);

// Helpers simples
function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function is_post(string $action): bool {
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['action'] ?? '') === $action;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Tarefas</title>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
    <h1>Questões!</h1>
    
    <ul>
        <!-- ====== Desafio 1: Antecessor e Sucessor ====== -->
        <?php
            $d1_msg = '';
            if (is_post('d1')) {
                $numero = filter_input(INPUT_POST, 'numero', FILTER_VALIDATE_FLOAT);
                if ($numero === false || $numero === null) {
                    $d1_msg = '<p style="color:#b91c1c;">Informe um número válido.</p>';
                } else {
                    $antecessor = $numero - 1;
                    $sucessor   = $numero + 1;
                    $d1_msg = "<p><strong>Antecessor:</strong> " . h((string)$antecessor) .
                            " &nbsp; <strong>Sucessor:</strong> " . h((string)$sucessor) . "</p>";
                }
            }
        ?>
        <button class="accordion <?= $d1_msg ? 'active' : '' ?>">Desafio 1</button>
        <div class="panel" style="<?= $d1_msg ? 'display:block;' : '' ?>">
        <li>Antecessor e Sucessor</li>
            <h5>Crie um programa simples que recebe um número e exibe seu antecessor e sucessor.</h5>
            <form method="post" action="">
                <input type="hidden" name="action" value="d1">
                <label for="numero">Digite um número:</label>
                <input type="number" id="numero" name="numero" step="any" required>
                <input type="submit" value="Calcular">
                <div class="result"><?= $d1_msg ?></div>
            </form>
            
        </div>

        <!-- ====== Desafio 2: Sorteador de Números (0 a 100) ====== -->
        <?php 
            $d2_msg = '';
            if (is_post('d2')) {
                // random_int é criptograficamente seguro e evita vieses
                $sorteado = random_int(0, 100);
                $d2_msg = "<p><strong>Número sorteado:</strong> {$sorteado}</p>";
            }
        ?>
        <button class="accordion">Desafio 2</button>
        <div class="panel">
            <li>Desafio 2 – Sorteador de Números</li>
            <h5>Implemente um sorteador que gera números aleatórios entre 0 e 100.</h5>
            <form method="post" action="">
                <input type="hidden" name="action" value="d2">
                <input type="submit" value="Sortear 0–100">
                <div class="result"><?= $d2_msg ?></div>
            </form>
        </div>

        <!-- ====== Desafio 3: Conversor simples (cotação fixa) ====== -->
        <?php 
            $d3_msg = '';
            const COTACAO_FIXA = 5.25; // ajuste se quiser
            if (is_post('d3')) {
                $valorBRL = filter_input(INPUT_POST, 'valor_brl', FILTER_VALIDATE_FLOAT);
                if ($valorBRL === false || $valorBRL === null) {
                    $d3_msg = '<p style="color:#b91c1c;">Informe um valor em reais válido.</p>';
                } else {
                    $usd = $valorBRL / COTACAO_FIXA;
                    $d3_msg = "<p>R$ " . number_format($valorBRL, 2, ',', '.') .
                            " &rarr; US$ " . number_format($usd, 2, '.', ',') .
                            " (cotação fixa: " . number_format(COTACAO_FIXA, 2, ',', '.') . ")</p>";
                }
            }
        ?>
        <button class="accordion">Desafio 3</button>
        <div class="panel">
            <li>Desafio 3 – Conversor de Moeda (versão simples)</li>
            <h5>Crie um conversor de real para dólar com cotação fixa.</h5>
            <form method="post" action="">
                <input type="hidden" name="action" value="d3">
                <label for="valor_brl">Valor em BRL:</label>
                <input type="number" id="valor_brl" name="valor_brl" step="0.01" min="0" required>
                <input type="submit" value="Converter (fixo)">
                <div class="result"><?= $d3_msg ?></div>
            </form>
        </div>

        <!-- ====== Desafio 4: Conversor com cotação via API do BCB ====== -->
        <?php
            $d4_msg = '';
            if (is_post('d4')) {
                $valorBRL2 = filter_input(INPUT_POST, 'valor_brl2', FILTER_VALIDATE_FLOAT);
                if ($valorBRL2 === false || $valorBRL2 === null) {
                    $d4_msg = '<p style="color:#b91c1c;">Informe um valor em reais válido.</p>';
                } else {
                    // Série 1 = Dólar comercial venda no SGS (valor diário).
                    // Pegamos a última cotação disponível.
                    $url = 'https://api.bcb.gov.br/dados/serie/bcdata.sgs.1/dados/ultimos/1?formato=json';
                    $opts = ['http' => ['timeout' => 5]];
                    $ctx  = stream_context_create($opts);
                    $json = @file_get_contents($url, false, $ctx);

                    if ($json === false) {
                        $d4_msg = '<p style="color:#b91c1c;">Falha ao obter a cotação no BCB. Tente novamente.</p>';
                    } else {
                        $arr = json_decode($json, true);
                        $cot = isset($arr[0]['valor']) ? (float)str_replace(',', '.', $arr[0]['valor']) : 0.0;
                        if ($cot <= 0) {
                            $d4_msg = '<p style="color:#b91c1c;">Cotação inválida retornada pela API.</p>';
                        } else {
                            $usd2 = $valorBRL2 / $cot;
                            $d4_msg = "<p>R$ " . number_format($valorBRL2, 2, ',', '.') .
                                    " &rarr; US$ " . number_format($usd2, 2, '.', ',') .
                                    " (cotação BCB: " . number_format($cot, 4, ',', '.') . ")</p>";
                        }
                    }
                }
            }
        ?>
        <button class="accordion">Desafio 4</button>
        <div class="panel">
            <li>Desafio 4 – Conversor com Cotação Atualizada via API</li>
            <h5>Use a API do Banco Central (SGS) para obter a cotação do dólar em tempo real e realizar a conversão.</h5>
            <form method="post" action="">
                <input type="hidden" name="action" value="d4">
                <label for="valor_brl2">Valor em BRL:</label>
                <input type="number" id="valor_brl2" name="valor_brl2" step="0.01" min="0" required>
                <input type="submit" value="Converter (BCB)">
                <div class="result"><?= $d4_msg ?></div>
            </form>
        </div>

        <!-- ====== Desafio 5: Analisador de Número Real ====== -->
        <?php
            $d5_msg = '';
            if (is_post('d5')) {
                $real = trim($_POST['numero_real'] ?? '');
                // Aceita vírgula como separador decimal também:
                $canon = str_replace(',', '.', $real);
                if (!is_numeric($canon)) {
                    $d5_msg = '<p style="color:#b91c1c;">Digite um número real válido (ex: 12,34 ou 12.34).</p>';
                } else {
                    $float = (float)$canon;
                    $parte_inteira = (int)floor($float);
                    $fracionaria = $float - $parte_inteira;
                    // Garantir parte fracionária positiva para números negativos
                    if ($fracionaria < 0) $fracionaria *= -1;

                    $d5_msg = "<ul>
                        <li><strong>Entrada:</strong> " . h($real) . "</li>
                        <li><strong>Parte inteira:</strong> {$parte_inteira}</li>
                        <li><strong>Parte fracionária:</strong> " . rtrim(rtrim(number_format($fracionaria, 10, ',', ''), '0'), ',') . "</li>
                    </ul>";
                }
            }
        ?>
        <button class="accordion">Desafio 5</button>
        <div class="panel">
            <li>Desafio 5 – Analisador de Número Real</li>
            <h5>Peça um número com casas decimais, separe a parte inteira da fracionária e exiba ambas.</h5>
            <form method="post" action="">
                <input type="hidden" name="action" value="d5">
                <label for="numero_real">Número real (ex: 12,34):</label>
                <input type="text" id="numero_real" name="numero_real" required>
                <input type="submit" value="Analisar">
                <div class="result"><?= $d5_msg ?></div>
            </form>
        </div>
    </ul>
    <script>
        var acc = document.getElementsByClassName("accordion");
        var i;

        for (i = 0; i < acc.length; i++) {
            acc[i].addEventListener("click", function() {
                this.classList.toggle("active");
                var panel = this.nextElementSibling;
                if (panel.style.display === "block") {
                    panel.style.display = "none";
                } else {
                    panel.style.display = "block";
                }
            });
        }
    </script>

</body>
</html>