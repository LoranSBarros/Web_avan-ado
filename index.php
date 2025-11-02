
<?php
require_once __DIR__.'/db.php';
$pdo=getPDO();
$stmt=$pdo->query('SELECT * FROM produtos ORDER BY criado_em DESC');
$produtos=$stmt->fetchAll();
?>
<!doctype html>
<html lang="pt-BR">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>lista de produtos</title>
    <link rel="stylesheet" href="style.css">
  </head>

  <body>

    <div class="container">

      <header>
  <h1>produtos</h1>
  <a class="botao" href="create.php">novo produto</a>
      </header>

      <?php if(empty($produtos)):?>
      <p>nenhum produto cadastrado.</p>
      <?php else:?>
      <table>

        <thead>

          <tr><th>nome</th><th>descrição</th><th>preço</th><th>açōes</th></tr>

        </thead>

        <tbody>

          <?php foreach($produtos as $p):?>
          <tr>

            <td><?=htmlspecialchars($p['nome'])?></td>
            <td><?=nl2br(htmlspecialchars($p['descricao']))?></td>
            <td><?=number_format($p['preco'],2,'.','')?></td>

            <td>
              <a class="botao p" href="edit.php?id=<?=$p['id']?>">editar</a>

              <form class="inline" method="post" action="delete.php" onsubmit="return confirm('excluir este produto?');">

                <input type="hidden" name="id" value="<?=$p['id']?>">
                <button class="botao p" type="submit">excluir</button>

              </form>

            </td>
          </tr>

          <?php endforeach;?>

        </tbody>

      </table>
      <?php endif;?>

    </div>

  </body>


</html>
