### Consulta de Saldo de Estoque / Stock Balance Inquiry

**Objetivo / Goals**: Consultar o saldo de estoque disponível com base em filtros. / Query the available stock balance based on filters.

**Endereço / Endpoint**: `https://api2.monitor360.com.br/awmaterial/v2/saldo`

**Método / Method**: `GET`

**Conteúdo a ser enviado / Payload**

| Campo / Field        | Descrição / Description                                                                   | Tipo / Type               |
| -------------------- | ----------------------------------------------------------------------------------------- | ------------------------- |
| `ambiente`           | Nome do ambiente (Obrigatório) / Environment name (Required)                              | `String`                  |
| `saldo`              | Lista com os filtros da consulta (Obrigatório) / List with query filters (Required)       | `Array<Object>`           |
| `saldo[].codItem_de`  | Filtro para código de item inicial / Filter for initial item code                         | `String`                  |
| `saldo[].codItem_ate` | Filtro para código de item final / Filter for final item code                             | `String`                  |
| `saldo[].data_de`    | Filtro para data inicial da última movimentação / Filter for initial date of last movement | `DateTime` (YYYY-MM-DD HH:MM:SS) |
| `saldo[].data_ate`    | Filtro para data final da última movimentação / Filter for final date of last movement   | `DateTime` (YYYY-MM-DD HH:MM:SS) |
| `saldo[].reg_pag`     | Registros por página (Padrão: 300) / Records per page (Default: 300)                      | `Integer`                 |
| `saldo[].pag`         | Número da página da consulta (Obrigatório) / Page number for the query (Required)         | `Integer`                 |

**EXEMPLO DE PAYLOAD / PAYLOAD EXAMPLE**
```json
{
    "ambiente": "ambiente",
    "saldo":[
        {
            "codItem_de": "",
            "codItem_ate": "ZZZZZZZ",
            "data_de": "2021-01-01 01:00:01",
            "data_ate": "2021-12-01 23:59:59",
            "reg_pag": 10,
            "pag": 1
        }
    ]
}
```

**EXEMPLO DE CHAMADA / CALL EXAMPLE**
```bash
curl --location --request GET '[https://api2.monitor360.com.br/awmaterial/v2/saldo](https://api2.monitor360.com.br/awmaterial/v2/saldo)' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--header 'Authorization: Basic XXXXXX' \
--data-raw '{
    "ambiente": "ambiente",
    "saldo":[
        {
            "codItem_de": "",
            "codItem_ate": "ZZZZZZZ",
            "data_de": "2021-01-01 01:00:01",
            "data_ate": "2021-12-01 23:59:59",
            "reg_pag": 10,
            "pag": 1
        }
    ]
}'
```

**RETORNO DA API / RESPONSE**

| Campo / Field     | Descrição / Description                          | Tipo / Type         |
| ----------------- | ------------------------------------------------ | ------------------- |
| `data`            | Data e hora do retorno / Return date and time    | `String`            |
| `statusCode`      | Código de status da requisição / Request status code | `Integer`           |
| `msg`             | Lista com os registros de saldo encontrados / List with found stock balance records | `Array<Object>`     |
| `msg[].company`   | ID da Empresa / Company ID                       | `String`            |
| `msg[].sku`       | Código do produto (SKU) / Product Code (SKU)     | `String`            |
| `msg[].barcode`   | Código de barras / Barcode                       | `String`            |
| `msg[].position`  | Posição no estoque / Position in stock           | `String`            |
| `msg[].warehouse` | Código do Depósito / Warehouse Code              | `String`            |
| `msg[].qaunt`     | Quantidade disponível / Available quantity         | `String` (Decimal)  |
| `msg[].alocation` | Quantidade alocada / Allocated quantity          | `String` (Decimal)  |
| `msg[].serie`     | Número de série / Serial number                  | `String`            |
| `msg[].lote`      | Lote do produto / Product lot/batch              | `String`            |
| `msg[].pallet`    | ID do Palete / Pallet ID                         | `String` ou `null`  |
| `msg[].lastEntry` | Data da última entrada / Last entry date         | `Date` (YYYY-MM-DD) |

> * **Status Code `200`**: Sucesso / Success
> * **Status Code `400`**: Erro no conteúdo enviado / Bad Request
> * **Status Code `500`**: Serviço indisponível / Unavailable

**EXEMPLO DE RETORNO / RESPONSE EXAMPLE**
```json
{
    "data": "2025-09-24 23:51:15",
    "statusCode": 200,
    "msg": [
        {
            "company": "156",
            "sku": "EX01968",
            "barcode": "7899101038112",
            "position": "9 22 0 26",
            "warehouse": "MOT",
            "qaunt": "2.0000",
            "alocation": "0.0000",
            "serie": "",
            "lote": "",
            "pallet": null,
            "lastEntry": "2024-06-28"
        },
        {
            "company": "156",
            "sku": "EX04413",
            "barcode": "7898179500075",
            "position": "CH1",
            "warehouse": "CH1",
            "qaunt": "1.0000",
            "alocation": "0.0000",
            "serie": "",
            "lote": "",
            "pallet": null,
            "lastEntry": "2025-08-15"
        }
    ]
}
```