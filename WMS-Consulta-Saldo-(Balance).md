### Consulta de Saldo de Estoque / Stock Balance Inquiry

O endpoint tem dois modos / Two modes:

* **Modo simples** (`saldo`, abaixo): uma linha por posição, como sempre foi.
* **[Modo detalhado](#modo-detalhado--detailed-mode)** (`filtro`, novo em 2026-11): uma linha por SKU + depósito + lote + série + centro de custo, com validade, pallets e quantidade disponível real. É o modo para montar pedido a partir do saldo ([fluxo](WMS-Fluxo-Portal-de-Pedidos-(Order-Portal-Flow))).

---

## Modo simples / Simple mode

**Objetivo / Goals**: Consultar o saldo de estoque disponível com base em filtros. / Query the available stock balance based on filters.

**Endereço / Endpoint**: `https://app.awmaterial.com.br/api/v2/saldo`

**Método / Method**: `GET`

**Conteúdo a ser enviado / Payload**

| Campo / Field        | Descrição / Description                                                                   | Tipo / Type               |
| -------------------- | ----------------------------------------------------------------------------------------- | ------------------------- |
| `ambiente`           | Nome do ambiente (Obrigatório) / Environment name (Required)                              | `String`                  |
| `saldo`              | Lista com os filtros da consulta (Obrigatório) / List with query filters (Required)       | `Array<Object>`           |
| `saldo[].codItem_de`  | Filtro para código de item inicial / Filter for initial item code                         | `String`                  |
| `saldo[].codItem_ate` | Filtro para código de item final / Filter for final item code                             | `String`                  |
| `saldo[].data_de`    | Filtro para data inicial da última movimentação / Filter for initial date of last movement | `DateTime` (YYYY-MM-DD HH:MM:SS) |
| `saldo[].data_ate`    | Filtro para data final da última movimentação (aceito também como `date_ate`) / Filter for final date of last movement (`date_ate` also accepted) | `DateTime` (YYYY-MM-DD HH:MM:SS) |
| `saldo[].reg_pag`     | Registros por página (Padrão: 300) / Records per page (Default: 300)                      | `Integer`                 |
| `saldo[].pag`         | Número da página da consulta (Obrigatório) / Page number for the query (Required)         | `Integer`                 |
| `saldo[].listaSomenteQtd` | `true` = só posições com quantidade > 0 / only positions with quantity > 0 | `Boolean` |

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
curl --location --request GET 'https://app.awmaterial.com.br/api/v2/saldo' \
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
| `msg[].qaunt` (sic)   | Quantidade disponível / Available quantity         | `String` (Decimal)  |
| `msg[].alocation` | Quantidade alocada / Allocated quantity          | `String` (Decimal)  |
| `msg[].serie`     | Número de série / Serial number                  | `String`            |
| `msg[].lote`      | Lote do produto / Product lot/batch              | `String`            |
| `msg[].pallet`    | ID do Palete / Pallet ID                         | `String` ou `null`  |
| `msg[].lastEntry` | Data da última entrada / Last entry date         | `Date` (YYYY-MM-DD) |
| `msg[].lastUpdate` | Data e hora da última atualização da linha de saldo / Last update of the stock line | `DateTime` (YYYY-MM-DD HH:MM:SS) |
| `msg[].costCenter` | Centro de custo do saldo (`null` se não houver) / Cost center of the stock line (`null` if none) | `String` ou `null` |
| `msg[].expirationDate` | Validade do lote (`null` sem lote ou lote sem data) / Lot expiry date (`null` when no lot or no date) | `Date` (YYYY-MM-DD) ou `null` |
| `msg[].manufacturingDate` | Fabricação do lote (`null` sem lote ou lote sem data) / Lot manufacturing date (`null` when no lot or no date) | `Date` (YYYY-MM-DD) ou `null` |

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
            "lastEntry": "2024-06-28",
            "lastUpdate": "2024-06-28 14:02:11",
            "costCenter": null,
            "expirationDate": null,
            "manufacturingDate": null
        },
        {
            "company": "156",
            "sku": "PRD00015",
            "barcode": "PRD00015",
            "position": "AC2A003B01",
            "warehouse": "ARM",
            "qaunt": "1.0000",
            "alocation": "0.0000",
            "serie": "3000151B",
            "lote": "L2401",
            "pallet": 33051,
            "lastEntry": "2026-11-25",
            "lastUpdate": "2026-11-25 10:04:03",
            "costCenter": "PROJETO-A",
            "expirationDate": "2027-10-31",
            "manufacturingDate": "2025-11-03"
        }
    ]
}
```
> * O nome `qaunt` (com a grafia original) foi mantido para não quebrar integrações existentes. / The `qaunt` key keeps its original spelling for backward compatibility.
> * `costCenter`, `expirationDate` e `manufacturingDate` foram adicionados em 2026-12. O modo simples lista todo o saldo, **inclusive lotes vencidos**: confira `expirationDate` antes de montar o pedido, ou use o [modo detalhado](#modo-detalhado--detailed-mode) com `"incluirVencidos": false`. / Added in 2026-12. Simple mode lists all stock, **expired lots included**: check `expirationDate`, or use detailed mode with `"incluirVencidos": false`.

---

## Modo detalhado / Detailed mode

**Objetivo / Goals**: Saldo disponível para venda/separação por **SKU + depósito + lote + série + centro de custo**, com validade e o detalhe por pallet/posição. / Stock available for picking per **SKU + warehouse + lot + serial + cost center**, with expiry and per-pallet detail.

**Endereço / Endpoint**: `https://app.awmaterial.com.br/api/v2/saldo` (homologação: `https://apphom.awmaterial.com.br/api/v2/saldo`)

