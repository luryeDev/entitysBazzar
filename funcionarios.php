<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cadastro de Funcionário</title>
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
      width: min(700px, 95vw);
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
    h1 { margin: 8px 0 20px; font-size: 1.6rem; text-align: center; }
    form { display: grid; gap: 18px; }
    .field { position: relative; }
    .field input, .field textarea {
      width: 100%;
      border: 1px solid rgba(255, 255, 255, 0.15);
      background: rgba(255, 255, 255, 0.03);
      backdrop-filter: blur(6px);
      color: var(--text);
      border-radius: 12px;
      padding: 18px 14px 14px;
      outline: none;
      transition: border-color .2s, box-shadow .2s, background .2s;
      resize: vertical;
      min-height: 50px;
    }
    .field input::placeholder, .field textarea::placeholder { color: transparent; }
    .field label {
      position: absolute; left: 12px; top: 14px;
      padding: 0 6px; border-radius: 6px;
      color: var(--muted); font-size: .95rem; pointer-events: none;
      transform-origin: left top; transition: transform .18s ease, color .2s ease, background .2s ease;
      background: transparent;
    }
    .field input:focus, .field textarea:focus {
      border-color: var(--accent); box-shadow: 0 0 0 4px var(--ring);
    }
    .field input:focus + label, .field textarea:focus + label {
      color: var(--accent); background: var(--panel);
    }
    .field input:not(:placeholder-shown) + label,
    .field input:focus + label,
    .field textarea:not(:placeholder-shown) + label,
    .field textarea:focus + label {
      transform: translateY(-12px) scale(.85);
    }
    .btn {
      appearance: none; border: none; cursor: pointer;
      padding: 14px 16px; font-weight: 700;
      background: linear-gradient(135deg, var(--accent), var(--accent-2));
      color: white; letter-spacing: .25px; transition: transform .04s ease, filter .2s ease;
      border-radius: 12px;
    }
    .btn:hover { filter: brightness(1.15); }
    .btn:active { transform: translateY(1px); }
    .actions { display: flex; justify-content: space-between; gap: 12px; }
    .actions input { flex: 1; }

    input[type="file"] {
      width: 100%;
      border: 1px solid rgba(255, 255, 255, 0.15);
      background: rgba(255, 255, 255, 0.03);
      backdrop-filter: blur(6px);
      color: var(--text);
      border-radius: 12px;
      padding: 14px;
      cursor: pointer;
      font-size: 0.95rem;
      transition: border-color .2s, box-shadow .2s, background .2s, color .2s;
    }
    input[type="file"]:hover { background: rgba(255,255,255,.06); border-color: var(--accent); }
    input[type="file"]:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 4px var(--ring); }
    .preview { display: flex; justify-content: center; margin-top: 10px; }
    .preview img {
      max-width: 120px;
      max-height: 120px;
      border-radius: 12px;
      border: 2px solid var(--accent);
      object-fit: cover;
      box-shadow: 0 0 10px rgba(0,0,0,.6);
      transition: transform .3s, filter .3s;
    }
    .preview img:hover { transform: scale(1.05); filter: brightness(1.15); }
    .form-label { display: block; margin-top: 6px; margin-bottom: 8px; font-weight: 500; color: var(--muted); font-size: .95rem; }
  </style>
</head>
<body>
  <main class="card">
    <div class="content">
      <h1>Cadastro de Funcionário</h1>
      <form action="#" method="POST" enctype="multipart/form-data" autocomplete="on">

        <div class="field">
          <input type="text" name="nome" required placeholder="Nome completo" />
          <label>Nome completo</label>
        </div>

        <div class="field">
          <input type="text" name="cpf" required placeholder="CPF" />
          <label>CPF</label>
        </div>

        <div class="field">
          <input type="text" name="rg" required placeholder="RG" />
          <label>RG</label>
        </div>

        <div class="field">
          <input type="text" name="celular" required placeholder="Celular" />
          <label>Celular</label>
        </div>

        <div class="field">
          <input type="email" name="email" required placeholder="Email" />
          <label>Email</label>
        </div>

        <div class="field">
          <textarea name="formacao" placeholder="Formação Acadêmica"></textarea>
          <label>Formação Acadêmica</label>
        </div>

        <div class="field">
          <textarea name="experiencia" placeholder="Experiência Profissional"></textarea>
          <label>Experiência Profissional</label>
        </div>

        <div class="field">
          <textarea name="habilidades" placeholder="Habilidades / Competências"></textarea>
          <label>Habilidades / Competências</label>
        </div>

        <div class="field">
          <input type="number" name="pretensao" placeholder="Pretensão Salarial" />
          <label>Pretensão Salarial</label>
        </div>

        <div class="field">
          <textarea name="observacoes" placeholder="Observações"></textarea>
          <label>Observações</label>
        </div>

        <div class="field">
          <label class="form-label">Foto</label>
          <input type="file" name="foto" accept="image/*" onchange="previewImage(event)" required>
          <div class="preview" id="preview"></div>
        </div>

        <div class="actions">
          <input type="submit" class="btn" value="Cadastrar">
          <input type="reset" class="btn" value="Limpar">
        </div>
      </form>
    </div>
  </main>

  <script>
    function previewImage(event){
      const preview = document.getElementById('preview');
      preview.innerHTML = '';
      const file = event.target.files[0];
      if(file){
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.onload = () => URL.revokeObjectURL(img.src);
        preview.appendChild(img);
      }
    }
  </script>
</body>
</html>

<?php
if(!empty($_POST)) {

  if (!file_exists('img/funcionario')) mkdir('img/funcionario', 0777, true);
  if (!file_exists('cadastros')) mkdir('cadastros', 0777, true);

  $foto_nome = $_FILES['foto']['name'];
  $arquivo_tmp = $_FILES['foto']['tmp_name'];
  $destino = 'img/funcionario/' . uniqid() . "-" . basename($foto_nome);
  move_uploaded_file($arquivo_tmp, $destino);

  $funcionario = array(
    $_POST['nome'], $_POST['cpf'], $_POST['rg'], $_POST['celular'], $_POST['email'],
    $_POST['formacao'], $_POST['experiencia'], $_POST['habilidades'],
    $_POST['pretensao'], $_POST['observacoes'], $destino
  );

  $conteudo = "Funcionario: " . implode(", ", $funcionario) . PHP_EOL;
  $caminho = "cadastros/funcionario.txt";
  if(file_put_contents($caminho, $conteudo, FILE_APPEND)) echo "<script>alert('Dados cadastrados com sucesso!');</script>";
  else echo "<script>alert('Erro ao cadastrar!');</script>";
}
?>
