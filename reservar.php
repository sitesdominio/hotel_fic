<?php
$conn = new mysqli("sql103.infinityfree.com", "if0_39379961", "ffDOMThSP8", "if0_39379961_dbest");

// Mensagem padrão
$mensagem = "Desfrute da hospitalidade gaúcha no coração da Serra";

// Verifica se já tem reserva nessa data/quarto
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $quarto = $_POST['quarto'];

    $sql = "SELECT * FROM reservas WHERE quarto='$quarto'
            AND ('$checkin' < data_checkout AND '$checkout' > data_checkin)";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $mensagem = "❌ Este quarto já está reservado neste período.";
    } else {
        $stmt = $conn->prepare("INSERT INTO reservas (nome_cliente, data_checkin, data_checkout, quarto) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $_POST['nome'], $checkin, $checkout, $quarto);
        $stmt->execute();
        $mensagem = "✅ Reserva feita com sucesso!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="about.css" />
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap"
        rel="stylesheet"
    />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <title>Hotel Jacuri - Sua estadia perfeita na Serra Gaúcha</title>
</head>

<body>
    <header>
        <nav>
            <div class="logo">
                <h2><i class="fas fa-hotel"></i> Hotel Jacuri</h2>
            </div>
        </nav>
    </header>

    <main>
        <section id="home" class="hero">
            <div class="hero-background">
                <div class="hero-overlay"></div>
            </div>
            <div class="hero-content">
                <h1>Obrigado por escolher o Hotel Jacuri</h1>
                <p><?php echo $mensagem; ?></p>
                <a href="index.html" class="cta-button">Voltar</a>
            </div>
        </section>
    </main>
</body>
</html>