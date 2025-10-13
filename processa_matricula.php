<?php

$servidor = "localhost"; 
$usuario_db = "root";   
$senha_db = "";       
$nome_db = "db_matriculas"; 

$conexao = new mysqli($servidor, $usuario_db, $senha_db, $nome_db);

if ($conexao->connect_error) {
    die("Falha na conexão com o banco de dados: " . $conexao->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $esportes_selecionados = isset($_POST['sports']) && is_array($_POST['sports']) 
                           ? implode(",", $_POST['sports']) 
                           : NULL;

    $termos_aceitos = isset($_POST['terms']) ? 1 : 0;


    $sql = "INSERT INTO matriculas (
                nome_completo, data_nascimento, sexo, info_medicas,
                cep, numero_residencia, rua, cidade, estado,
                nome_responsavel, telefone, email,
                turno_estudo, esportes_selecionados, termos_aceitos
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conexao->prepare($sql);

    if ($stmt === false) {
        die("Erro na preparação da query: " . $conexao->error);
    }

    $stmt->bind_param("ssssssssssssssi",
        $_POST['nome'],         
        $_POST['date_nasc'],    
        $_POST['sexo'],         
        $_POST['info_medicas'], 
        $_POST['cep'],          
        $_POST['number'],       
        $_POST['rua'],          
        $_POST['cidade'],       
        $_POST['estado'],       
        $_POST['guardian'],     
        $_POST['phone'],        
        $_POST['email'],        
        $_POST['study-shift'],  
        $esportes_selecionados, 
        $termos_aceitos         
    );

    if ($stmt->execute()) {
        echo "<h1>Matrícula Realizada com Sucesso!</h1>";
        echo "<p>Obrigado! Os dados foram registrados em nosso sistema.</p>";
        echo "<p><a href='index.html'>Voltar ao Formulário</a></p>";
    } else {
        echo "<h1>Erro ao Matricular</h1>";
        echo "<p>Ocorreu um erro: " . $stmt->error . "</p>"; 
    }

    $stmt->close();

} else {
    header("Location: index.html");
    exit();
}

$conexao->close();
?>
