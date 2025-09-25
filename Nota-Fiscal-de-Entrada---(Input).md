# API de Nota Fiscal de Entrada / Inbound Invoice API

Este endpoint gerencia todas as operações relacionadas a Notas Fiscais de Entrada, incluindo o envio, a consulta e o cancelamento.

---

### Envio de uma Nota Fiscal / Send Invoice

**Objetivo / Goals**: Incluir uma nota fiscal de Entrada para iniciar o processo de recebimento. / Send an inbound invoice to start the receiving process.

**Endereço / Endpoint**: `https://api2.monitor360.com.br/awmaterial/v2/nfe`

**Método / Method**: `POST`

**Conteúdo a ser enviado / Payload**

| Campo / Field                   | Descrição / Description                                                                   | Tipo / Type       |
| ------------------------------- | ----------------------------------------------------------------------------------------- | ----------------- |
| `ambiente`                      | Nome do ambiente do cliente (Obrigatório) / Client's environment name (Required)          | `String`          |
| `nota`                          | Lista contendo as notas fiscais (Obrigatório) / List containing the invoices (Required)     | `Array<Object>`   |
| **Cabeçalho da Nota / Invoice Header** | | |
| `nota[].idEmp`                   | Código da Empresa (Obrigatório) / Company ID (Required)                                   | `Integer`         |
| `nota[].nrNota`                  | Número da Nota Fiscal (Obrigatório) / Invoice Number (Required)                           | `String`          |
| `nota[].serie`                   | Série da Nota Fiscal (Obrigatório) / Invoice Series (Required)                            | `String`          |
| `nota[].idCliente`                | Código do Fornecedor (Obrigatório) / Provider ID (Required)                               | `Integer`         |
| `nota[].nrEmbarque`              | Número do Embarque da Nota / Boarding Number                                              | `String`          |
| `nota[].nrPedido`                | Número do Pedido de Venda (Obrigatório) / Order Number (Required)                         | `String`          |
| `nota[].daFaturamento`           | Data de Faturamento da Nota (Obrigatório) / Invoice Billing Date (Required)               | `Date` (YYYY-MM-DD) |
| `nota[].daEmissao`                | Data de Emissão da Nota (Obrigatório) / Invoice Emission Date (Required)                  | `Date` (YYYY-MM-DD) |
| `nota[].naturOperacao`           | Natureza de Operação (CFOP) (Obrigatório) / Operation Nature (CFOP) (Required)            | `String`          |
| `nota[].chaveNfe`                | Chave da Nota Fiscal Eletrônica (44 dígitos) (Obrigatório) / Invoice Key (44 digits) (Required) | `String`          |
| `nota[].daAutNfe`                | Data da autorização da Nota / Invoice Authorization Date                                  | `Date` (YYYY-MM-DD) |
| `nota[].vlTotalNf`               | Valor total da Nota (Obrigatório) / Total value Invoice (Required)                        | `Decimal`         |
| `nota[].vlIpi`                   | Valor Total de IPI (Obrigatório) / Total IPI Value (Required)                             | `Decimal`         |
| `nota[].vlIcms`                  | Valor Total de ICMS (Obrigatório) / Total ICMS Value (Required)                           | `Decimal`         |
| **Itens da Nota / Invoice Items** | | |
| `nota[].itemNota`                | Lista de itens da nota (Obrigatório) / List of invoice items (Required)                   | `Array<Object>`   |
| `nota[].itemNota[].seq`          | Sequência do Item na Nota (Obrigatório) / Item sequence in Invoice (Required)             | `Integer`         |
| `nota[].itemNota[].idProduto`     | ID do Produto (SKU) (Obrigatório) / Product ID (SKU) (Required)                           | `String`          |
| `nota[].itemNota[].descProduto`  | Descrição do Produto (Obrigatório) / Product Description (Required)                       | `String`          |
| `nota[].itemNota[].lote`         | Lote do produto / Product lot/batch                                                       | `String`          |
| `nota[].itemNota[].validadeLote` | Data de Validade do Lote / Lot Expiration Date                                            | `Date` (YYYY-MM-DD) |
| `nota[].itemNota[].serie`        | Número de série do produto / Product serial number                                        | `String`          |
| `nota[].itemNota[].unMedida`     | Unidade de Medida (UN, CX, etc) (Obrigatório) / Unit of Measurement (Required)            | `String`          |
| `nota[].itemNota[].quantidade`   | Quantidade do Item (Obrigatório) / Item Quantity (Required)                               | `Decimal`         |
| `nota[].itemNota[].vlUnit`       | Valor Unitário (Obrigatório) / Unit Value (Required)                                      | `Decimal`         |
| `nota[].itemNota[].vlTotal`      | Valor Total do item (Obrigatório) / Item Total Value (Required)                           | `Decimal`         |
| `nota[].itemNota[].vlIpi`        | Valor do IPI do item (Obrigatório) / Item IPI Value (Required)                            | `Decimal`         |
| `nota[].itemNota[].vlIcms`       | Valor do ICMS do item (Obrigatório) / Item ICMS Value (Required)                          | `Decimal`         |
| `nota[].itemNota[].naturOperacaoIt` | Natureza de Operação do Item (CFOP) (Obrigatório) / Item Operation Nature (Required)    | `String`          |
| `nota[].itemNota[].obs`          | Observação do item / Item Observation                                                     | `String`          |

