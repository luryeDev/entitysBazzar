<?php 
    require 'requires/loginCheck.php';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login</title>
  <style>
    :root {
      --bg: #0d0d0d;
      --panel: #000000ff;
      --panel-2: #2a2a2a;
      --accent: #550816;
      --accent-2: #6A040F;
      --text: #e5e5e5;
      --muted: #a0a0a0;
      --ring: rgba(179, 0, 0, 0.4);
      --error: #ef4444;
    }
    * { box-sizing: border-box; }
    html, body { height: 100%; }
    body {
      margin: 0;
      display: grid;
      place-items: center;
      background: radial-gradient(1200px 800px at 10% -10%, var(--accent), transparent),
                  radial-gradient(1200px 800px at 110% 110%, var(--accent), transparent),
                  var(--bg);
      color: var(--text);
      font: 500 16px/1.5 system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Arial;
    }
    .card {
      width: min(420px, 92vw);
      background: linear-gradient(180deg, var(--panel), var(--panel-2));
      border-radius: 20px;
      padding: 28px;
      box-shadow: 0 20px 50px rgba(0,0,0,.65), inset 0 1px 0 rgba(255,255,255,.04);
      position: relative;
      overflow: hidden;
    }
    .card::before {
      content: "";
      position: absolute;
      inset: -2px;
      background: conic-gradient(from 120deg, transparent 0 40%, rgba(179,0,0,.25) 40% 60%, transparent 60% 100%);
      filter: blur(12px);
      z-index: 0;
      pointer-events: none;
    }
    .content { position: relative; z-index: 1; }
    .logo {
      display: flex; align-items: center; gap: 10px; margin-bottom: 12px;
      font-weight: 700; letter-spacing: .2px;
    }
    .logo .mark { 
      width: 36px; height: 36px; 
      display: grid; place-items: center; 
      border-radius: 10px; 
      background: linear-gradient(135deg, var(--accent), var(--accent-2)); 
      color: white; 
      font-weight: 800; 
    }
    .logo span { font-size: 1.05rem; color: var(--muted); }
    h1 { margin: 8px 0 2px; font-size: 1.35rem; }
    form { display: grid; gap: 16px; }
    .field { position: relative; }
    .field input {
      width: 100%;
      border: 1px solid rgba(255, 255, 255, 0.15);
      background: rgba(255, 255, 255, 0.03);
      backdrop-filter: blur(6px);
      color: var(--text);
      border-radius: 12px;
      padding: 18px 14px 14px;
      outline: none;
      transition: border-color .2s, box-shadow .2s, background .2s;
    }
    .field input::placeholder { color: transparent; }
    .field label {
      position: absolute; left: 12px; top: 14px;
      padding: 0 6px; border-radius: 6px;
      color: var(--muted); font-size: .95rem; pointer-events: none;
      transform-origin: left top; transition: transform .18s ease, color .2s ease, background .2s ease;
      background: transparent;
    }
    .field input:focus { border-color: var(--accent); box-shadow: 0 0 0 4px var(--ring); }
    .field input:focus + label { color: var(--accent); background: var(--panel); }
    .field input:not(:placeholder-shown) + label,
    .field input:focus + label { transform: translateY(-12px) scale(.85); }
    .helper { display: flex; align-items: center; justify-content: space-between; margin-top: -6px; }
    .helper a { color: var(--accent-2); text-decoration: none; font-size: .92rem; }
    .helper a:hover { text-decoration: underline; }
    .btn {
      appearance: none; border: none; cursor: pointer;
      padding: 14px 16px; font-weight: 700;
      background: linear-gradient(135deg, var(--accent), var(--accent-2));
      color: white; letter-spacing: .25px; transition: transform .04s ease, filter .2s ease;
    }
    .btn:hover { filter: brightness(1.15); }
    .btn:active { transform: translateY(1px); }
    .footer { margin-top: 16px; font-size: .95rem; color: var(--muted); text-align: center; }
    .footer a { color: var(--accent-2); text-decoration: none; }
    .footer a:hover { text-decoration: underline; }
  </style>
</head>
<body>
  <main class="card" role="main" aria-labelledby="title">
    <div class="content">
      <div class="logo" aria-hidden="true">
        <div class="mark">
          <img src="wall.jpeg" alt="">
        </div>
        <span>Dead by Market <br> Entity's Bazaar</span><br>
      </div>

      <h1 id="title">Acesse sua conta:</h1>

      <form action="" method="post" autocomplete="on" novalidate>
        <div class="field">
          <input id="user" name="usuario" type="text" required placeholder="Usuário" aria-required="true" />
          <label for="user">Usuário</label>
        </div>
        <div class="field">
          <input id="pass" name="senha" type="password" required placeholder="Senha" aria-required="true" />
          <label for="pass">Senha</label>
        </div>

        <?php if (!empty($erro)) : ?>
          <p style="color: var(--error); text-align:center;"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>

        <div class="helper">
          <label><input type="checkbox" name="remember" /> Lembrar-me</label>
          <a href="#">Esqueceu a senha?</a>
        </div>

        <input type="submit" name="logar" value="Logar" class="btn">
      </form>

      <p class="footer">Não tem conta? <a href="#">Criar conta</a></p>
    </div>
  </main>
</body>
</html>
