<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="cadastrar.php?escola=ifba&cidade=ilheus" method="post">
        <label for="">Nome completo</label>
        <input type="text" name="nome" id="">
        <label for="">Idade</label>
        <input type="number" name="idade" id="">
        <label for="">Curso</label>
        <select name="curso" id="">
            <option value="1">Informática</option>
            <option value="2">Segurança do Trabalho</option>
            <option value="3">Edificações</option>
        </select>
        <button>Cadastrar</button>

    </form>
    
</body>
</html>
