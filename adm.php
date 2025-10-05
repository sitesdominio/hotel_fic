<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['username'])) {
    header("Location: log.html");
    exit;
}

// Conexão com o banco de dados
$conn = new mysqli("sql103.infinityfree.com", "if0_39379961", "ffDOMThSP8", "if0_39379961_dbest");
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Verificar ação solicitada
$acao = isset($_GET['acao']) ? $_GET['acao'] : 'listar';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Processamento das ações
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['acao'])) {
        switch ($_POST['acao']) {
            case 'criar':
                $nome = $_POST['nome'];
                $checkin = $_POST['checkin'];
                $checkout = $_POST['checkout'];
                $quarto = $_POST['quarto'];
                
                // Verificar se já existe reserva nesse período para o mesmo quarto
                $verifica = $conn->prepare("SELECT * FROM reservas WHERE quarto=? AND (? < data_checkout AND ? > data_checkin)");
                $verifica->bind_param("sss", $quarto, $checkin, $checkout);
                $verifica->execute();
                $verifica_result = $verifica->get_result();
                
                if ($verifica_result->num_rows > 0) {
                    $mensagem = "<p style='color:red;'>❌ Este quarto já está reservado nesse período.</p>";
                } else {
                    $stmt = $conn->prepare("INSERT INTO reservas (nome_cliente, data_checkin, data_checkout, quarto) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("ssss", $nome, $checkin, $checkout, $quarto);
                    $stmt->execute();
                    $stmt->close();
                    $mensagem = "<p style='color:green;'>✅ Reserva feita com sucesso!</p>";
                }
                $verifica->close();
                break;
                
            case 'editar':
                $id = $_POST['id'];
                $nome = $_POST['nome'];
                $checkin = $_POST['checkin'];
                $checkout = $_POST['checkout'];
                $quarto = $_POST['quarto'];
                
                // Verificar conflitos (excluindo a própria reserva)
                $verifica = $conn->prepare("SELECT * FROM reservas WHERE quarto=? AND id!=? AND (? < data_checkout AND ? > data_checkin)");
                $verifica->bind_param("siss", $quarto, $id, $checkin, $checkout);
                $verifica->execute();
                $verifica_result = $verifica->get_result();
                
                if ($verifica_result->num_rows > 0) {
                    $mensagem = "<p style='color:red;'>❌ Este quarto já está reservado nesse período.</p>";
                } else {
                    $stmt = $conn->prepare("UPDATE reservas SET nome_cliente=?, data_checkin=?, data_checkout=?, quarto=? WHERE id=?");
                    $stmt->bind_param("ssssi", $nome, $checkin, $checkout, $quarto, $id);
                    $stmt->execute();
                    $stmt->close();
                    $mensagem = "<p style='color:green;'>✅ Reserva atualizada com sucesso!</p>";
                    $acao = 'listar'; // Voltar para listagem
                }
                $verifica->close();
                break;
        }
    }
}

