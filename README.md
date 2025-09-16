# 📄 Formulário de Envio de Currículos

Uma aplicação web desenvolvida em **Laravel** para o envio e armazenamento de currículos. Usuários podem preencher um formulário, enviar arquivos e receber confirmação por e-mail.

---

## Funcionalidades

-  Formulário com campos obrigatórios:
  - Nome
  - E-mail
  - Telefone
  - Cargo desejado
  - Escolaridade
  - Arquivo (PDF, DOC, DOCX)
---

##  Tecnologias

- PHP 8.x  
- Laravel 10.x  
- Bootstrap 5  
- PostgreSQL  
- PHPUnit  
- Composer  
- Laravel Mail  

---

## ⚙️ Instalação


   ```bash
    1. Clone o repositório:

        git clone https://github.com/seu-usuario/formulario_curriculo.git
        cd formulario_curriculo

    2. Instale dependências:

        composer install
    

    3. Copie o arquivo de ambiente:

        cp .env.example .env


    4. Configure o .env:

        APP_NAME="Formulário de Currículo"
        APP_URL=http://localhost

        DB_CONNECTION=pgsql
        DB_HOST=127.0.0.1
        DB_PORT=5432
        DB_DATABASE=form_curriculo
        DB_USERNAME=postgres
        DB_PASSWORD=1234
        
        MAIL_MAILER=smtp
        MAIL_HOST=smtp.gmail.com
        MAIL_PORT=587
        MAIL_USERNAME=seu-email@gmail.com
        MAIL_PASSWORD=sua-senha-de-aplicativo
        MAIL_ENCRYPTION=tls
        MAIL_FROM_ADDRESS=seu-email@gmail.com
        MAIL_FROM_NAME="Formulário de Currículo"
                
    5. Gere a chave da aplicação:

        php artisan key:generate

    6. Execute as migrations:

        php artisan migrate

```

📂 Estrutura do Projeto
```
app/
├── Http/
│   └── Controllers/
│       └── CurriculoController.php
├── Mail/
│   └── CurriculoEnviadoMail.php
├── Models/
│   └── Curriculo.php

resources/
├── views/
│   └── curriculos/
│       └── create.blade.php

tests/
├── Feature/
│   └── CurriculoTeste.php
├── Unit/
│   └── ExampleTest.php
```

# Observações
- Para mandar e-mail é so descomentar a linha 34 de CurriculosController
- A página de curriculo está na rota /curriculos
