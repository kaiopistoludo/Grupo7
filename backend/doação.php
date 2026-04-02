<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = htmlspecialchars($_POST['nome'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $telefone = htmlspecialchars($_POST['telefone'] ?? '');
    $brinquedo = htmlspecialchars($_POST['brinquedo'] ?? '');
    $quantidade = htmlspecialchars($_POST['quantidade'] ?? '');
    $mensagem = htmlspecialchars($_POST['mensagem'] ?? '');

    if (!$nome || !$email) {
        echo "<h3>⚠️ Preencha nome e email.</h3>";
        exit;
    }

    echo "<h2>🎁 Obrigado pela sua doação, $nome!</h2>";

    echo "<p>Recebemos as seguintes informações:</p>";

    echo "<ul>";
    echo "<li><strong>Email:</strong> $email</li>";
    echo "<li><strong>Telefone:</strong> $telefone</li>";
    echo "<li><strong>Tipo de brinquedo:</strong> $brinquedo</li>";
    echo "<li><strong>Quantidade:</strong> $quantidade</li>";
    echo "</ul>";

    if (!empty($mensagem)) {
        echo "<p><strong>Mensagem:</strong> $mensagem</p>";
    }

    // Sugestão de tipos de brinquedos
    echo "<h3>🧸 Tipos de brinquedos aceitos:</h3>";
    echo "<ul>";
    echo "<li>Bonecas</li>";
    echo "<li>Carrinhos</li>";
    echo "<li>Jogos educativos</li>";
    echo "<li>Pelúcias</li>";
    echo "<li>Brinquedos de montar</li>";
    echo "</ul>";

    echo "<p>💛 Em breve entraremos em contato!</p>";
}
?>