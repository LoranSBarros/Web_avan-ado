<?php
require_once __DIR__.'/db.php';
$id=isset($_GET['id'])?(int)$_GET['id']:0;if($id<=0){header('Location: index.php');exit;}
$pdo=getPDO();$stmt=$pdo->prepare('SELECT * FROM produtos WHERE id = :id');$stmt->execute([':id'=>$id]);$produto=$stmt->fetch();if(!$produto){header('Location: index.php');exit;}
 $errors=[];if($_SERVER['REQUEST_METHOD']==='POST'){$nome=trim($_POST['nome']??'');$descricao=trim($_POST['descricao']??'');$preco=trim($_POST['preco']??'');if($nome==='')$errors[]='o campo nome e obrigatorio.';if($preco===''||!is_numeric($preco))$errors[]='informe um preco valido.';if(empty($errors)){$stmt=$pdo->prepare('UPDATE produtos SET nome = :nome, descricao = :descricao, preco = :preco WHERE id = :id');$stmt->execute([':nome'=>$nome,':descricao'=>$descricao,':preco'=>(float)$preco,':id'=>$id]);header('Location: index.php');exit;}}
?>



<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>editar produto</title>
    <link rel="stylesheet" href="style.css">
  </head>



  <body>
    <div class="container">

      <header>
        <h1>editar produto</h1>
        <a class="botao" href="index.php">voltar</a>
      </header>


      <?php if(!empty($errors)):?><div class="erros"><ul><?php foreach($errors as $e):?><li><?=htmlspecialchars($e)?></li><?php endforeach;?></ul></div><?php endif;?>
      <form method="post" action="edit.php?id=<?=$produto['id']?>">

        <label>nome<br><input type="text" name="nome" value="<?=htmlspecialchars($_POST['nome']??$produto['nome'])?>" required></label>
        <label>descrição<br><textarea name="descricao"><?=htmlspecialchars($_POST['descricao']??$produto['descricao'])?></textarea></label>
        <label>preço<br><input type="text" name="preco" value="<?=htmlspecialchars($_POST['preco']??number_format($produto['preco'],2,'.',''))?>" required></label>
        <button class="botao" type="submit">atualizar</button>

      </form>
      

    </div>

  </body>


</html>
