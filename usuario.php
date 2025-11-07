<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cadastro de usuario</title>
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
      width: min(600px, 95vw);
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
  </style>
</head>
<body>
  <main class="card">
    <div class="content">
      <h1>Cadastro de Usuario</h1>
      <form action="#" method="POST" autocomplete="on">
        
        <div class="field">
          <input type="text" name="nome" required placeholder="Nome" />
          <label>Nome</label>
        </div>

         <div class="field">
          <input type="password" name="senha" required placeholder="Nome" />
          <label>Senha</label>
        </div>

        <div class="field">
          <input type="text" name="cpf" required placeholder="CPF" onkeypress="return event.charCode >= 48 && event.charCode <= 57" onblur="TestaCPF(this.value);" />
          <label>CPF</label>
        </div>


        <div class="field">
          <input type="text" name="celular" required placeholder="Celular" />
          <label>Celular</label>
        </div>


        <div class="field">
          <input type="text" name="email" required placeholder="Email" />
          <label>Nome de Usuario</label>
        </div>
        <div class="actions">
          <input type="submit" class="btn" value="Cadastrar">
          <input type="reset" class="btn" value="Limpar">
        </div>
      </form>
    </div>
  </main>

  <script>
    function limpa_formulário_cep() {
      document.getElementById('rua').value="";
      document.getElementById('bairro').value="";
      document.getElementById('cidade').value="";
      document.getElementById('uf').value="";
    }
    function meu_callback(conteudo) {
      if (!("erro" in conteudo)) {
        document.getElementById('rua').value=(conteudo.logradouro);
        document.getElementById('bairro').value=(conteudo.bairro);
        document.getElementById('cidade').value=(conteudo.localidade);
        document.getElementById('uf').value=(conteudo.uf);
      } else {
        limpa_formulário_cep();
        alert("CEP não encontrado.");
      }
    }
    function pesquisacep(valor) {
      var cep = valor.replace(/\D/g, '');
      if (cep != "") {
        var validacep = /^[0-9]{8}$/;
        if(validacep.test(cep)) {
          document.getElementById('rua').value="...";
          document.getElementById('bairro').value="...";
          document.getElementById('cidade').value="...";
          document.getElementById('uf').value="...";
          var script = document.createElement('script');
          script.src = 'https://viacep.com.br/ws/'+ cep + '/json/?callback=meu_callback';
          document.body.appendChild(script);
        } else {
          limpa_formulário_cep();
          alert("Formato de CEP inválido.");
        }
      } else {
        limpa_formulário_cep();
      }
    };
  </script>
</body>
</html>

<?php
if(!empty($_POST))
{
  $cliente = array($_POST['nome'], $_POST['cpf'], $_POST['celular'], $_POST['email'], $_POST['senha'] );

  $conteudo = "usuarios: ";
  
  for($i = 0; $i < count($cliente); $i++)
  {
    $conteudo .= $cliente[$i].", ";
  }
  $conteudo .= PHP_EOL; 

  $caminho = "cadastros/usuarios.txt"; 
  
  if(file_put_contents($caminho,$conteudo,FILE_APPEND)){
    echo"<script> alert('Dados cadastrados com sucesso');</script>";
  }
  else{
    echo"<script> alert('Erro ao cadastrar!');</script>";
  }
}
?>