**Método / Method**: `GET` (corpo JSON / JSON body)

Só entra saldo que a liberação de pedido consegue usar: depósito ativo que não é de conferência, expedição ou avaria, e posição cadastrada fora de quarentena. / Only stock the order release can use is returned: active warehouse that is not check-out/shipping/damage, and a registered position not in quarantine.

**Conteúdo a ser enviado / Payload**

| Campo / Field | Descrição / Description | Tipo / Type |
| --- | --- | --- |
| `ambiente` | Nome do ambiente (Obrigatório) / Environment name (Required) | `String` |
| `filtro` | Objeto de filtros (Obrigatório) / Filter object (Required) | `Object` |
| `filtro.idEmp` | Código da empresa (Obrigatório). O usuário da integração precisa ter acesso a ela / Company ID (Required). The API user must have access to it | `Integer` |
| `filtro.codItem` | SKU ou lista de SKUs / SKU or list of SKUs | `String` ou `Array<String>` |
| `filtro.codDep` | Depósito(s) / Warehouse(s) | `String` ou `Array<String>` |
| `filtro.lote` | Lote(s) / Lot(s) | `String` ou `Array<String>` |
| `filtro.serie` | Série(s) / Serial(s) | `String` ou `Array<String>` |
| `filtro.idCcusto` | Centro(s) de custo — comparação sem diferenciar maiúsculas e espaço duplo / Cost center(s), case- and double-space-insensitive | `String` ou `Array<String>` |
| `filtro.pallet` | Pallet(s) (UA) / Pallet(s) | `Integer` ou `Array<Integer>` |
| `filtro.somenteDisponivel` | Padrão `true`: só linhas com estoque − alocado > 0 / Default `true`: only lines with stock − allocated > 0 | `Boolean` |
| `filtro.incluirVencidos` | Padrão `true` (vêm com `vencido: true`). `false` esconde lotes vencidos / Default `true`; `false` hides expired lots | `Boolean` |
| `filtro.incluirPallets` | Padrão `true`: inclui `pallets[]` em cada linha / Default `true`: include `pallets[]` | `Boolean` |
| `filtro.pagina` | Página (padrão 1) / Page (default 1) | `Integer` |
| `filtro.porPagina` | Linhas por página (padrão 100, máximo 500) / Rows per page (default 100, max 500) | `Integer` |

**EXEMPLO DE PAYLOAD / PAYLOAD EXAMPLE**
```json
{
    "ambiente": "<ambiente>",
    "filtro": {
        "idEmp": 1,
        "idCcusto": "PROJETO-A",
        "codItem": "PRD00001",
        "pagina": 1,
        "porPagina": 100
    }
}
```

