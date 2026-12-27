# Antiorquia - Sistemas de Gestão da Igreja

A criação desse software tem como objetivo, facilitar a gestão interna da igreja. Com foco na gestão de membros, departamentos, ministérios, eventos, utilizadores e atividades financeiras, proporcionando maior organização, segurança e eficiência na administração da igreja.

> [!WARNING]
> **Status de Desenvolvimento:** Este projeto encontra-se em fase de _desenvolvimento ativo_. Marcado por constantes evoluções, a arquitetura, regras de negócio e endpoints expostos podem sofrer alterações futuras.

---

### Módulos do Sistema

| Módulo         | Descrição                                           |
| :------------- | :-------------------------------------------------- |
| Authentication | Autenticação e gestão de sessões de acesso.         |
| Users          | Gestão de utilizadores e perfis de acesso.          |
| Members        | Registo e gestão dos membros.                       |
| Departments    | Gestão dos departamentos.                           |
| Events         | Organização e gestão de eventos.                    |
| Finance        | Gestão das atividades financeiras.                  |
| Reports        | Gestão de relatórios administrativos e financeiros. |

## Perfis de acesso

O sistema prevê cinco perfis de acesso:

- **Administrador:** gestão geral do sistema.
- **Pastor:** consulta e edição de membros e eventos, de acordo com as permissões definidas.
- **Secretário:** gestão das atividades administrativas e dos registos dos membros, conforme as permissões atribuídas.
- **Tesoureiro:** gestão das atividades financeiras.
- **Líder de departamento:** gestão das atividades do respetivo departamento.

## Tecnologias utilizadas

### Backend

- PHP nativo, sem framework.
- Composer.
- API REST.
- PDO para acesso à base de dados.
- MySQL.
- Dotenv para gestão de variáveis de ambiente.

### Frontend

- HTML5.
- CSS3.
- JavaScript.

### Documentação

- OpenAPI 3.1.2.
- Swagger UI.

## Arquitetura

O projeto adota uma arquitetura baseada nos princípios de:

- **Clean Architecture:** separação de responsabilidades e independência das regras de negócio.
- **Domain-Driven Design (DDD):** organização do domínio e das regras de negócio.
- **Monólito modular:** organização por responsabilidades e módulos funcionais, mantendo uma única aplicação backend.

O frontend e o backend são organizados separadamente, comunicando através de uma API REST.

## Estrutura do projeto

O repositório está organizado da seguinte forma:

```
antiorquia/
│
├── backend/
│   ├── config/
│   ├── migrations/
│   ├── public/
│   ├── src/
│   ├── tests/
|   |-- .env
│   ├── .env.example
│   └── composer.json
│
├── frontend/
│   ├── public/
│   ├── src/
│   └── index.html
│
├── docs/
│   └── openapi/
│
└── README.md
```

## Inicialização do Backend (API)

### Requisitos de desenvolvimento

- **PHP:** ^v8.2
- **Composer:** ^v2.11

### 1. Acesse a pasta backend

```bash
cd backend
```

### 2. Instale as dependências

```bash
composer install
```

### 3. Configure as variáveis de ambiente

Renomeie o arquivo `.env.example` com o nome `.env` e preencher as configurações necessárias para o ambiente local.

### 4. Inicie o servidor local:

```bash
php -S localhost:8080 public/index.php
```

## Documentação da API

A documentação da API é feita utilizando OpenAPI 3.1.2 e Swagger UI. A documentação inclui os endpoints, parâmetros, estruturas de dados, respostas e mecanismos de autenticação.

A localização dos ficheiros de documentação será:

```

docs/
└── openapi/
└── openapi.yaml

```