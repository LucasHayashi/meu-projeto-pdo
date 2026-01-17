# Projeto PHP Simples com PDO + MySQL

Este é um projeto **educacional e introdutório**, criado com o objetivo de demonstrar:

- Como hospedar um site PHP gratuito no **InfinityFree**
- Como criar uma conexão com **MySQL usando PDO**
- Como listar dados de uma tabela no banco de dados

O projeto foi desenvolvido para acompanhar o vídeo do YouTube abaixo 👇

🎥 **Vídeo tutorial:**  
https://youtu.be/vRE-ikckwTg

---

## 🧠 Objetivo do Projeto

Este projeto **não tem foco em produção**, frameworks ou arquitetura avançada.  
A ideia é mostrar, de forma **simples e prática**, como:

- Subir um site PHP em uma hospedagem gratuita
- Configurar um banco de dados MySQL
- Conectar ao banco usando PDO
- Exibir dados vindos do banco em uma página PHP

Ideal para **iniciantes** em PHP e hospedagem.

---

## 📁 Estrutura do Projeto

```

meu-projeto-pdo/
│
├── config/
│ └── database.php # Arquivo de conexão com o banco
│
├── index.php # Página principal que lista os dados
│
└── sql/
└── banco.sql # Script SQL para criar a tabela e dados de exemplo

```

---

## 🛢️ Banco de Dados

O projeto utiliza uma tabela simples chamada `posts`.

### Script SQL (`sql/banco.sql`)

```sql
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    conteudo TEXT NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO posts (titulo, conteudo) VALUES
('Primeiro Post', 'Este é o primeiro post do tutorial PDO.'),
('Segundo Post', 'Aqui estamos listando dados do MySQL usando PDO.');
```

> ⚠️ **Observação:**
> No InfinityFree, o banco de dados já vem criado.
> Nesse caso, basta executar apenas o `CREATE TABLE` e os `INSERTs`.

---

## 🔌 Configuração da Conexão (PDO)

Edite o arquivo `config/database.php` com os dados do seu banco no InfinityFree:

```php
$host = 'sqlXXX.infinityfree.com';
$dbname = 'epiz_XXXXXXXX_nome_do_banco';
$user = 'epiz_XXXXXXXX';
$pass = 'sua_senha_do_banco';
```

📌 Esses dados podem ser encontrados no **painel do InfinityFree** ou no **phpMyAdmin**.

---

## 📄 Licença

Este projeto é livre para estudo, testes e aprendizado.

Sinta-se à vontade para usar, modificar e compartilhar 😊
