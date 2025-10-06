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

```json
{
    "ambiente": "wms_yonic",
    "posicao": {
        "posicao_de": "",
        "posicao_ate": "ZZZZZZZZ",
        "somenteVazias": false,
        "somenteAtivas": true,
        "reg_pag": 300,
        "pag": 1
    }
}