# Endpoint: Registro de Movimentação de Estoque (`/movimentacao`)

Este endpoint é utilizado para registrar novas movimentações de estoque, como entradas (`1`) e saídas (`2`) de produtos em posições de armazenamento específicas.

## 1. Detalhes do Endpoint

-   **URL:** `https://api2.monitor360.com.br/awmaterial/v2/movimentacao`
-   **Método:** `POST`
-   **Autenticação:** `Basic Authentication` é necessária.

## 2. Corpo da Requisição (Request Body)

A requisição deve conter um objeto `movimentacao` com os parâmetros da operação.

### Estrutura do JSON

```json
{
    "ambiente": "wms_yonic",
    "movimentacao": {
        "tipoOperacao": 1,
        "item": "CODIGO_DO_PRODUTO",
        "posicao": "A01-01-A",
        "quantidade": 10.5,
        "deposito": "DEP01",
        "lote": "LOTE12345",
        "volume": "SN987654",
        "observacao": "Entrada de material do fornecedor X.",
        "centroCusto": "CC-PROD"
    }
}
```

### Parâmetros do Objeto `movimentacao`

| Parâmetro | Tipo | Obrigatório? | Descrição |
| :--- | :--- | :--- | :--- |
| `tipoOperacao` | Inteiro | **Sim** | Define o tipo de movimento. **1** para Entrada, **2** para Saída. |
| `item` | String | **Sim** | Código de barras (`barcode`) ou código interno (`idItem`) do produto. |
| `posicao` | String | **Sim** | O endereço de armazenamento onde ocorrerá o movimento. |
| `quantidade` | Numérico | **Sim** | A quantidade de itens a ser movimentada. |
| `deposito` | String | **Sim** | Código do depósito/armazém. |
| `lote` | String | Não | O lote do produto (também conhecido como `pci`). |
| `volume` | String | Não | O número de série ou identificador de volume único do produto. |
| `observacao` | String | Não | Um texto livre com observações sobre o movimento. |
| `centroCusto`| String | Não | O centro de custo associado à movimentação. |


## 3. Exemplos de Uso (cURL)
Exemplo 1: Registrar uma ENTRADA de produto
Bash

curl --location --request POST '[https://api2.monitor360.com.br/awmaterial/v2/movimentacao](https://api2.monitor360.com.br/awmaterial/v2/movimentacao)' \
--header 'Content-Type: application/json' \
--header 'Authorization: Basic xxxxxx' \
--data '{
    "ambiente": "xxxxxxxx",
    "movimentacao": {
        "tipoOperacao": 1,
        "item": "789000100220",
        "posicao": "B05-02-C",
        "quantidade": 50,
        "deposito": "GERAL",
        "lote": "LT-2025-10-A",
        "observacao": "Recebimento de lote novo."
    }
}'

Exemplo 2: Registrar uma SAÍDA de produto
Bash

curl --location --request POST '[https://api2.monitor360.com.br/awmaterial/v2/movimentacao](https://api2.monitor360.com.br/awmaterial/v2/movimentacao)' \
--header 'Content-Type: application/json' \
--header 'Authorization: Basic YWRtaW46dGVzdGVu' \
--data '{
    "ambiente": "wms_yonic",
    "movimentacao": {
        "tipoOperacao": 2,
        "item": "PROD-XYZ-01",
        "posicao": "A01-01-A",
        "quantidade": 5,
        "deposito": "GERAL",
        "centroCusto": "EXP-01"
    }
}'


## 4. Respostas (Responses)
Sucesso (201 Created)
O movimento foi registrado com sucesso.

JSON
```json
[
    {
        "cod": 201,
        "seq": 1,
        "msg": "Movimentação registrada com sucesso."
    }
]
```

Erro - Parâmetro Faltando (400 Bad Request)
JSON
```json
[
    {
        "cod": 11,
        "seq": 1,
        "msg": "Parâmetro obrigatório ausente ou vazio: 'quantidade'."
    }
]
```


Erro - Item não Encontrado (404 Not Found)
JSON
```json
[
    {
        "cod": 13,
        "seq": 1,
        "msg": "Item não encontrado: PRODUTO-INEXISTENTE"
    }
]
```

Erro - Saldo Insuficiente para Saída (400 Bad Request)
JSON

```json
[
    {
        "cod": 17,
        "seq": 1,
        "msg": "Quantidade insuficiente em estoque. Saldo disponível: 2.0"
    }
]
```

Erro - Posição Inválida (400/404 Bad Request)
JSON

// Posição não existe
```json
[
    {
        "cod": 14,
        "seq": 1,
        "msg": "Posição não cadastrada: Z99-99-Z"
    }
]
```

// Posição bloqueada ou em quarentena
```json
[
    {
        "cod": 15,
        "seq": 1,
        "msg": "Posição bloqueada: D01-01-A"
    }
]
```