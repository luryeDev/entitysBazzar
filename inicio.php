<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DBM</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles/inicio.css">
</head>
<body>
                        <?php include 'includes/navbar.php'; ?>

                        <?php include 'includes/login.php'; ?>

</li>
          <li class="nav-item"><a class="nav-link" href="sair.php">Sair</a></li>
        </ul>
      </div>
    </div>
  </nav>

<div style="background-color: #111111;">
  <div class="row align-items-center">
    <div class="col-md-7">
      <img src="imgs/dbd.jpeg" alt="Dead by Daylight - The Walking Dead" class="img-fluid rounded">
    </div>
    <div class="col-md-5 text-light text-center">
      <h1>Dead By Daylight</h1>
      <p style="text-align: center;">
        Fuja do assassino como <strong style="color: var(--baby-blue); font-weight: bold;">Sobrevivente</strong> 
        ou cace-os como <strong style="color: red;">Assassino</strong>
      </p>
      <h1>COMEMORANDO 60M DE JOGADORES</h1>
      <button class="btn-saber">Compre o Jogo principal</button>
    </div>
  </div>
</div>

                    <?php include 'includes/iconesTerror.php' ?>
          <div>
            gostaria de comprar jogos de terror?
            ou itens de seu filme favorito?
            <a href="loja.php" target="_blank">clique aqui</a>
          </div>
                    <?php include 'includes/atualizações.php' ?>

                    <?php include 'includes/footer.php'?>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>