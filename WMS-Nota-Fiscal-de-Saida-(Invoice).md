# API de Nota Fiscal de Saída / Outbound Invoice API

Este endpoint gerencia todas as operações relacionadas a Notas Fiscais de Saída, que formalizam a expedição de produtos.

| Método | O que faz / What it does |
| --- | --- |
| `POST /nfs` | Inclui a NF de saída (e o XML, opcional) / Sends the invoice (and XML) |
| `GET /nfs` | [Consulta a NF e o XML](#consulta-de-nota-fiscal-de-saída--query-outbound-invoice) por pedido, nº ERP/e-commerce, número ou chave (novo) |
| `DELETE /nfs` | Cancela a NF / Cancels the invoice |

---

### Envio de uma Nota Fiscal de Saída / Send Outbound Invoice

**Objetivo / Goals**: Incluir uma nota fiscal de Saída para associar a uma expedição. / Send an outbound invoice to be associated with a shipment.

**Endereço / Endpoint**: `https://app.awmaterial.com.br/api/v2/nfs`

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
| `nota[].idCliente`                | Código do Cliente (Obrigatório) / Client ID (Required)                                    | `Integer`         |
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
| `nota[].xmlNfe`                  | XML autorizado da NF-e (texto ou base64). Opcional; gravado no WMS e devolvido no [GET](#consulta-de-nota-fiscal-de-saída--query-outbound-invoice) / Authorized NF-e XML (raw or base64). Optional | `String` |
| **Itens da Nota / Invoice Items** | | |
| `nota[].itemNota`                | Lista de itens da nota (Obrigatório) / List of invoice items (Required)                   | `Array<Object>`   |
| `nota[].itemNota[].seq`          | Sequência do Item na Nota (Obrigatório) / Item sequence in Invoice (Required)             | `Integer`         |
| `nota[].itemNota[].idProduto`     | ID do Produto (SKU) (Obrigatório) / Product ID (SKU) (Required)                           | `String`          |
| `nota[].itemNota[].descProduto`  | Descrição do Produto (Obrigatório) / Product Description (Required)                       | `String`          |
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
curl --location --request POST 'https://app.awmaterial.com.br/api/v2/nfs' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--header 'Authorization: Basic XXXXXX' \
--data-raw '<Conteudo no Formato json>'
```

**RETORNO DA API / RESPONSE**
```json
{
    "data": "2025-09-24 23:55:00",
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

### Cancelamento de Nota Fiscal de Saída / Cancel Outbound Invoice

**Objetivo / Goals**: Cancelar uma nota fiscal de Saída que já foi enviada. / Cancel an outbound invoice that has already been sent.

**Endereço / Endpoint**: `https://app.awmaterial.com.br/api/v2/nfs`

**Método / Method**: `DELETE`

**Conteúdo a ser enviado / Payload**

| Campo / Field   | Descrição / Description                                                          | Tipo / Type     |
| --------------- | -------------------------------------------------------------------------------- | --------------- |
| `ambiente`      | Nome do ambiente do cliente (Obrigatório) / Client's environment name (Required) | `String`        |
| `nota`          | Lista contendo os filtros da nota (Obrigatório) / List of invoice filters (Required) | `Array<Object>` |
| `nota[].idEmp`  | Código da Empresa (Obrigatório) / Company ID (Required)                          | `Integer`       |
| `nota[].nrNota` | Número da Nota Fiscal (Obrigatório) / Invoice Number (Required)                  | `String`        |
| `nota[].serie`  | Série da Nota Fiscal (Obrigatório) / Invoice Series (Required)                   | `String`        |
| `nota[].idCliente`| Código do Cliente (Obrigatório) / Client ID (Required)                           | `Integer`       |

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
curl --location --request DELETE 'https://app.awmaterial.com.br/api/v2/nfs' \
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
    "data": "2025-09-24 23:55:01",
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
> **Ligação com o pedido / Link to the order.** Informe em `nota[].nrPedido` o número do pedido no WMS (`nrPedido` do POST /pedido) ou o número do ERP (até 15 caracteres). É por ele que o `GET /pedido` (consulta) e o `GET /nfs` acham a nota a partir do pedido. Mande `xmlNfe` para que o XML fique disponível na consulta.

---

### Consulta de Nota Fiscal de Saída / Query Outbound Invoice

**Objetivo / Goals**: Trazer a NF de saída gravada no WMS (cabeçalho e itens) e o XML autorizado. / Return the outbound invoice stored in the WMS (header and items) and the authorized XML.

**Endereço / Endpoint**: `https://app.awmaterial.com.br/api/v2/nfs` (homologação: `https://apphom.awmaterial.com.br/api/v2/nfs`)

**Método / Method**: `GET` (corpo JSON / JSON body) — novo em 2026-11.

**Conteúdo a ser enviado / Payload**

| Campo / Field | Descrição / Description | Tipo / Type |
| --- | --- | --- |
| `ambiente` | Nome do ambiente (Obrigatório) / Environment name | `String` |
| `consulta` | Lista de buscas (Obrigatório) / List of searches | `Array<Object>` |
| `consulta[].idEmp` | Código da Empresa (Obrigatório) / Company ID | `Integer` |
| `consulta[].idPedido` | Nº do pedido no WMS / WMS order number | `String` |
| `consulta[].nrPedidoErp` | Nº do pedido no ERP / ERP order number | `String` |
| `consulta[].nrPedidoEcom` | Nº do pedido no e-commerce/portal / E-commerce order number | `String` |
| `consulta[].nrNota` + `serie` | Número e série da NF (`serie` opcional) / Invoice number and series | `String` |
| `consulta[].chaveNfe` | Chave de 44 dígitos / 44-digit key | `String` |
| `incluirXml` | Padrão `true` / Default `true` | `Boolean` |
| `formatoXml` | `texto` (padrão: XML puro, como foi autorizado) ou `base64` / `texto` (default, raw XML) or `base64` | `String` |
| `incluirItens` | Padrão `true` / Default `true` | `Boolean` |

Em cada busca informe `idEmp` e **uma** forma de achar a nota: pelo pedido (`idPedido`, `nrPedidoErp` ou `nrPedidoEcom`), pelo número (`nrNota` + `serie`) ou pela `chaveNfe`.

**EXEMPLO DE PAYLOAD / PAYLOAD EXAMPLE**
```json
{
    "ambiente": "<ambiente>",
    "consulta": [
        { "idEmp": 1, "nrPedidoEcom": "PTL-000123" },
        { "idEmp": 1, "nrNota": "000456", "serie": "1" }
    ],
    "incluirXml": true,
    "formatoXml": "texto"
}
```

**EXEMPLO DE CHAMADA / CALL EXAMPLE**
```bash
curl --location --request GET 'https://apphom.awmaterial.com.br/api/v2/nfs' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--header 'Authorization: Basic XXXXXX' \
--data-raw '{"ambiente":"<ambiente>","consulta":[{"idEmp":1,"idPedido":"PTL-000123"}]}'
```

**RETORNO DA API / RESPONSE**

| Campo / Field | Descrição / Description |
| --- | --- |
| `msg[].busca`, `msg[].encontrado`, `msg[].msg` | O que foi buscado e se achou / what was searched and whether found |
| `msg[].notas[]` | NFs encontradas / invoices found |
| `.nrNota`, `.serie`, `.idCliente`, `.chaveNfe`, `.naturOperacao`, `.protocolo` | Identificação / identification |
| `.dataEmissao`, `.dataAutorizacao`, `.horaAutorizacao`, `.cancelada`, `.dataCancelamento`, `.dataIntegracao` | Datas / dates |
| `.valorTotal`, `.valorIpi`, `.valorIcms`, `.pesoBruto`, `.pesoLiquido`, `.qtdVolumes`, `.especieVolumes` | Valores e volumes / values and packages |
| `.idTransportadora`, `.ufDestino`, `.municipioDestino`, `.cepDestino`, `.romaneio` | Transporte / transport |
| `.nrPedido`, `.nrPedidoEcom`, `.pedidosWms` | Pedido informado na NF e pedidos do WMS que levaram a ela / order on the invoice and WMS orders that matched |
| `.itens[]` | `seq`, `codItem`, `unMedida`, `quantidade`, `vlUnit`, `vlTotal`, `vlIpi`, `vlIcms`, `naturOperacao`, `centroCusto`, `cancelado` |
| `.origemItens` | `nf_sai_item` (itens enviados pelo ERP no POST /nfs) ou `xml` (lidos do XML autorizado quando o ERP mandou só o XML; aí cada item traz também `descricao`, `ean`, `ncm`, `cfop`, `vlDesconto`, `pedidoCliente`, `infAdicional` e `lotes[]` com `lote`, `quantidade`, `fabricacao`, `validade`) |
| `.xml` | `disponivel`, `chaveNfe`, `origem` (`integracao` = veio pelo POST, `manual` = anexado na tela), `dataIntegracao`, `formato`, `conteudo` |

**EXEMPLO DE RETORNO / RESPONSE EXAMPLE**
```json
{
    "data": "2026-11-11 17:10:00",
    "statusCode": 200,
    "msg": [
        {
            "seq": 0,
            "busca": { "idEmp": 1, "idPedido": "", "nrPedidoErp": "", "nrPedidoEcom": "PTL-000123", "nrNota": "", "serie": "", "chaveNfe": "" },
            "encontrado": true,
            "msg": "",
            "notas": [
                {
                    "idEmp": 1,
                    "nrNota": "000456",
                    "serie": "1",
                    "idCliente": 1050,
                    "chaveNfe": "35261112345678000190550010000004561000004561",
                    "naturOperacao": "5102",
                    "dataEmissao": "2026-11-11",
                    "dataAutorizacao": "2026-11-11",
                    "horaAutorizacao": "16:45:10",
                    "protocolo": "135260000000000",
                    "cancelada": false,
                    "dataCancelamento": null,
                    "valorTotal": 1520.4,
                    "valorIpi": 0,
                    "valorIcms": 182.45,
                    "pesoBruto": 12.3,
                    "pesoLiquido": 11.8,
                    "qtdVolumes": 1,
                    "especieVolumes": "CAIXA",
                    "idTransportadora": 12,
                    "ufDestino": "SP",
                    "municipioDestino": "SAO PAULO",
                    "cepDestino": "01000-000",
                    "nrPedido": "PTL-000123",
                    "nrPedidoEcom": null,
                    "romaneio": null,
                    "dataIntegracao": "2026-11-11 16:50:02",
                    "pedidosWms": ["PTL-000123"],
                    "itens": [
                        { "seq": 1, "codItem": "PRD00001", "unMedida": "UN", "quantidade": 4, "vlUnit": 130.1, "vlTotal": 520.4, "vlIpi": 0, "vlIcms": 62.45, "naturOperacao": "5102", "centroCusto": null, "cancelado": false }
                    ],
                    "xml": {
                        "disponivel": true,
                        "chaveNfe": "35261112345678000190550010000004561000004561",
                        "origem": "integracao",
                        "dataIntegracao": "2026-11-11 16:50:02",
                        "formato": "texto",
                        "conteudo": "<?xml version=\"1.0\" encoding=\"UTF-8\"?><nfeProc xmlns=\"http://www.portalfiscal.inf.br/nfe\" versao=\"4.00\">...</nfeProc>"
                    }
                }
            ]
        }
    ]
}
```

> * `formatoXml: "texto"` devolve o XML exatamente como gravado (dentro do JSON as aspas aparecem escapadas `\"`, normal em qualquer string JSON). Para gravar o arquivo `.xml` preservando a assinatura byte a byte, prefira `"base64"`.
> * Sem XML gravado: `"xml": { "disponivel": false, "msg": "..." }`. / Without stored XML, `disponivel` is `false`.
> * Nada encontrado volta `200` com `encontrado: false`; `400` só quando nenhuma busca é válida.
