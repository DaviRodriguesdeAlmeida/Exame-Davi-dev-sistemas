# ♻️ EcoPonto — Sistema de Gestão de Coleta Seletiva

Aplicação base desenvolvida em **Laravel 12** + **SQLite** para a avaliação prática de recuperação da disciplina de **Desenvolvimento de Sistemas Web**.

---

## Como executar o projeto localmente

Siga os passos abaixo no terminal após criar seu repositório a partir deste template e cloná-lo na sua máquina:

1. **Instale as dependências do PHP:**
```bash
   composer install

```

2. **Configure o arquivo de ambiente e gere a chave da aplicação:**
```bash
cp .env.example .env
php artisan key:generate

```

3. **Crie as tabelas e popule o banco de dados SQLite:**
```bash
php artisan migrate --seed

```

*(Caso o terminal pergunte se deseja criar o arquivo `database.sqlite`, digite `yes` ou pressione `Enter`).*
4. **Inicie o servidor local:**
```bash
php artisan serve

```

Acesse no navegador: **http://127.0.0.1:8000**

---

## Checklist de Entregas da Avaliação

* [feito] Criar repositório a partir deste template e montar quadro Kanban no **GitHub Projects**.
* [feito] Preencher a seção **Documentação da Evolução** abaixo (Requisitos, Regra de Negócio e DER).
* [feito] Criar Model, Migration e Controller para `Descarte` com relacionamento `1:N` (`PontoColeta` -> `Descarte`).
* [feito] Implementar cadastro de descartes com validação (`peso_kg > 0`), bloqueio para pontos inativos e soma total arrecadada na listagem.

---

## Documentação da Evolução 

### 1. Modelagem e Banco de Dados
- Criação da migration para a tabela `descartes` contendo a chave estrangeira `ponto_coleta_id` (`foreignId()->constrained('ponto_coletas')->onDelete('cascade')`), além dos campos `cidadao_nome` e `peso_kg`.
- Implementação do model `Descarte` com `$fillable` configurado e relacionamento `belongsTo(PontoColeta::class)`.
- Atualização do model `PontoColeta` adicionando o relacionamento `hasMany(Descarte::class)` e o cast de `ativo` para `boolean`.

### 2. Regras de Negócio e Back-end (`DescarteController`)
- Criação da rota `POST /pontos/{ponto}/descartes` utilizando *Route Model Binding* (`PontoColeta $ponto`).
- Implementação da validação de integridade dos dados: nome do cidadão obrigatório e peso numérico estritamente maior que zero (`gt:0`).
- Aplicação da regra de negócio que bloqueia o registro de descartes caso o ponto de coleta esteja inativo (`! $ponto->ativo`), retornando mensagem de erro ao usuário.
- Persistência do descarte vinculada automaticamente ao ponto selecionado via `$ponto->descartes()->create($dados)`.

### 3. Interface e Consultas (`index.blade.php` e `PontoColetaController`)
- Atualização da consulta principal com `withSum('descartes', 'peso_kg')` para calcular o peso total arrecadado por ponto sem consultas extras.
- Adição do formulário de registro de descarte na página inicial com seleção dinâmica do ponto de coleta (bloqueando pontos inativos) e exibição de mensagens de validação.
- Inclusão da coluna **Total Arrecadado (kg)** na tabela de pontos de coleta com formatação numérica.



### 1. Requisitos Funcionais (RF)

* **RF01:** *O sistema deve permitir o registro de um novo descarte vinculado a um ponto de coleta existente, informando o nome do cidadão (cidadao_nome) e o peso do resíduo em quilogramas (peso_kg).*

* **RF02:** *O sistema deve calcular e exibir na listagem principal o peso total acumulado (em kg) de todos os descartes registrados em cada ponto de coleta*

### 2. Regra de Negócio (RN)

* **RN01:** *O sistema não deve permitir o registro de descartes em pontos de coleta que estejam com o status Inativo (ativo = false), além de exigir que o ponto exista na base de dados e que o peso informado seja estritamente maior que zero (peso_kg > 0).*

### 3. Diagrama Entidade-Relacionamento (DER)

*(Atualize o diagrama abaixo incluindo a entidade `DESCARTE` e seu relacionamento com `PONTO_COLETA`)*

```mermaid
erDiagram
    PONTO_COLETA ||---[possui]---0< DESCARTE

    PONTO_COLETA {
        bigint id PK
        string nome
        string bairro
        string tipo_residuo
        boolean ativo
        timestamp created_at
        timestamp updated_at
    }

    DESCARTE {
        bigint id PK
        bigint ponto_coleta_id FK
        string cidadao_nome
        decimal peso_kg
        timestamp created_at
        timestamp updated_at
    }
```