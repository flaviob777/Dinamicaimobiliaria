<?php
// Configuração da conexão
$dbHost = 'localhost';
$dbUsername = 'root';
$dbPassword = '';
$dbName = 'formulario_dinamica';

// Conecta ao banco
$conexao = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

// Verifica conexão
if ($conexao->connect_errno) {
    die("Erro ao conectar com o banco de dados: " . $conexao->connect_error);
}

// Processa envio do formulário
$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $email = $_POST['email'] ?? '';
    $obs = $_POST['obs'] ?? '';

    $stmt = $conexao->prepare("INSERT INTO clientes_dinamica (nome, telefone, email, obs) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nome, $telefone, $email, $obs);

    if ($stmt->execute()) {
        $mensagem = "✅ Cadastro realizado com sucesso!";
    } else {
        $mensagem = "❌ Erro: " . $stmt->error;
    }

    $stmt->close();
    $conexao->close();
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dinamica Imobiliária</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <link rel="shortcut icon" href="fivecoin.png.png" type="image/x-icon">
  <link rel="icon" href="fivecoin.png2.png" type="image/png">
  <!-- Ícones (Instagram + WhatsApp) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #0a2cff, #0d47a1, #1976d2);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      flex-direction: column;
    }

    /* CARD PRINCIPAL */
    /* ================= GLASSMORPHISM ================= */

    .container {
      background: rgba(255,255,255,0.95);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid rgba(255, 255, 255, 0.25);
      width: 100%;
      max-width: 950px;
      border-radius: 20px;
      box-shadow:
        0 25px 60px rgba(0,0,0,0.35),
        inset 0 1px 0 rgba(255,255,255,0.25);
      display: grid;
      grid-template-columns: 1fr 1fr;
      overflow: hidden;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* LADO ESQUERDO */
    .info {
      background: linear-gradient(rgba(13, 71, 161, 0.7), rgba(13, 71, 161, 0.7)),
        url('https://images.unsplash.com/photo-1560185127-6ed189bf02f4') center/cover no-repeat;
      padding: 50px 40px;
      color: #fff;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .info h1 {
      font-size: 36px;
      margin-bottom: 20px;
      line-height: 1.2;
    }

    .info p {
      font-size: 18px;
      line-height: 1.6;
    }

    /* FORMULÁRIO */
    .form-area {
      padding: 50px 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .form-area h2 {
      font-size: 28px;
      margin-bottom: 25px;
      color: #0d47a1;
      text-align: center;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 18px;
    }

    label {
      font-weight: 600;
      color: #0d47a1;
    }

    input,
    textarea {
      padding: 14px 18px;
      border-radius: 12px;
      border: 1px solid #ccc;
      font-size: 16px;
      background-color: #f9f9f9;
    }

    input:focus,
    textarea:focus {
      outline: none;
      border-color: #1976d2;
      box-shadow: 0 0 6px rgba(25, 118, 210, 0.3);
    }

    button {
      margin-top: 10px;
      padding: 15px;
      background: linear-gradient(90deg, #1976d2, #0d47a1);
      color: #fff;
      font-size: 18px;
      border: none;
      border-radius: 14px;
      cursor: pointer;
      box-shadow: 0 10px 25px rgba(0,0,0,0.3);
      transition: 0.3s;
    }

    button:hover {
      transform: translateY(-2px) scale(1.03);
    }

    /* ===== FOOTER CORRIGIDO ===== */
    /* ================= FOOTER PREMIUM ================= */

    .footer {
      width: 100%;
      background: linear-gradient(90deg, #0d47a1, #1565c0);
      padding: 14px 25px;
      margin-top: 40px;
      box-shadow: 0 -4px 15px rgba(0,0,0,0.25);
    }

    .footer-content {
      max-width: 950px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }

    .footer-left {
      display: flex;
      flex-direction: column;
      gap: 5px;
    }

    /* Instagram */
    .footer a {
      color: #fff;
      text-decoration: none;
      font-weight: 600;
      font-size: 16px;
      display: flex;
      align-items: center;
      gap: 8px;
      transition: 0.3s;
    }

    .footer a:hover {
      transform: scale(1.05);
      opacity: 0.9;
    }

    /* Logo animada */
    .logo-mcmv {
      height: 200px;
      width: auto;
      animation: pulse 2.5s infinite;
    }

    /* Copyright */
    .footer p {
      color: #fff;
      font-size: 14px;
      margin: 0;
      text-align: left;
    }

    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.08); }
      100% { transform: scale(1); }
    }

    /* ================= BOTÃO WHATSAPP ================= */

    .whatsapp-float {
      position: fixed;
      bottom: 25px;
      right: 25px;
      background: #25d366;
      color: white;
      font-size: 26px;
      width: 60px;
      height: 60px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      box-shadow: 0 6px 18px rgba(0,0,0,0.35);
      transition: 0.3s;
      z-index: 9999;
    }

    .whatsapp-float:hover {
      transform: scale(1.12);
    }

    /* RESPONSIVO */
    @media (max-width: 850px) {
      .footer-content {
        flex-direction: column;
        gap: 10px;
        text-align: center;
      }

      .footer-left {
        align-items: center;
      }

      .footer p {
        text-align: center;
      }

      .container {
        grid-template-columns: 1fr;
      }
    }

    /* ================= ANIMAÇÕES DE ENTRADA ================= */

    /* container sobe suave */
    .container {
      opacity: 0;
      transform: translateY(40px);
      animation: fadeUp 0.9s cubic-bezier(.22,1,.36,1) forwards;
    }

    /* lado esquerdo */
    .info {
      opacity: 0;
      transform: translateX(-40px);
      animation: slideLeft 1s ease forwards;
      animation-delay: 0.3s;
    }

    /* formulário */
    .form-area {
      opacity: 0;
      transform: translateX(40px);
      animation: slideRight 1s ease forwards;
      animation-delay: 0.5s;
    }

    /* KEYFRAMES */

    @keyframes fadeUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes slideLeft {
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes slideRight {
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="info">
      <h1>Sua Nova Casa Começa Aqui</h1>
      <p>
        Encontre os melhores imóveis com atendimento personalizado.<br>
        Trabalhamos em toda Águas Lindas e Região.<br>
        Imóveis 100% Financiados com parcelas de até R$599.<br>
        Preencha o formulário e entraremos em contato rapidamente.
      </p>
    </div>

    <div class="form-area">
      <h2>Clientes Dinâmica IMB</h2>

      <!-- SEU FORM ORIGINAL MANTIDO -->
      <form action="dinamica_formularios.php" method="POST">
        <label for="nome">Nome</label>
        <input type="text" id="nome" name="nome" placeholder="Digite seu nome" required />

        <label for="telefone">Telefone</label>
        <input type="tel" id="telefone" name="telefone" placeholder="(DDD) + Número" required />

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="seu@email.com" required />

        <label for="obs">Observação</label>
        <textarea id="obs" name="obs" rows="4" placeholder="Descreva o imóvel que procura"></textarea>

        <button type="submit" name="submit">Enviar Cadastro</button>
      </form>
    </div>
  </div>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="footer-content">
      <div class="footer-left">
        <a href="https://www.instagram.com/dinamicaimobiliaria1" target="_blank">
          <i class="fab fa-instagram"></i>
          @dinamicaimobiliaria1
        </a>
        <p>&copy; 2026 Dinamica Imobiliária. Todos os direitos reservados.</p>
      </div>
      <img src="minha-casa-minha-vida.png" alt="Minha Casa Minha Vida" class="logo-mcmv">
    </div>
  </footer>

  <!-- Botão WhatsApp -->
  <a href="https://wa.me/5561999999999" class="whatsapp-float" target="_blank">
    <i class="fab fa-whatsapp"></i>
  </a>
</body>

</html>
