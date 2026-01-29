<?php include('layouts/header.php'); ?>

<style>
    html, body {
        height: 100%;
        margin: 0;
        padding: 0;
        background: linear-gradient(to right, #e0f7fa, #e8f5e9);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .page-center {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100%;
    }

    .result-container {
        background-color: white;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        text-align: center;
        max-width: 600px;
        width: 100%;
    }

    .zodiac-icon {
        font-size: 50px;
        color: #4CAF50;
        margin-bottom: 15px;
    }

    h1, h2 {
        font-weight: bold;
        margin-bottom: 20px;
    }

    p {
        font-size: 16px;
    }

    .btn {
        margin-top: 20px;
    }
</style>

<div class="page-center">
    <div class="result-container">
        <div class="zodiac-icon">🔮</div>
        <h1>Seu signo é:</h1>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['data_nascimento'])) {

            $data_nascimento_str = $_POST['data_nascimento'];
            $data_nascimento = DateTime::createFromFormat('Y-m-d', $data_nascimento_str);

            if (!$data_nascimento) {
                echo "<p>Data inválida informada.</p>";
            } else {
                $signos = simplexml_load_file("signos.xml");
                $signo_encontrado = false;

                foreach ($signos->signo as $signo) {
                    $data_inicio = DateTime::createFromFormat('d/m', (string)$signo->dataInicio);
                    $data_fim = DateTime::createFromFormat('d/m', (string)$signo->dataFim);

                    $data_inicio->setDate(
                        (int)$data_nascimento->format('Y'),
                        (int)$data_inicio->format('m'),
                        (int)$data_inicio->format('d')
                    );
                    $data_fim->setDate(
                        (int)$data_nascimento->format('Y'),
                        (int)$data_fim->format('m'),
                        (int)$data_fim->format('d')
                    );

                    if ($data_inicio > $data_fim) {
                        if ($data_nascimento < $data_inicio) {
                            $data_inicio->modify('-1 year');
                        } else {
                            $data_fim->modify('+1 year');
                        }
                    }

                    if ($data_nascimento >= $data_inicio && $data_nascimento <= $data_fim) {
                        echo "<h2>{$signo->signoNome}</h2>";
                        echo "<p>{$signo->descricao}</p>";
                        $signo_encontrado = true;
                        break;
                    }
                }

                if (!$signo_encontrado) {
                    echo "<p>Não foi possível determinar seu signo. Verifique a data informada.</p>";
                }
            }

        } else {
            echo "<p>Data de nascimento não recebida.</p>";
        }
        ?>

        <a href="index.php" class="btn btn-success">Voltar</a>
    </div>
</div>

<?php include('layouts/footer.php'); ?>
