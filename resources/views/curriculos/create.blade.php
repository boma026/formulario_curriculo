<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Envio de Currículo</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="content">
  <div class="container">
    <div class="row align-items-stretch no-gutters contact-wrap">
      <div class="col-md-12">
        <div class="form h-100">
          <h3>Envio de Currículo</h3>

          @if ($errors->any())
          <div class="alert alert-danger">
            <ul>
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
          @endif

          @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
          @endif

          
          <form action="{{ route('curriculos.store') }}" method="POST" enctype="multipart/form-data" class="mb-5" id="contactForm" name="contactForm">
            @csrf

            <div class="row">
              <div class="col-md-6 form-group mb-3">
                <label for="nome">Nome *</label>
                <input type="text" class="form-control" name="nome" id="nome" placeholder="Seu nome" value="{{ old('nome') }}">
              </div>
              <div class="col-md-6 form-group mb-3">
                <label for="email">Email *</label>
                <input type="email" class="form-control" name="email" id="email" placeholder="Seu e-mail" value="{{ old('email') }}">
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 form-group mb-3">
                <label for="telefone">Telefone *</label>
                <input type="text" class="form-control" name="telefone" id="telefone" placeholder="Seu telefone" value="{{ old('telefone') }}">
              </div>
              <div class="col-md-6 form-group mb-3">
                <label for="cargo_desejado">Cargo Desejado *</label>
                <input type="text" class="form-control" name="cargo_desejado" id="cargo_desejado" placeholder="Cargo desejado" value="{{ old('cargo_desejado') }}">
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 form-group mb-3">
                <label for="escolaridade">Escolaridade *</label>
                <select class="custom-select" id="escolaridade" name="escolaridade">
                  <option value="">Escolha...</option>
                  <option value="Fundamental" {{ old('escolaridade') == 'Fundamental' ? 'selected' : '' }}>Fundamental</option>
                  <option value="Médio" {{ old('escolaridade') == 'Médio' ? 'selected' : '' }}>Médio</option>
                  <option value="Superior" {{ old('escolaridade') == 'Superior' ? 'selected' : '' }}>Superior</option>
                  <option value="Pós-Graduação" {{ old('escolaridade') == 'Pós-Graduação' ? 'selected' : '' }}>Pós-Graduação</option>
                </select>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 form-group mb-3">
                <label for="observacoes">Observações</label>
                <textarea class="form-control" name="observacoes" id="observacoes" cols="30" rows="4">{{ old('observacoes') }}</textarea>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 form-group mb-3">
                <label for="arquivo">Arquivo *</label>
                <input type="file" class="form-control" name="arquivo" id="arquivo">
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 form-group">
                <input type="submit" value="Enviar Currículo" class="btn btn-primary rounded-0 py-2 px-4">
              </div>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<!-- JS -->
<script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>
<script src="{{ asset('js/popper.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/jquery.validate.min.js') }}"></script>

</body>
</html>
