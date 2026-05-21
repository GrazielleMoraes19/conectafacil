<?php
// Se quiser salvar contatos no banco, descomente e configure:
/*
$host = 'localhost'; $user = 'root'; $pass = ''; $dbname = 'conectafacil_db';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Tabela: contatos (id, nome, email, telefone, interesse, mensagem, criado_em)
    $stmt = $pdo->prepare("INSERT INTO contatos (nome, email, telefone, interesse, mensagem) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['nome'], $_POST['email'], $_POST['telefone'], $_POST['interesse'], $_POST['mensagem']]);
    header("Location: index.php?sucesso=1");
    exit;
} catch (PDOException $e) {
    header("Location: index.php?erro=db");
    exit;
}
*/
?>