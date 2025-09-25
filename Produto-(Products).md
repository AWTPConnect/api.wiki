# API de Produtos / Products API

Este endpoint é responsável pelo cadastro e atualização de produtos no sistema.

---

### Criação ou Alteração de Produtos / Create or Update Products

**Objetivo / Goals**: Cria ou altera os dados de um ou mais produtos com base no `idItem`. / Creates or updates the data for one or more products based on the `idItem`.

**Endereço / Endpoint**: `https://api2.monitor360.com.br/awmaterial/v2/produtos`

**Método / Method**: `POST`

**Conteúdo a ser enviado / Payload**

| Campo / Field         | Descrição / Description                                                                   | Tipo / Type     |
| --------------------- | ----------------------------------------------------------------------------------------- | --------------- |
| `ambiente`            | Nome do ambiente (Obrigatório) / Environment name (Required)                              | `String`        |
| `produtos`            | Lista de produtos a serem criados/alterados (Obrigatório) / List of products to be created/updated (Required) | `Array<Object>` |
| `produtos[].idEmp`     | ID da Empresa (Obrigatório) / Company ID (Required)                                       | `Integer`       |
| `produtos[].barcode`  | Código de Barras EAN do Produto / Product EAN Barcode                                     | `String`        |
| `produtos[].idItem`    | Código do item (SKU). Usado como chave para criar ou alterar. (Obrigatório) / SKU. Used as key to create or update. (Required) | `String`        |
| `produtos[].descItem`  | Descrição do Produto (Obrigatório) / Product Description (Required)                       | `String`        |
| `produtos[].ativo`     | Informa se o produto está ativo (`true`) ou inativo (`false`) (Obrigatório) / Product status (Required) | `Boolean`       |
| `produtos[].peso`      | Peso do produto em kg / Product weight in kg                                              | `Decimal`       |
| `produtos[].altura`     | Altura do produto em metros / Product height in meters                                    | `Decimal`       |
| `produtos[].largura`    | Largura do produto em metros / Product width in meters                                    | `Decimal`       |
| `produtos[].comprimento` | Comprimento do produto em metros / Product length in meters                               | `Decimal`       |
| `produtos[].un`        | Unidade de Medida (UN, CX, etc) (Obrigatório) / Unit of Measurement (Required)            | `String`        |
| `produtos[].ncm`       | Nomenclatura Comum do Mercosul (NCM) / NCM Code                                           | `String`        |
| `produtos[].urlImg`    | URL da imagem do produto / Product image URL                                              | `String`        |

**EXEMPLO DE PAYLOAD / PAYLOAD EXAMPLE**
```json
{
    "ambiente": "ambiente",
    "produtos": [
        {
            "idEmp": 5,
            "barcode": "1234567890123",
            "idItem": "SKU 123",
            "descItem": "Desc API",
            "ativo": true,
            "peso": 2.300,
            "altura": 0.10,
            "largura": 0.25,
            "comprimento": 0.12,
            "un": "UN",
            "ncm": "12345",
            "urlImg": "https://.../imagem.jpg"
        }
    ]
}
```

**EXEMPLO DE CHAMADA / CALL EXAMPLE**
```bash
curl --location --request POST '[https://api2.monitor360.com.br/awmaterial/v2/produtos](https://api2.monitor360.com.br/awmaterial/v2/produtos)' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--header 'Authorization: Basic XXXXXX' \
--data-raw '{
    "ambiente": "ambiente",
    "produtos": [
        {
            "idEmp": 5,
            "barcode": "1234567890123",
            "idItem": "SKU 123",
            "descItem": "Desc API",
            "ativo": true,
            "peso": 2.300,
            "altura": 0.10,
            "largura": 0.25,
            "comprimento": 0.12,
            "un": "UN",
            "ncm": "12345",
            "urlImg": "https://.../imagem.jpg"
        }
    ]
}'
```

**RETORNO DA API / RESPONSE**

| Campo / Field | Descrição / Description                                                              | Tipo / Type     |
| ------------- | ------------------------------------------------------------------------------------ | --------------- |
| `data`        | Data e hora do retorno / Return date and time                                        | `String`        |
| `statusCode`  | Código de status da requisição / Request status code                                 | `Integer`       |
| `msg`         | Retorna uma lista vazia em caso de sucesso. / Returns an empty list on success.      | `Array`         |

> * **Status Code `200`**: Sucesso / Success
> * **Status Code `400`**: Erro no conteúdo enviado / Bad Request
> * **Status Code `500`**: Serviço indisponível / Unavailable

**EXEMPLO DE RETORNO / RESPONSE EXAMPLE**
```json
{
    "data": "2025-09-24 23:57:25",
    "statusCode": 200,
    "msg": []
}
```