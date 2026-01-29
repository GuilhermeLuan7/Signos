<?php include("layouts/header.php"); ?>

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

    .form-container {
        background-color: white;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .zodiac-icon {
        font-size: 50px;
        color: #4CAF50;
    }

    h1 {
        font-weight: bold;
        margin-bottom: 20px;
    }

    label {
        font-weight: 500;
    }
</style>

<div class="page-center">
    <div class="form-container">
        <div class="zodiac-icon">🔮</div>
        <h1>Quer descobrir seu Signo?</h1>

        <form id="signo-form" method="POST" action="show_zodiac_sign.php">
            <div class="mb-3">
                <label for="data_nascimento" class="form-label">Digite sua Data de Nascimento:</label> <br>
                <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" required>
            </div>
            <button type="submit" class="btn btn-success">Descobrir Signo</button>
        </form>
    </div>
</div>

<?php include('layouts/footer.php'); ?>
