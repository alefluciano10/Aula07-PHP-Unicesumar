<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recebendo dados
    $name  = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $age = (int) ($_POST['age'] ?? 0);

    // Variáveis de mensagem
    $errorMessage = '';
    $successMessage = '';

    // Validação da idade
    if ($age < 18) {
        $errorMessage = 'Desculpe, somente maiores de 18 anos podem se cadastrar';
    } else {
        $successMessage = "<h3>Dados recebidos</h3>";
        $successMessage .= "<p><strong>Name:</strong> $name</p>";
        $successMessage .= "<p><strong>Email:</strong> $email</p>";
        $successMessage .= "<p><strong>Age:</strong> $age</p>";
    }

    // Exibindo cor das mensagens
    if ($errorMessage) {
        echo "<p style='color:red;'>$errorMessage</p>";
    } else {
        echo $successMessage;
    }
}
?>