**EXEMPLO DE PAYLOAD / PAYLOAD EXAMPLE**
```json
{
    "ambiente": "ambiente",
    "nota": [
        {
            "idEmp": 1,
            "nrNota": "00074",
            "serie": "002",
            "idCliente": 2,
            "nrEmbarque": 123434,
            "nrPedido": "1222200PX",
            "daFaturamento": "2021-07-01",
            "daEmissao": "2021-07-01",
            "naturOperacao": "516FP",
            "chaveNfe": "11894739284792840238409324342",
            "daAutNfe": "2021-07-01",
            "vlTotalNf": 123.22,
            "vlIpi": 123.33,
            "vlIcms": 123.33,
            "itemNota": [
                {
                    "seq": 10,
                    "idProduto": "PROD1",
                    "descProduto": "Descrição do Produto",
                    "unMedida": "UN",
                    "quantidade": 12.2,
                    "vlUnit": 12.2,
                    "vlTotal": 12.2,
                    "vlIpi": 12.2,
                    "vlIcms": 12.2,
                    "naturOperacaoIt": "516FP2",
                    "obs": "text"
                }
            ]
        }
    ]
}
```

**EXEMPLO DE CHAMADA / CALL EXAMPLE**
```bash
curl --location --request POST '[https://api2.monitor360.com.br/awmaterial/v2/nfe](https://api2.monitor360.com.br/awmaterial/v2/nfe)' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--header 'Authorization: Basic XXXXXX' \
--data-raw '<Conteudo no Formato json>'
```

**RETORNO DA API / RESPONSE**
```json
{
    "data": "2025-09-24 23:53:01",
    "statusCode": 200,
    "msg": "Gravado com Sucesso"
}
```
* `data`: Data do retorno / Return date
* `statusCode`: Semelhante ao HTTP Status Code / Like HTTP status code.
    > * `200`: Sucesso / Success
    > * `400`: Erro no conteúdo enviado / Bad Request
    > * `500`: Serviço indisponível / Unavailable
* `msg`: Descrição do resultado / Result description.

---

### Busca de Nota Fiscal de Entrada / Search Inbound Invoice

**Objetivo / Goals**: Buscar os dados de uma nota fiscal de Entrada já recebida. / Search for an inbound invoice that has already been received.

**Endereço / Endpoint**: `https://api2.monitor360.com.br/awmaterial/v2/nfe`

**Método / Method**: `GET`

**Conteúdo a ser enviado / Payload**

| Campo / Field           | Descrição / Description                                                          | Tipo / Type     |
| ----------------------- | -------------------------------------------------------------------------------- | --------------- |
| `ambiente`              | Nome do ambiente do cliente (Obrigatório) / Client's environment name (Required) | `String`        |
| `nota`                  | Lista contendo os filtros da nota (Obrigatório) / List of invoice filters (Required) | `Array<Object>` |
| `nota[].idEmp`          | Código da Empresa (Obrigatório) / Company ID (Required)                          | `Integer`       |
| `nota[].nrNota`         | Número da Nota Fiscal (Obrigatório) / Invoice Number (Required)                  | `String`        |
| `nota[].serie`          | Série da Nota Fiscal (Obrigatório) / Invoice Series (Required)                   | `String`        |
| `nota[].idFornecedor`    | Código do Fornecedor (Obrigatório) / Provider ID (Required)                      | `Integer`       |

**EXEMPLO DE PAYLOAD / PAYLOAD EXAMPLE**
```json
{
    "ambiente": "AMBIENTE",
    "nota": [
        {
            "idEmp": 1,
            "nrNota": "00072",
            "serie": "002",
            "idFornecedor": 2
        }
    ]
}
```

