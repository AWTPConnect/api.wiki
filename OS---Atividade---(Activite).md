# API de Ordem de Serviço (OS) / Service Order (SO) API

Este endpoint é utilizado para a criação manual de Ordens de Serviço (OS) para diversas atividades dentro do armazém, como separação, armazenagem e transferências.

---

### Criação de Ordem de Serviço / Create Service Order

**Objetivo / Goals**: Enviar uma ou mais atividades para serem criadas como Ordens de Serviço no WMS. / Send one or more activities to be created as Service Orders in the WMS.

**Endereço / Endpoint**: `https://api2.monitor360.com.br/awmaterial/v2/os`

**Método / Method**: `POST`

**Conteúdo a ser enviado / Payload**

| Campo / Field     | Descrição / Description                                                                   | Tipo / Type         |
| ----------------- | ----------------------------------------------------------------------------------------- | ------------------- |
| `ambiente`        | Nome do ambiente (Obrigatório) / Environment name (Required)                              | `String`            |
| `os`              | Lista de OS a serem criadas (Obrigatório) / List of SO to be created (Required)           | `Array<Object>`     |
| `os[].idEmp`       | ID da Empresa (Obrigatório) / Company ID (Required)                                       | `Integer`           |
| `os[].codItem`     | Código do item (SKU) (Obrigatório) / Item Code (SKU) (Required)                           | `String`            |
| `os[].qtd`         | Quantidade a ser movimentada (Obrigatório) / Quantity to be moved (Required)              | `Decimal`           |
| `os[].idAtiv`      | ID da Atividade (Obrigatório). Veja valores possíveis abaixo. / Activity ID (Required). See possible values below. | `String`            |
| `os[].idUnid`      | Unidade de Medida (UN, CX, etc) (Obrigatório) / Unit of Measurement (Required)            | `String`            |
| `os[].posOrig`     | Posição de Origem do produto / Product's Origin Position                                  | `String`            |
| `os[].posDest`     | Posição de Destino do produto / Product's Destination Position                            | `String`            |
| `os[].user`        | Usuário que está criando a OS / User creating the SO                                      | `String`            |
| `os[].depOrig`     | Depósito de Origem / Origin Warehouse                                                     | `String`            |
| `os[].depDest`     | Depósito de Destino / Destination Warehouse                                               | `String`            |
| `os[].lote`        | Lote do produto / Product lot/batch                                                       | `String`            |
| `os[].dtValidLote` | Data de Validade do Lote / Lot Expiration Date                                            | `Date` (YYYY-MM-DD) |
| `os[].serie`       | Número de série do produto / Product serial number                                        | `String`            |
| `os[].pedido`      | Número do Pedido associado / Associated Order Number                                      | `String`            |
| `os[].etiqueta`    | Código de barras da etiqueta/volume / Label/package barcode                               | `String`            |
| `os[].barcode`     | Código de barras do produto / Product barcode                                             | `String` ou `null`  |
| **Campos Adicionais (Opcional) / Additional Fields (Optional)** | | |
| `os[].diamExt`     | Diâmetro Externo / External Diameter                                                      | `String` (Decimal)  |
| `os[].espessura`   | Espessura / Thickness                                                                     | `String` (Decimal)  |
| `os[].comprimento` | Comprimento / Length                                                                      | `String` (Decimal)  |
| `os[].matPrima`    | Matéria-Prima / Raw Material                                                              | `String` ou `null`  |
| `os[].fabricante`  | Fabricante / Manufacturer                                                                 | `String` ou `null`  |
| `os[].sitInsp`     | Situação da Inspeção / Inspection Status                                                  | `String` ou `null`  |

**Valores para `idAtiv` / Possible values for `idAtiv`**:
> * `SEP` - **Separação** / Picking
> * `ARM` - **Armazenagem** / Putaway
> * `REP` - **Transferência** ou **Ressuprimento** / Transfer or Replenishment

**EXEMPLO DE PAYLOAD / PAYLOAD EXAMPLE**
```json
{
    "ambiente": "ambiente",
    "os": [
        {
            "idEmp": 1,
            "codItem": "157.148.5C",
            "qtd": 122.0,
            "idAtiv": "SEP",
            "idUnid": "UN",
            "posOrig": "ACA1",
            "posDest": "ACA1",
            "user": "admin",
            "depOrig": "61",
            "depDest": "61",
            "lote": "20210819",
            "dtValidLote": "2022-01-01",
            "serie": "20210819",
            "pedido": "PPP3234",
            "etiqueta": "ET1",
            "diamExt": "12.700",
            "espessura": "0.900",
            "comprimento": "6000.000"
        }
    ]
}
```

**EXEMPLO DE CHAMADA / CALL EXAMPLE**
```bash
curl --location --request POST '[https://api2.monitor360.com.br/awmaterial/v2/os](https://api2.monitor360.com.br/awmaterial/v2/os)' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--header 'Authorization: Basic XXXXXX' \
--data-raw '{
    "ambiente": "ambiente",
    "os": [
        {
            "idEmp": 1,
            "codItem": "157.148.5C",
            "qtd": 122.0,
            "idAtiv": "SEP",
            "idUnid": "UN",
            "posOrig": "ACA1",
            "posDest": "ACA1",
            "user": "admin",
            "depOrig": "61",
            "depDest": "61",
            "lote": "20210819",
            "dtValidLote": "2022-01-01",
            "serie": "20210819",
            "pedido": "PPP3234",
            "etiqueta": "ET1"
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
    "data": "2025-09-24 23:56:04",
    "statusCode": 200,
    "msg": []
}
```