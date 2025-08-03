projeto-avaliacao-hospital/
│
├── public/                  # Diretório acessível ao usuário (HTML, CSS, JS)
│   ├── css/
│   │   └── style.css        # Arquivo de estilos
│   ├── js/
│   │   └── script.js        # Arquivo de JavaScript
│   ├── index.php            # Página principal (formulário de avaliação)
│   ├── obrigado.php         # Página de agradecimento após submissão
│   └── admin.php            # Painel administrativo (dashboard)
│
├── src/                     # Diretório com lógica do sistema
│   ├── db.php               # Conexão com o banco de dados (PostgreSQL)
│   ├── perguntas.php        # Funções de gerenciamento de perguntas
│   ├── respostas.php        # Processamento das respostas do formulário
│   ├── auth.php             # Sistema de autenticação do painel
│   └── funcoes.php          # Funções auxiliares (sanitização, etc.)
│
├── sql/
│   └── setup.sql            # Script de criação do banco de dados e tabelas
│
└── config.php               # Configurações globais (credenciais do BD, etc.)
