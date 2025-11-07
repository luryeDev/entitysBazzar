<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Loja do Terror</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Fonte -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@400;700&display=swap" rel="stylesheet">

  <style>
    /* === SEU ESTILO BASE === */
    :root {
      --bg: #0d0d0d;
      --accent: #550816;
      --accent-2: #6A040F;
      --text: #e5e5e5;
      --baby-blue: #4da6ff;
    }

    body {
      margin: 0;
      background: radial-gradient(circle at top left, var(--accent), transparent 70%),
                  radial-gradient(circle at bottom right, var(--accent-2), transparent 70%),
                  var(--bg);
      background-attachment: fixed;
      background-size: cover;
      color: var(--text);
      font: 500 16px/1.5 system-ui, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, "Helvetica Neue", Arial;
    }

    h1 {
      font-family: 'Roboto Condensed', sans-serif;
      text-align: center;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 2px;
      margin: 40px 0 20px;
      color: var(--text);
    }

    /* === GRID DE PRODUTOS === */
    .card-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 25px;
      padding: 20px;
    }

    /* === CARD DE PRODUTO === */
    .product-card {
      background: #1a1a1a;
      border: 2px solid var(--accent-2);
      border-radius: 12px;
      overflow: hidden;
      transition: transform 0.3s, box-shadow 0.3s;
      max-width: 260px;
      text-align: center;
    }

    .product-card:hover {
      transform: scale(1.05);
      box-shadow: 0 0 25px rgba(255, 0, 0, 0.4);
    }

    .product-card img {
      width: 100%;
      height: 250px;
      object-fit: contain;
      background-color: #000;
    }

    .product-info {
      padding: 15px;
    }

    .product-info h2 {
      font-size: 16px;
      color: var(--text);
      margin-bottom: 5px;
    }

    .price {
      color: red;
      font-size: 18px;
      font-weight: bold;
    }

    .pix {
      color: #a0a0a0;
      font-size: 13px;
      margin-bottom: 10px;
    }

    .quantity {
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 10px;
    }

    .quantity button {
      background: transparent;
      border: 1px solid red;
      color: white;
      font-weight: bold;
      width: 28px;
      height: 28px;
      cursor: pointer;
      transition: background 0.2s;
    }

    .quantity button:hover {
      background: red;
    }

    .quantity input {
      width: 40px;
      text-align: center;
      margin: 0 5px;
      background: #111;
      border: 1px solid #333;
      color: white;
    }

    .btn-add {
      border: 2px solid red;
      background: transparent;
      color: white;
      font-weight: 700;
      padding: 8px 25px;
      cursor: pointer;
      text-transform: uppercase;
      transition: all 0.3s;
    }

    .btn-add:hover {
      background: red;
      color: white;
    }

    section {
      padding-bottom: 50px;
    }
  </style>
</head>

<body>

                             <?php include 'includes/navbar.php'; ?>

                        <?php include 'includes/login.php'; ?>

</li>
    <li class="nav-item"><a class="nav-link" href="sair.php">Carrinho</a></li>
          <li class="nav-item"><a class="nav-link" href="sair.php">Sair</a></li>    
                 

        </ul>
      </div>
    </div>
  </nav>

  <h1>Compre seus Itens de Terror Favoritos aqui!</h1>


  <!-- ======= FIGURES DEAD BY DAYLIGHT ======= -->
  <section id="figures">
    <h1>Figures de Dead by Daylight</h1>
    <div class="card-container">
      <div class="product-card">
        <img src="misc/trapperFigure.png" alt="Figure Trapper">
        <div class="product-info">
          <h2>Figure Trapper Deluxe</h2>
          <p class="price">R$ 249,90</p>
          <p class="pix">3% OFF no Pix</p>
          <div class="quantity"><button>-</button><input type="number" value="1" min="1"><button>+</button></div>
          <button class="btn-add">🛒 Adicionar</button>
        </div>
      </div>

      <div class="product-card">
        <img src="misc/huntressFigure.png" alt="Figure Huntress">
        <div class="product-info">
          <h2>Action Figure Huntress</h2>
          <p class="price">R$ 229,90</p>
          <p class="pix">3% OFF no Pix</p>
          <div class="quantity"><button>-</button><input type="number" value="1" min="1"><button>+</button></div>
          <button class="btn-add">🛒 Adicionar</button>
        </div>
      </div>

      <div class="product-card">
        <img src="misc/wraithFigure.png" alt="Figure Wraith">
        <div class="product-info">
          <h2>Figure Wraith</h2>
          <p class="price">R$ 199,90</p>
          <p class="pix">3% OFF no Pix</p>
          <div class="quantity"><button>-</button><input type="number" value="1" min="1"><button>+</button></div>
          <button class="btn-add">🛒 Adicionar</button>
        </div>
      </div>

      <div class="product-card">
        <img src="misc/spiritFigure.jpg" alt="Figure Spirit">
        <div class="product-info">
          <h2>Figure Spirit Fantasmagórica</h2>
          <p class="price">R$ 239,90</p>
          <p class="pix">3% OFF no Pix</p>
          <div class="quantity"><button>-</button><input type="number" value="1" min="1"><button>+</button></div>
          <button class="btn-add">🛒 Adicionar</button>
        </div>
      </div>
    </div>
  </section>

  <!-- ======= JOGOS ======= -->
  <section id="jogos">
    <h1>Jogos de Terror</h1>
    <div class="card-container">
      <div class="product-card">
        <img src="misc/noimnot.png" alt="No, I'm Not a Human">
        <div class="product-info">
          <h2>No, I'm Not a Human</h2>
          <p class="price">R$ 49,90</p>
          <p class="pix">3% OFF no Pix</p>
          <button class="btn-add">🛒 Adicionar</button>
        </div>
      </div>

      <div class="product-card">
        <img src="misc/fears.png" alt="Fears to Fathom">
        <div class="product-info">
          <h2>Fears to Fathom</h2>
          <p class="price">R$ 29,90</p>
          <p class="pix">3% OFF no Pix</p>
          <button class="btn-add">🛒 Adicionar</button>
        </div>
      </div>

      <div class="product-card">
        <img src="misc/bendy1.png" alt="Bendy and the Ink Machine">
        <div class="product-info">
          <h2>Bendy and the Ink Machine</h2>
          <p class="price">R$ 59,90</p>
          <p class="pix">3% OFF no Pix</p>
          <button class="btn-add">🛒 Adicionar</button>
        </div>
      </div>

      <div class="product-card">
        <img src="misc/bendy2.png" alt="Bendy and the Dark Revival">
        <div class="product-info">
          <h2>Bendy and the Dark Revival</h2>
          <p class="price">R$ 79,90</p>
          <p class="pix">3% OFF no Pix</p>
          <button class="btn-add">🛒 Adicionar</button>
        </div>
      </div>

      <div class="product-card">
        <img src="misc/cof.png" alt="Cry of Fear">
        <div class="product-info">
          <h2>Cry of Fear</h2>
          <p class="price">R$ 24,90</p>
          <p class="pix">3% OFF no Pix</p>
          <button class="btn-add">🛒 Adicionar</button>
        </div>
      </div>
    </div>
  </section>

<?php include 'includes/footer.php'?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
