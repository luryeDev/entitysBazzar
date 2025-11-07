<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="#" method="POST" enctype="multipart/form-data" autocomplete="on">
        
        <div class="field">
          <input type="text" name="nome" required placeholder="Nome" />
          <label>Nome</label>
        </div>

        <div class="field">
          <input type="text" name="cpf" required placeholder="CPF" onkeypress="return event.charCode >= 48 && event.charCode <= 57" />
          <label>CPF</label>
        </div>


        <div class="field">
          <input type="email" name="email" required placeholder="Email" />
          <label>Email</label>
        </div>

        <div class="field">
          <input type="text" name="cep" id="cep" maxlength="9" required placeholder="CEP" onblur="pesquisacep(this.value);" />
          <label>CEP</label>
        </div>

        <div class="field">
          <input type="text" name="rua" id="rua" placeholder="Rua" />
          <label>Rua</label>
        </div>

        <div class="field">
          <input type="text" name="numero" id="numero" placeholder="Número" />
          <label>Número</label>
        </div>

        <div class="field">
          <input type="text" name="bairro" id="bairro" placeholder="Bairro" />
          <label>Bairro</label>
        </div>

        <div class="field">
          <input type="text" name="cidade" id="cidade" placeholder="Cidade" />
          <label>Cidade</label>
        </div>

        <div class="field">
          <input type="text" name="estado" id="uf" placeholder="Estado" />
          <label>Estado</label>
        </div>

       <div class="field">
  <label class="form-label">Foto</label>
  <input class="form-control" name="foto" type="file" />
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