// Processamento da exclusão via GET
if ($acao == 'excluir' && $id > 0) {
    $stmt = $conn->prepare("DELETE FROM reservas WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $mensagem = "<p style='color:green;'>✅ Reserva excluída com sucesso!</p>";
    $acao = 'listar'; // Voltar para listagem
}

// Buscar dados para edição
if ($acao == 'editar' && $id > 0) {
    $result = $conn->query("SELECT * FROM reservas WHERE id = $id");
    $reserva_edit = $result->fetch_assoc();
    if (!$reserva_edit) {
        $mensagem = "<p style='color:red;'>❌ Reserva não encontrada!</p>";
        $acao = 'listar';
    }
}

// Busca todos os registros para listagem
if ($acao == 'listar') {
    $result = $conn->query("SELECT * FROM reservas ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Administração - Reservas do Hotel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="liste.css">
  
</head>
<body>
       <header>
        <nav>
            <div class="logo">
                <h2><i class="fas fa-hotel"></i> Hotel Jacuri</h2>
            </div>
            <ul class="nav-links">
                <li> <a href="?acao=listar"><i class="fa-regular fa-rectangle-list"></i>  Listar Reservas</a></li>
                <li><a href="?acao=criar"><i class="fa-regular fa-square-plus"></i>  Nova Reserva</a></li>
            </ul>
        </nav>
    </header>
    <br>
    <br>
    <br>
    <br>
    <br>
    <div class="navigation">
        <a href="logout.php" class="btn-smalli btn-backe" ><i class="fa-solid fa-right-from-bracket"></i>Exit</a>
    </div>

    <?php if (isset($mensagem)) echo $mensagem; ?>

    <?php if ($acao == 'listar'): ?>
        <h2><i class="fa-solid fa-list"></i> Reservas Existentes</h2>
        
        <table>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Quarto</th>
                <th>Data da Reserva</th>
                <th>Ações</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['nome_cliente']); ?></td>
                <td><?php echo date('d/m/Y', strtotime($row['data_checkin'])); ?></td>
                <td><?php echo date('d/m/Y', strtotime($row['data_checkout'])); ?></td>
                <td>Quarto <?php echo $row['quarto']; ?></td>
                <td><?php echo date('d/m/Y H:i', strtotime($row['criado_em'])); ?></td>
                <td>
                    <a href="?acao=editar&id=<?php echo $row['id']; ?>" class="btn-small btn-edit">✏️ Editar</a>
                    <a href="?acao=excluir&id=<?php echo $row['id']; ?>" class="btn-small btn-delete" 
                       onclick="return confirm('Tem certeza que deseja excluir esta reserva?')">🗑️ Excluir</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

    <?php elseif ($acao == 'criar'): ?>
        <h2><i class="fa-solid fa-plus"></i> Nova Reserva</h2>
        <form method="POST">
            <input type="hidden" name="acao" value="criar">
            
            <div class="form-group">
                <label>Nome do Cliente:</label>
                <input type="text" name="nome" required>
            </div>
            
            <div class="form-group">
                <label>Data de Check-in:</label>
                <input type="date" name="checkin" required>
            </div>
            
            <div class="form-group">
                <label>Data de Check-out:</label>
                <input type="date" name="checkout" required>
            </div>
            
            <div class="form-group">
                <label>Quarto:</label>
                <select name="quarto" required>
                    <option value="">Selecione um quarto</option>
                    <option value="101">Quarto 101 - Standard</option>
                    <option value="102">Quarto 102 - Standard</option>
                    <option value="201">Quarto 201 - Deluxe</option>
                    <option value="202">Quarto 202 - Deluxe</option>
                    <option value="301">Quarto 301 - Suíte</option>
                </select>
            </div>
            
            <button type="submit"><i class="fa-solid fa-floppy-disk"></i> Salvar Reserva</button>
            <a href="?acao=listar" class="btn-small btn-back"><i class="fa-solid fa-right-from-bracket"></i> Cancelar</a>
        </form>

    <?php elseif ($acao == 'editar' && isset($reserva_edit)): ?>
        <h2><i class="fa-solid fa-pen-to-square"></i> Editar Reserva #<?php echo $reserva_edit['id']; ?></h2>
        <form method="POST">
            <input type="hidden" name="acao" value="editar">
            <input type="hidden" name="id" value="<?php echo $reserva_edit['id']; ?>">
            
            <div class="form-group">
                <label>Nome do Cliente:</label>
                <input type="text" name="nome" value="<?php echo htmlspecialchars($reserva_edit['nome_cliente']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Data de Check-in:</label>
                <input type="date" name="checkin" value="<?php echo $reserva_edit['data_checkin']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Data de Check-out:</label>
                <input type="date" name="checkout" value="<?php echo $reserva_edit['data_checkout']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Quarto:</label>
                <select name="quarto" required>
                    <option value="">Selecione um quarto</option>
                    <option value="101" <?php echo ($reserva_edit['quarto'] == '101') ? 'selected' : ''; ?>>Quarto 101 - Standard</option>
                    <option value="102" <?php echo ($reserva_edit['quarto'] == '102') ? 'selected' : ''; ?>>Quarto 102 - Standard</option>
                    <option value="201" <?php echo ($reserva_edit['quarto'] == '201') ? 'selected' : ''; ?>>Quarto 201 - Deluxe</option>
                    <option value="202" <?php echo ($reserva_edit['quarto'] == '202') ? 'selected' : ''; ?>>Quarto 202 - Deluxe</option>
                    <option value="301" <?php echo ($reserva_edit['quarto'] == '301') ? 'selected' : ''; ?>>Quarto 301 - Suíte</option>
                </select>
            </div>
            
            <button type="submit"><i class="fa-solid fa-floppy-disk"></i> Atualizar Reserva</button>
            <a href="?acao=listar" class="btn-small btn-back"><i class="fa-solid fa-right-from-bracket"></i> Cancelar</a>
        </form>
    <?php endif; ?>

</body>
</html>

<?php $conn->close(); ?>
