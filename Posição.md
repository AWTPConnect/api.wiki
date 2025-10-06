# Endpoint: Consulta de Posições de Estoque (`/posicao`)

Este endpoint é utilizado para consultar as posições (endereços) de armazenamento do estoque, permitindo a aplicação de filtros para obter dados específicos, como posições ativas, vazias, e realizar paginação dos resultados.

## 1. Detalhes do Endpoint

-   **URL:** `https://api2.monitor360.com.br/awmaterial/v2/posicao`
-   **Método:** `GET`
-   **Autenticação:** `Basic Authentication` é necessária. O token deve ser enviado no cabeçalho `Authorization`.

## 2. Cabeçalhos (Headers)

| Chave | Valor | Descrição |
| :--- | :--- | :--- |
| `Content-Type` | `application/json` | Indica que o corpo da requisição está em formato JSON. |
| `Accept` | `application/json` | Informa que o cliente espera receber uma resposta em formato JSON. |
| `Authorization` | `Basic [SEU_TOKEN]` | Credenciais de autenticação (usuário e senha codificados em Base64). |

## 3. Corpo da Requisição (Request Body)

A requisição deve conter um objeto JSON com os seguintes parâmetros.

```bash
{
    "ambiente": "xxxxxxx",
    "posicao": {
        "posicao_de": "",
        "posicao_ate": "ZZZZZZZZ",
        "somenteVazias": false,
        "somenteAtivas": true,
        "reg_pag": 300,
        "pag": 1
    }
}
```

### Parâmetros do Objeto `posicao`

| Parâmetro | Tipo | Obrigatório? | Descrição | Padrão |
| :--- | :--- | :--- | :--- | :--- |
| `somenteAtivas` | Booleano | **Sim** | **Chave de controle principal.** Se `true`, busca posições ativas (`situacao = 1`). Se `false` ou ausente, a API retorna erro de JSON inválido. | `N/A` |
| `posicao_de` | String | Não | Filtra as posições a partir deste valor (inclusive). Ex: "A01". | `""` (vazio) |
| `posicao_ate` | String | Não | Filtra as posições até este valor (inclusive). Ex: "A99". | `ZZZ...` (valor alto) |
| `somenteVazias` | Booleano | Não | Se `true`, retorna apenas as posições que não têm estoque (saldo total = 0). | `false` |
| `reg_pag` | Inteiro | Não | Define a quantidade de registros a serem retornados por página. | `300` |
| `pag` | Inteiro | Não | Define o número da página a ser consultada, com base no `reg_pag`. | `1` |

## Exemplos de Uso (cURL)

### Exemplo 1: Buscar todas as posições ativas

A busca mais simples, retornando a primeira página com 300 posições ativas, com ou sem estoque.

```bash
curl --location --request GET '[https://api2.monitor360.com.br/awmaterial/v2/posicao](https://api2.monitor360.com.br/awmaterial/v2/posicao)' \
--header 'Content-Type: application/json' \
--header 'Authorization: Basic xxxxxxx' \
--data '{
    "ambiente": "xxxxxxx",
    "posicao": {
        "somenteAtivas": true
    }
}'
```

### Exemplo 2: Buscar posições ativas e vazias em um intervalo específico
Este exemplo busca as primeiras 500 posições ativas e sem estoque, dentro de um range de endereços.


```bash
curl --location --request GET '[https://api2.monitor360.com.br/awmaterial/v2/posicao](https://api2.monitor360.com.br/awmaterial/v2/posicao)' \
--header 'Content-Type: application/json' \
--header 'Authorization: Basic xxxxxx' \
--data '{
    "ambiente": "xxxxxxx",
    "posicao": {
        "posicao_de": "AA",
        "posicao_ate": "ZZZZZZZZZZZ",
        "somenteVazias": true,
        "somenteAtivas": true,
        "reg_pag": 500,
        "pag": 1
    }
}'
```

### Exemplo 3: Paginação de resultados
Para buscar a segunda página de resultados do exemplo anterior.

```bash

curl --location --request GET '[https://api2.monitor360.com.br/awmaterial/v2/posicao](https://api2.monitor360.com.br/awmaterial/v2/posicao)' \
--header 'Content-Type: application/json' \
--header 'Authorization: Basic xxxxxxxx' \
--data '{
    "ambiente": "xxxxxxxx",
    "posicao": {
        "posicao_de": "A01-01-A",
        "posicao_ate": "C25-04-D",
        "somenteVazias": true,
        "somenteAtivas": true,
        "reg_pag": 500,
        "pag": 2
    }
}'
```