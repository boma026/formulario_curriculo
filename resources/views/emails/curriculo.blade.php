Novo currículo recebido:

Nome: {{ $curriculo->nome }}
Email: {{ $curriculo->email }}
Telefone: {{ $curriculo->telefone }}
Cargo Desejado: {{ $curriculo->cargo_desejado }}
Escolaridade: {{ $curriculo->escolaridade }}

Observações:
{{ $curriculo->observacoes ?? 'Nenhuma' }}

Arquivo: armazenado em {{ $curriculo->arquivo }}
Enviado de: {{ $curriculo->ip }}
Data de envio: {{ $curriculo->data_envio }}