**EXEMPLO DE CHAMADA / CALL EXAMPLE**
```bash
curl --location --request GET 'https://apphom.awmaterial.com.br/api/v2/saldo' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--header 'Authorization: Basic XXXXXX' \
--data-raw '{"ambiente":"<ambiente>","filtro":{"idEmp":1,"idCcusto":"PROJETO-A"}}'
```

**RETORNO DA API / RESPONSE**

| Campo / Field | Descrição / Description | Tipo / Type |
| --- | --- | --- |
| `msg.pagina`, `msg.porPagina`, `msg.totalRegistros`, `msg.totalPaginas` | Paginação / Paging | `Integer` |
| `msg.saldos[]` | Linhas de saldo, em ordem de SKU e validade (FEFO) / Stock lines, by SKU then expiry (FEFO) | `Array<Object>` |
| `.codItem`, `.descricao` | SKU e descrição / SKU and description | `String` |
| `.codDep` | Depósito / Warehouse | `String` |
| `.lote`, `.serie` | Lote e série (vazio = sem controle) / Lot and serial (empty = not tracked) | `String` |
| `.idCcusto`, `.descCcusto` | Centro de custo e descrição / Cost center and description | `String` |
| `.validade`, `.fabricacao` | Datas do lote (`null` se o lote não tem cadastro) / Lot dates | `Date` (YYYY-MM-DD) |
| `.diasValidade` | Dias até vencer (negativo = vencido) / Days to expiry (negative = expired) | `Integer` |
| `.vencido`, `.loteBloqueado` | Lote vencido / bloqueado no WMS (não aceito no pedido) / Expired / blocked lot (refused on orders) | `Boolean` |
| `.qtdEstoque` | Quantidade física / Physical quantity | `Decimal` |
| `.qtdAlocada` | Reservada por separações (OS) já liberadas / Reserved by released picking tasks | `Decimal` |
| `.qtdPedidosAbertos` | Em pedidos ainda não liberados com a mesma chave / In not-yet-released orders with the same key | `Decimal` |
| `.qtdDisponivel` | `qtdEstoque − qtdAlocada − qtdPedidosAbertos` (nunca negativo) / never negative | `Decimal` |
| `.primeiraEntrada`, `.ultimaEntrada` | Datas de entrada / Entry dates | `Date` |
| `.pallets[]` | `pallet`, `posicao`, `barcode`, `qtdEstoque`, `qtdAlocada`, `qtdDisponivel`, `ultimaEntrada` | `Array<Object>` |

**EXEMPLO DE RETORNO / RESPONSE EXAMPLE**
```json
{
    "data": "2026-11-11 10:15:00",
    "statusCode": 200,
    "msg": {
        "pagina": 1,
        "porPagina": 100,
        "totalRegistros": 1,
        "totalPaginas": 1,
        "saldos": [
            {
                "idEmp": 1,
                "codItem": "PRD00001",
                "descricao": "PRODUTO EXEMPLO 10MG",
                "codDep": "ARM",
                "lote": "L2401",
                "serie": "",
                "idCcusto": "PROJETO-A",
                "descCcusto": "Projeto A",
                "validade": "2027-01-31",
                "fabricacao": "2025-02-01",
                "diasValidade": 81,
                "vencido": false,
                "loteBloqueado": false,
                "qtdEstoque": 15,
                "qtdAlocada": 2,
                "qtdPedidosAbertos": 3,
                "qtdDisponivel": 10,
                "primeiraEntrada": "2026-01-10",
                "ultimaEntrada": "2026-02-01",
                "pallets": [
                    { "pallet": 40196, "posicao": "AC1B003A01", "barcode": "7890000000017", "qtdEstoque": 10, "qtdAlocada": 2, "qtdDisponivel": 8, "ultimaEntrada": "2026-01-10" },
                    { "pallet": 40197, "posicao": "AC1B003A02", "barcode": "7890000000017", "qtdEstoque": 5, "qtdAlocada": 0, "qtdDisponivel": 5, "ultimaEntrada": "2026-02-01" }
                ]
            }
        ]
    }
}
```

> * `qtdDisponivel` da linha já desconta os pedidos abertos; o `qtdDisponivel` de cada pallet desconta só o alocado. / The line `qtdDisponivel` already discounts open orders; each pallet's only discounts allocation.
> * Erros: `400` com `msg[0].cod` 51 (sem `idEmp`), 52 (usuário sem acesso à empresa), 53 (erro na consulta).