**EXEMPLO DE CHAMADA / CALL EXAMPLE**
```bash
curl --location --request GET '[https://api2.monitor360.com.br/awmaterial/v2/nfe](https://api2.monitor360.com.br/awmaterial/v2/nfe)' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--header 'Authorization: Basic XXXXXX' \
--data-raw '{
    "ambiente": "AMBIENTE",
    "nota": [
        {
            "idEmp": 1,
            "nrNota": "00072",
            "serie": "002",
            "idFornecedor": 2
        }
    ]
}'
```

**RETORNO DA API / RESPONSE**

O campo `msg` conterá uma lista com os itens recebidos para a nota fiscal consultada.
The `msg` field will contain a list of received items for the queried invoice.

| Campo / Field | Descrição / Description                          | Tipo / Type        |
| ------------- | ------------------------------------------------ | ------------------ |
| `codItem`     | Código do Produto (SKU) / Product Code (SKU)     | `String`           |
| `lote`        | Lote recebido / Received lot/batch               | `String` ou `null` |
| `nrSerie`     | Número de série recebido / Received serial number | `String` ou `null` |
| `daLote`      | Data de fabricação do lote / Lot manufacturing date | `Date` ou `null`   |
| `daValid`     | Data de validade do lote / Lot expiration date     | `Date` ou `null`   |
| `qtd`         | Quantidade recebida / Received quantity          | `String` (Decimal) |
| `daRec`       | Data do recebimento / Receiving date             | `Date` (YYYY-MM-DD)  |
| `hrRec`       | Hora do recebimento / Receiving time             | `String` (HH:MM:SS)  |
| `operador`    | Operador que realizou o recebimento / Operator   | `String`           |
| `daConf`      | Data da conferência / Checking date              | `Date` (YYYY-MM-DD)  |


```json
{
    "data": "2025-09-24 23:53:02",
    "statusCode": 200,
    "msg": [
        {
            "codItem": "1001",
            "lote": null,
            "nrSerie": null,
            "daLote": null,
            "daValid": null,
            "qtd": "240.00",
            "daRec": "2025-06-10",
            "hrRec": "14:14:25",
            "operador": "Operador",
            "daConf": "2025-06-11"
        }
    ]
}
```

---

### Cancelamento de Nota Fiscal / Cancel Invoice

**Objetivo / Goals**: Cancelar uma nota fiscal de Entrada que já foi enviada. / Cancel an inbound invoice that has already been sent.

**Endereço / Endpoint**: `https://api2.monitor360.com.br/awmaterial/v2/nfe`

**Método / Method**: `DELETE`

**Conteúdo a ser enviado / Payload**

| Campo / Field     | Descrição / Description                                                          | Tipo / Type     |
| ----------------- | -------------------------------------------------------------------------------- | --------------- |
| `ambiente`        | Nome do ambiente do cliente (Obrigatório) / Client's environment name (Required) | `String`        |
| `nota`            | Lista contendo os filtros da nota (Obrigatório) / List of invoice filters (Required) | `Array<Object>` |
| `nota[].idEmp`    | Código da Empresa (Obrigatório) / Company ID (Required)                          | `Integer`       |
| `nota[].nrNota`   | Número da Nota Fiscal (Obrigatório) / Invoice Number (Required)                  | `String`        |
| `nota[].serie`    | Série da Nota Fiscal (Obrigatório) / Invoice Series (Required)                   | `String`        |
| `nota[].idCliente`  | Código do Fornecedor (Obrigatório) / Provider ID (Required)                      | `Integer`       |

**EXEMPLO DE PAYLOAD / PAYLOAD EXAMPLE**
```json
{
    "ambiente": "AMBIENTE",
    "nota": [
        {
            "idEmp": 1,
            "nrNota": "00072",
            "serie": "002",
            "idCliente": 2
        }
    ]
}
```

**EXEMPLO DE CHAMADA / CALL EXAMPLE**
```bash
curl --location --request DELETE '[https://api2.monitor360.com.br/awmaterial/v2/nfe](https://api2.monitor360.com.br/awmaterial/v2/nfe)' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--header 'Authorization: Basic XXXXXX' \
--data-raw '{
    "ambiente": "AMBIENTE",
    "nota": [
        {
            "idEmp": 1,
            "nrNota": "00072",
            "serie": "002",
            "idCliente": 2
        }
    ]
}'
```

**RETORNO DA API / RESPONSE**
```json
{
    "data": "2025-09-24 23:53:03",
    "statusCode": 200,
    "msg": "Cancelado com Sucesso"
}
```
* `data`: Data do retorno / Return date
* `statusCode`: Semelhante ao HTTP Status Code / Like HTTP status code.
    > * `200`: Sucesso / Success
    > * `400`: Erro no conteúdo enviado / Bad Request
    > * `500`: Serviço indisponível / Unavailable
* `msg`: Descrição do resultado / Result description.