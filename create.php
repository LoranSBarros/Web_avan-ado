<?php
require_once __DIR__.'/db.php';
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 $nome=trim($_POST['nome']??'');
 $descricao=trim($_POST['descricao']??'');
 $preco=trim($_POST['preco']??'');
 if($nome==='')$errors[]='o campo nome e obrigatorio.';
 if($preco===''||!is_numeric($preco))$errors[]='informe um preco valido.';
 if(empty($errors)){$pdo=getPDO();$stmt=$pdo->prepare('INSERT INTO produtos (nome, descricao, preco) VALUES (:nome, :descricao, :preco)');$stmt->execute([':nome'=>$nome,':descricao'=>$descricao,':preco'=>(float)$preco]);header('Location: index.php');exit;}
}



?>
<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>novo produto</title>
    <link rel="stylesheet" href="style.css">
  </head>


  <body>
    <div class="container">

      <header>

        <h1>novo produto</h1>
        <a class="botao" href="index.php">voltar</a>
      </header>
      
      <?php if(!empty($errors)):?>
      <div class="erros"><ul><?php foreach($errors as $e):?><li><?=htmlspecialchars($e)?></li><?php endforeach;?></ul></div>
      <?php endif;?>

      <form method="post" action="create.php">
        <label>nome<br><input type="text" name="nome" value="<?=htmlspecialchars($_POST['nome']??'')?>" required></label>
        <label>descrição<br><textarea name="descricao"><?=htmlspecialchars($_POST['descricao']??'')?></textarea></label>
        <label>preço<br><input type="text" name="preco" value="<?=htmlspecialchars($_POST['preco']??'')?>" required></label>

        <button class="botao" type="submit">salvar</button>

      </form>

    </div>
  </body>


  
</html>
