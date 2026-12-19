# Calculadora de IMC

Aplicação web desenvolvida em **PHP e MySQL** para calcular o Índice de Massa Corporal (IMC) a partir do peso e da altura informados pelo usuário. O projeto também registra os resultados em um banco de dados e apresenta os cadastros em uma tabela atualizada a partir das informações armazenadas no servidor.

**Projeto final:** aplicação publicada e funcional em hospedagem com PHP e banco de dados.

🌐 **Acessar aplicação:** https://calculadora-imc.rf.gd/?i=2  
💻 **Repositório:** https://github.com/kayolindo58/calculadora-imc

---

## Sobre o projeto

A Calculadora de IMC foi construída para aplicar, em um projeto completo, conceitos de desenvolvimento web com PHP, integração com banco de dados relacional e organização de dados enviados por formulários.

Além de realizar o cálculo, a aplicação envia os dados ao backend, valida as informações recebidas, calcula o IMC e salva o registro no MySQL. A página principal consulta os registros armazenados e exibe os resultados em uma tabela.

O sistema utiliza processamento no servidor: quando um cadastro é enviado, o PHP executa a operação no banco de dados e, após a gravação, redireciona o usuário para a página principal, que consulta novamente os dados.

## Funcionalidades

- Formulário para informar nome, peso e altura.
- Cálculo automático do IMC com resultado arredondado para duas casas decimais.
- Conversão da altura informada em centímetros para metros antes do cálculo.
- Validação dos dados recebidos pelo backend.
- Persistência dos cadastros em banco de dados MySQL.
- Consulta e listagem dos registros armazenados.
- Exibição dos resultados com classificação visual por faixa de IMC.
- Atualização da listagem após o envio de um novo cadastro.

## Tecnologias utilizadas

| Tecnologia | Aplicação no projeto |
|---|---|
| PHP | Processamento do formulário, validações, cálculo e comunicação com o banco |
| MySQL | Armazenamento dos dados cadastrados |
| PDO | Conexão com o banco e execução de consultas parametrizadas |
| SQL | Criação da estrutura da tabela |
| HTML5 | Estrutura da interface e formulário |
| CSS3 | Estilização e apresentação responsiva |
| Git e GitHub | Versionamento e disponibilização do código |

## Como funciona

1. O usuário preenche o nome, o peso em quilogramas e a altura em centímetros.
2. O formulário envia os dados por método `POST` para `cadastrar.php`.
3. O backend verifica o método da requisição e valida os valores recebidos.
4. A altura é convertida de centímetros para metros.
5. O IMC é calculado pela fórmula:

   `IMC = peso / (altura × altura)`

6. O PHP utiliza uma instrução preparada com PDO para inserir os dados na tabela `usuarios`.
7. Após a gravação, o usuário é redirecionado para `index.php`.
8. A página principal consulta os registros no MySQL e apresenta a tabela atualizada.

## Estrutura do projeto

```text
calculadora-imc/
├── README.md
└── calculadora-imc-deploy/
    ├── index.php
    ├── cadastrar.php
    ├── conexao.php
    ├── config.example.php
    ├── schema.sql
    └── style.css
```

### Responsabilidade dos arquivos

- **index.php:** carrega os registros do banco de dados, apresenta o formulário e renderiza a tabela de resultados.
- **cadastrar.php:** recebe os dados enviados, valida as entradas, calcula o IMC e realiza a inserção no banco.
- **conexao.php:** configura e estabelece a conexão PDO com o MySQL, utilizando variáveis de ambiente ou configurações locais.
- **config.example.php:** modelo de configuração para preencher as credenciais do banco no ambiente de hospedagem.
- **schema.sql:** script SQL responsável pela criação do banco e da tabela `usuarios`.
- **style.css:** reúne os estilos visuais da aplicação.

## Banco de dados

O projeto utiliza o banco `pdoimc` e a tabela `usuarios`.

| Campo | Tipo | Descrição |
|---|---|---|
| `id` | INT, AUTO_INCREMENT | Identificador do registro e chave primária |
| `nome` | VARCHAR(100) | Nome informado no formulário |
| `alturaCM` | DECIMAL(10,2) | Altura em centímetros |
| `peso` | DECIMAL(10,2) | Peso em quilogramas |
| `IMC` | DECIMAL(10,2) | Resultado calculado |

O script de estrutura está disponível em `calculadora-imc-deploy/schema.sql`.

## Executar localmente

### 1. Requisitos

- PHP com a extensão PDO MySQL habilitada.
- MySQL ou MariaDB.
- Servidor local, como XAMPP, WAMP ou ambiente equivalente.

### 2. Clonar o repositório

```bash
git clone https://github.com/kayolindo58/calculadora-imc.git
```

### 3. Criar o banco de dados

Execute o conteúdo de `calculadora-imc-deploy/schema.sql` no MySQL ou pelo phpMyAdmin.

### 4. Configurar a conexão

Dentro de `calculadora-imc-deploy`, crie um arquivo chamado `config.php`, utilizando `config.example.php` como referência. Preencha os dados do seu ambiente:

```php
<?php
return [
    'DB_HOST' => 'localhost',
    'DB_PORT' => '3306',
    'DB_USER' => 'seu_usuario',
    'DB_PASS' => 'sua_senha',
    'DB_NAME' => 'pdoimc',
];
```

O arquivo `config.php` contém credenciais e não deve ser enviado ao repositório. Em hospedagens que oferecem variáveis de ambiente, também é possível configurar `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS` e `DB_NAME` diretamente no painel.

### 5. Iniciar o servidor

A partir da pasta do repositório, execute:

```bash
php -S localhost:8000 -t calculadora-imc-deploy
```

Acesse http://localhost:8000 no navegador.

## Boas práticas aplicadas

- Uso de **PDO** para comunicação com o banco de dados.
- Consultas preparadas para inserir os dados recebidos do formulário.
- Validação dos campos no backend, sem depender apenas das validações do HTML.
- Uso de `htmlspecialchars()` na saída de valores textuais exibidos na página.
- Configuração de charset `utf8mb4` na conexão com o banco.
- Credenciais separadas do código versionado por meio de configuração local ou variáveis de ambiente.
- Registro de detalhes técnicos de falhas de conexão no log do servidor, sem exibir a mensagem interna ao visitante.

## Observação sobre o resultado

O IMC é um indicador calculado a partir do peso e da altura. A classificação exibida no sistema tem finalidade informativa e educacional; ela não substitui avaliação, diagnóstico ou orientação de um profissional de saúde.

## Objetivo de aprendizado

Este projeto consolida conhecimentos de desenvolvimento backend com PHP, formulários HTML, validação de dados, operações SQL, integração com MySQL por PDO e publicação de uma aplicação em hospedagem com suporte a PHP.

---

Desenvolvido como projeto final de prática em desenvolvimento web.
