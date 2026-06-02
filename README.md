🏗️ Laravel Blade Materiais Manager

Um ecossistema de administração de materiais de construção robusto e dinâmico arquitetado com Laravel, Blade e Tailwind CSS. O sistema foi concebido com foco estrito em boas práticas de design MVC, proporcionando uma experiência de uso fluida na criação, leitura, atualização e exclusão de itens (CRUD), além de uma lógica inteligente para filtragem de categorias e monitoramento avançado de estoque.

🛠️ Tecnologias Utilizadas

Backend: Laravel 11 (PHP 8.2+)
Frontend: Blade Templates & Tailwind CSS
Banco de Dados: MySQL (XAMPP)
Autenticação & UI: Componentes nativos do ecossistema Laravel Breeze

✨ Funcionalidades Principais

CRUD Completo de Materiais: Criação, listagem, edição e exclusão de insumos em tempo real.
Upload Inteligente de Imagens: Suporte a arquivos de mídia com sistema de preview dinâmico diretamente na interface.
Controle Estatístico de Estoque: Algoritmo integrado para monitoramento de quantidades com alertas visuais automatizados de "Estoque Baixo" quando o saldo for menor que 5 unidades.
Gerenciamento de Atributos Flexíveis: Suporte nativo para tratamento de campos nulos em dimensões e cores, garantindo integridade visual no layout mesmo quando atributos opcionais forem omitidos.

🚀 Guia de Instalação e Execução (Ambiente Windows)

Siga a sequência de comandos abaixo no terminal do seu computador para clonar, configurar e colocar a aplicação para rodar imediatamente.

📋 Pré-requisitos

Antes de começar, certifique-se de que tem instalado na sua máquina:
Git (Para clonar o projeto)
PHP (>= 8.2) e Composer
Node.js & NPM
XAMPP (Com MySQL ativo)

💻 Passo a Passo Sequencial no Terminal

Execute os comandos abaixo, um por um, dentro do seu terminal de preferência:

# 1. Clone o repositório para a sua máquina
git clone https://github.com/SEU-USUARIO/NOME-DO-REPOSITORIO

# 2. Acesse a pasta do projeto que foi criada
cd NOME-DO-REPOSITORIO

# 3. Instale as dependências de pacotes do PHP/Laravel
composer install

# 4. Instale as dependências do Frontend (Tailwind CSS, Vite, etc.)
npm install

# 5. Crie o arquivo de configuração do ambiente (.env)
copy .env.example .env

# 6. Gere a chave única de segurança do Laravel
php artisan key:generate

# 7. (Opcional) Liberação de permissão do Windows para scripts caso o NPM bloqueie
Set-ExecutionPolicy RemoteSigned -Scope CurrentUser

# 8. Rode as migrations para estruturar as tabelas limpas de materiais e categorias
php artisan migrate:fresh

# 9. Crie o link do Storage (Passo obrigatório para que as imagens fiquem visíveis na tela)
php artisan storage:link

# 10. Inicialize o compilador do Tailwind CSS (Deixe este terminal aberto rodando)
npm run build

# 11. Ligue o servidor local do PHP/Laravel
php artisan serve