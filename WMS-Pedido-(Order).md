# API de Pedidos / Orders API

Este endpoint controla as operações de Pedido de Venda. / This endpoint controls Sales Order operations.

| Método | O que faz / What it does |
| --- | --- |
| `POST /pedido` | [Inclui o pedido](#envio-de-um-pedido--send-order) / Creates the order |
| `GET /pedido` | [Consulta](#consulta-de-pedidos--query-orders): detalhe por número, lista por período ou **situação** por nº WMS/ERP/e-commerce |
| `DELETE /pedido` | [Cancela o pedido](#cancelamento-de-pedido--cancel-order) (mesma regra do botão Cancelar do WMS) |
| `POST /separaPedido` | [Gera as OS de separação](#geração-de-ordem-de-serviço-separa-pedido--generate-picking-tasks) |

URL base: `https://app.awmaterial.com.br/api/v2/` — homologação / staging: `https://apphom.awmaterial.com.br/api/v2/`.

Montando pedido a partir do saldo? Veja o [fluxo do portal de pedidos](WMS-Fluxo-Portal-de-Pedidos-(Order-Portal-Flow)).

---

## Envio de um Pedido / Send Order

**Endereço / Endpoint**: `https://app.awmaterial.com.br/api/v2/pedido`

**Método / Method**: `POST`

**Conteúdo a ser enviado / Payload**

| Campo / Field | Descrição / Description | Tipo / Type |
| --- | --- | --- |
| `ambiente` | Nome do ambiente (Obrigatório) / Environment name (Required) | `String` |
| `pedido` | Lista de pedidos (Obrigatório) / List of orders (Required) | `Array<Object>` |
| `pedido[].idEmp` | Código da Empresa (Obrigatório) / Company ID (Required) | `Integer` |
| `pedido[].nrPedido` | Número do pedido no WMS (Obrigatório, até 40, não pode começar com `OP-`) / Order number (Required, up to 40, cannot start with `OP-`) | `String` |
| `pedido[].idCli` | Código do Cliente (Obrigatório) / Client ID (Required) | `String` |
| `pedido[].nomeCliente` | CNPJ ou CPF do cliente / Client fiscal document | `String` |
| `pedido[].codPedido` ou `nrPedidoErp` | Número do pedido no ERP / ERP order number | `String` |
| `pedido[].nrPedidoEcom` | Número do pedido no e-commerce/portal (novo) / E-commerce/portal order number (new) | `String` |
| `pedido[].canal` | Canal do pedido (ex.: `TRANSFERENCIA`) / Order channel | `String` |
| `pedido[].daPedido` | Data de emissão (padrão: hoje) / Order date (default: today) | `Date` (YYYY-MM-DD) |
| `pedido[].daEntrega` | Data de entrega / Delivery date | `Date` (YYYY-MM-DD) |
| `pedido[].qtdSku` | Quantidade de itens distintos (padrão: nº de itens) / Distinct items (default: item count) | `Integer` |
| `pedido[].qtdPc` | Quantidade total de peças / Total pieces | `Decimal` |
| `pedido[].codDepos` | Depósito do pedido (padrão: depósito de pedido da empresa) / Order warehouse (default: company's) | `String` |
| `pedido[].obs` | Observação (até 254) / Note | `String` |
| `pedido[].nrColeta` | ID da coleta / Pickup ID | `String` |
| `pedido[].tipoTrans` | Tipo de transporte / Transport type | `String` |
| `pedido[].transportador` | Nome da transportadora / Carrier name | `String` |
| `pedido[].validaEstoque` | Padrão `true`: recusa o pedido se faltar saldo / Default `true`: refuse when stock is short | `Boolean` |
| `pedido[].validaSaldoDetalhado` | Força a [validação detalhada](#validação-de-saldo--stock-validation) mesmo sem série/C.Custo/pallet / Forces detailed validation | `Boolean` |
| `pedido[].permiteLoteVencido` | Aceita lote vencido na validação detalhada / Accepts expired lots on detailed validation | `Boolean` |
| `pedido[].cliente` | Dados de endereço do cliente / Client address data | `Array<Object>` |
| `pedido[].itemPedido` | Itens do pedido (Obrigatório) / Order items (Required) | `Array<Object>` |
| `pedido[].volume` | Volumes/pacotes do pedido / Order packages | `Array<Object>` |

**Item do pedido / Order item** (`itemPedido[]`)

| Campo / Field | Descrição / Description | Tipo / Type |
| --- | --- | --- |
| `seq` | Sequência do item (padrão: próxima livre). Única por pedido / Item sequence, unique per order | `Integer` |
| `seqRec` | Sequência no sistema de origem (padrão: `seq`) / Source sequence | `Integer` |
| `nrEntrega` | Nº de entrega / Delivery number | `String` |
| `codItem` | SKU (Obrigatório) / SKU (Required) | `String` |
| `qtd` | Quantidade (Obrigatório sem `lotes`) / Quantity | `Decimal` |
| `idUn` | Unidade de medida / Unit | `String` |
| `lote` | Lote exigido (vazio = o WMS escolhe na liberação) / Required lot (empty = chosen at release) | `String` |
| `serie` | Série exigida (novo) / Required serial (new) | `String` |
| `idCcusto` (ou `centroCusto`) | Centro de custo exigido (novo) / Required cost center (new) | `String` |
| `codDep` | Depósito do item; padrão `codDepos` do pedido (novo) / Item warehouse; default order `codDepos` (new) | `String` |
| `pallet` | Pallet (UA) de onde o cliente escolheu — só validação, ver nota abaixo (novo) / Pallet chosen — validation only (new) | `Integer` |
| `qtdAlt` | Quantidade alternativa (peso) / Alternate quantity (weight) | `Decimal` |
| `obsIt` | Observação do item / Item note | `String` |
| `lotes[]` | Alternativa: várias quantidades por lote (`lote`, `quantidade`, e opcionais `serie`, `idCcusto`, `codDep`, `pallet`) / Alternative: quantities per lot | `Array<Object>` |

> **`lotes[]` grava uma linha por lote.** O 1º lote fica com o `seq` do item; os seguintes recebem `seq` novos a partir do maior `seq` do pedido, na ordem do JSON (o reenvio do mesmo JSON cai nos mesmos `seq`). Todas as linhas mantêm o `seqRec` do item, que aponta a linha de origem no ERP. Mandar um `itemPedido` por lote/série/C.Custo, cada um com `seq` próprio, também funciona. / `lotes[]` writes one line per lot: the 1st keeps the item `seq`, the others get new `seq` values after the highest `seq` in the order, in JSON order; all keep the item `seqRec`. One `itemPedido` per lot/serial/cost center (own `seq`) also works.
>
> Antes de 2026-12-02 a API gravava só o 1º lote da lista. / Before 2026-12-02 only the first lot of the list was stored.

**Cliente do pedido / Order client** (`cliente[]`)

Grava ou atualiza o cadastro do cliente (emitente) junto com o pedido. O `codigo` deve ser igual ao `idCli` do pedido. / Creates or updates the client record with the order. `codigo` must match the order `idCli`.

| Campo / Field | Descrição / Description | Tipo / Type |
| --- | --- | --- |
| `codigo` | Código do cliente, igual ao `idCli` / Client code, same as `idCli` | `Integer` ou `String` |
| `nome` | Razão social / Legal name | `String` |
| `doc` | CPF/CNPJ (pontuação é removida). No exterior: Tax ID, VAT ou passaporte / CPF/CNPJ; abroad: Tax ID, VAT or passport | `String` |
| `tipo` | `J` = Jurídica; outro ou vazio = Física / `J` = company; otherwise individual | `String` |
| `ie` | Inscrição estadual (padrão `ISENTO`; ignorada no exterior) / State registration (default `ISENTO`; ignored abroad) | `String` |
| `endereco`, `nrEnd`, `bairro`, `cidade`, `cep` | Endereço / Address | `String` |
| `estado` | UF (ex.: `SP`). `EX` = exterior / State; `EX` = abroad | `String` |
| `pais` | País em ISO-3 (ex.: `USA`, `DEU`). Fora do Brasil = exterior (novo) / Country, ISO-3; non-Brazil = abroad (new) | `String` |
| `estrangeiro` | `true` marca o cliente como do exterior (novo) / `true` flags a foreign client (new) | `Boolean` |

### Cliente no exterior / Foreign client

Novo em 2026-12-17. O cliente é tratado como **estrangeiro** quando vier `"estrangeiro": true` (aceita também `1`, `"S"`, `"SIM"`), `"estado": "EX"` ou um `pais` diferente de Brasil (`BR`, `BRA`, `BRASIL`). Segue a mesma regra do cadastro manual de Clientes/Fornecedores do WMS, que mostra o selo **Exterior**. / New on 2026-12-17. The client is **foreign** when `"estrangeiro": true`, `"estado": "EX"` or a non-Brazil `pais` is sent — the same rule as the WMS client screen ("Exterior" badge).

| Campo gravado / Stored field | Regra no exterior / Rule for foreign clients |
| --- | --- |
| UF / State | Sempre `EX` / Always `EX` |
| País / Country | Sigla enviada em `pais` (letras, até 3); sem `pais` = `EX` / `pais` as sent (letters, up to 3); none = `EX` |
| Documento / Document | Letras e números, até 20 (sem CPF/CNPJ); vazio = `codigo` do cliente / Letters and digits, up to 20; empty = client `codigo` |
| CEP / Zip code | Livre, até 12 (ex.: `SW1A 1AA`); vazio = `00000000` / Free, up to 12; empty = `00000000` |
| Número / Number | Vazio ou `0` = `S/N` / Empty or `0` = `S/N` |
| Cidade / City | Vazia = `Exterior` / Empty = `Exterior` |
| Inscrição estadual / State reg. | Não gravada / Not stored |

Cliente brasileiro (sem nenhum desses sinais) é gravado exatamente como antes. / Brazilian clients are stored exactly as before.

```json
{
    "ambiente": "<ambiente>",
    "pedido": [
        {
            "idEmp": 1,
            "nrPedido": "EXP-000123",
            "idCli": 900001,
            "nrPedidoErp": "EXP-000123",
            "daPedido": "2026-12-17",
            "daEntrega": "2026-12-22",
            "obs": "Exportacao - cliente no exterior",
            "qtdPc": 10,
            "qtdSku": 1,
            "itemPedido": [
                {
                    "seq": 1,
                    "codItem": "PRD00001",
                    "idUn": "UN",
                    "lotes": [ { "lote": "L2401", "quantidade": 10 } ]
                }
            ],
            "cliente": [
                {
                    "codigo": 900001,
                    "tipo": "J",
                    "estrangeiro": true,
                    "pais": "USA",
                    "nome": "ACME LABORATORIES INC",
                    "doc": "98-7654321",
                    "endereco": "5th Avenue",
                    "nrEnd": "350",
                    "bairro": "Manhattan, NY",
                    "cep": "10118",
                    "cidade": "New York"
                }
            ]
        }
    ]
}
```

### Validação de saldo / Stock validation

* **Validação detalhada** (nova, 2026-11) — quando algum item traz `serie`, `idCcusto` ou `pallet` (ou `validaSaldoDetalhado: true`). Igual à tela de pedido do WMS: para cada item, saldo da chave SKU + depósito + lote + série + C.Custo (campo vazio = qualquer), só em posição liberada (fora de quarentena), descontando o já alocado e os outros pedidos abertos com a mesma chave; itens repetidos do mesmo pedido se somam. Lote **vencido** é recusado (salvo `permiteLoteVencido: true`) e lote **bloqueado** nunca passa. Com `pallet`, o pallet também precisa ter a quantidade.
* **Validação simples** (payload sem esses campos, comportamento de sempre) — saldo por SKU + lote, descontando pedidos abertos.

Se faltar saldo, **nada do pedido é gravado** e `msg` lista cada item com problema.

> O `pallet` **não fica gravado no pedido**: o pallet que sai é o que o operador bipa na separação. / The pallet is not stored on the order: the picked pallet is the one scanned at picking.

**EXEMPLO DE PAYLOAD / PAYLOAD EXAMPLE** (pedido a partir do saldo detalhado)

```json
{
    "ambiente": "<ambiente>",
    "pedido": [
        {
            "idEmp": 1,
            "nrPedido": "PTL-000123",
            "nrPedidoEcom": "PTL-000123",
            "nrPedidoErp": "45871",
            "idCli": "1050",
            "nomeCliente": "12.345.678/0001-90",
            "daPedido": "2026-11-11",
            "daEntrega": "2026-11-14",
            "codDepos": "ARM",
            "obs": "Entregar no recebimento",
            "validaEstoque": true,
            "cliente": [
                {
                    "codigo": "1050",
                    "tipo": "J",
                    "nome": "CLIENTE A LTDA",
                    "doc": "12.345.678/0001-90",
                    "ie": "ISENTO",
                    "endereco": "Rua Exemplo",
                    "nrEnd": "100",
                    "bairro": "Centro",
                    "cep": "01000-000",
                    "cidade": "Sao Paulo",
                    "estado": "SP"
                }
            ],
            "itemPedido": [
                { "seq": 1, "codItem": "PRD00001", "lote": "L2401", "idCcusto": "PROJETO-A", "pallet": 40196, "qtd": 4, "idUn": "UN" },
                { "seq": 2, "codItem": "PRD00002", "lote": "L2390", "serie": "", "idCcusto": "PROJETO-A", "qtd": 10, "idUn": "UN" }
            ]
        }
    ]
}
```

**EXEMPLO DE PAYLOAD / PAYLOAD EXAMPLE** (formato clássico / classic)

```json
{
    "ambiente": "<ambiente>",
    "pedido": [
        {
            "idEmp": 1,
            "nrPedido": "00074",
            "idCli": "002",
            "nomeCliente": "12345678901",
            "daEntrega": "2021-08-19",
            "daPedido": "2021-08-19",
            "qtdSku": "1",
            "qtdPc": "5",
            "obs": "OBS PEDIDO",
            "nrColeta": "516FP",
            "validaEstoque": true,
            "itemPedido": [
                { "nrEntrega": "nr2", "seq": "10", "seqRec": "10", "codItem": "XXX012", "lote": "90hsfisufd", "qtd": 5, "idUn": "UN", "obsIt": "OBS Item" }
            ],
            "volume": [
                { "seq": 1, "barcode": "VOL0001", "peso": 0.000, "altura": 0.000, "largura": 0.001, "comprimento": 0.001, "obs": "" }
            ]
        }
    ]
}
```

**EXEMPLO DE CHAMADA / CALL EXAMPLE**
```bash
curl --location --request POST 'https://app.awmaterial.com.br/api/v2/pedido' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--header 'Authorization: Basic XXXXXX' \
--data-raw '<Conteudo no Formato json>'
```

**RETORNO DA API / RESPONSE**
```json
{ "data": "2026-11-11 10:20:00", "statusCode": 200, "msg": "Gravado com Sucesso" }
```

Falta de saldo / Insufficient stock:
```json
{
    "data": "2026-11-11 10:20:00",
    "statusCode": 400,
    "msg": "Seq 1 Cod. PRD00001 Lote L2401 C.Custo PROJETO-A: saldo disponível 3 no depósito ARM insuficiente para atender 4"
}
```

Outras recusas / Other refusals: `Pedido ja iniciado. Nao permitido alteracao.` (já em separação), `o prefixo OP- e reservado as Ordens de Producao do WMS`, `lote vencido em AAAA-MM-DD`, `lote bloqueado no WMS`, `pallet sem saldo disponível`.

* `statusCode`: `200` sucesso / success · `400` erro no conteúdo / bad request · `500` serviço indisponível / unavailable.

---

## Consulta de Pedidos / Query Orders

**Endereço / Endpoint**: `https://app.awmaterial.com.br/api/v2/pedido`

**Método / Method**: `GET` (corpo JSON / JSON body). O modo é escolhido pela chave do corpo / The mode is chosen by the body key:

| Chave / Key | Modo / Mode |
| --- | --- |
| `pedido` | 1 — detalhe por número + cliente / detail by number + client |
| `filtro` | 2 — lista por período, paginada / list by period, paged |
| `consulta` | 3 — **situação** por nº WMS, ERP ou e-commerce / **status** by WMS, ERP or e-commerce number |

### Modo 1 — Detalhe do pedido / Mode 1 — Order detail

| Campo / Field | Descrição / Description | Tipo / Type |
| --- | --- | --- |
| `pedido[].idEmp` | Código da Empresa (Obrigatório) / Company ID | `Integer` |
| `pedido[].nrPedido` | Número do Pedido (Obrigatório) / Order number | `String` |
| `pedido[].idCli` | Código do Cliente (Obrigatório) / Client ID | `String` |

```json
{ "ambiente": "<ambiente>", "pedido": [ { "idEmp": 1, "nrPedido": "471", "idCli": "1204" } ] }
```

Retorno / Response:
```json
{
    "data": "2026-11-11 10:30:00",
    "statusCode": 200,
    "msg": [
        {
            "idEmp": "1",
            "entidade": "12345678000190",
            "idPedido": "471",
            "idCli": "1204",
            "totalSku": 1,
            "totalPecas": "800.0000",
            "pesoTotal": 120.5,
            "cubagemTotal": 0.8,
            "totalVolume": 3,
            "picking": "Realizado",
            "packing": "Realizado",
            "expedicao": "Em aberto",
            "itens": [
                {
                    "sku": "700001", "seq": "10", "seqRec": "10", "lote": "",
                    "lotes": [ { "lote": "L01", "qtdSeparada": "800.0000", "pesoUnit": "0.150", "peso": 120.5, "cubagem": "0.001", "cubagemTotal": 0.8 } ],
                    "qtdSolicitada": "800.00", "qtdSeparada": 800,
                    "sitPic": "Realizado", "sitPac": "Realizado", "sitExp": "Em aberto",
                    "pesoItem": "0.150", "pesoTotalItem": 120.5, "cubagemItem": "0.001", "cubagemTotal": 0.8
                }
            ]
        }
    ]
}
```

`picking`/`packing`/`expedicao`: `Em aberto`, `Em andamento`, `Realizado`, `Cancelado`. `lotes[]` traz o que foi conferido por lote.

### Modo 2 — Lista por período / Mode 2 — List by period

| Campo / Field | Descrição / Description | Tipo / Type |
| --- | --- | --- |
| `filtro.idEmp` | Código da Empresa (Obrigatório) / Company ID | `Integer` |
| `filtro.dataIni`, `filtro.dataFim` | Período (Obrigatório) / Period (Required) | `Date` (YYYY-MM-DD) |
| `filtro.tipoData` | `inclusao` (padrão: entrada no WMS), `pedido` ou `entrega` | `String` |
| `filtro.pagina` | Página (padrão 1) / Page | `Integer` |
| `filtro.porPagina` | Pedidos por página (padrão 50, máximo 100) / Orders per page | `Integer` |

```json
{ "ambiente": "<ambiente>", "filtro": { "idEmp": 1, "dataIni": "2026-11-01", "dataFim": "2026-11-05", "tipoData": "inclusao", "pagina": 1, "porPagina": 50 } }
```

Retorno: `msg` = `{ pagina, porPagina, totalRegistros, totalPaginas, tipoData, dataIni, dataFim, pedidos: [ ...mesmo formato do modo 1, com "cancelado": true|false ] }`.

### Modo 3 — Consulta de situação / Mode 3 — Status query

Novo em 2026-11. Encontra o pedido por **um ou mais** de: `idPedido` (nº no WMS), `nrPedidoErp`, `nrPedidoEcom` (combinados com E). Não precisa do cliente. / Finds the order by one or more of these keys (ANDed); client not needed.

| Campo / Field | Descrição / Description | Tipo / Type |
| --- | --- | --- |
| `consulta[].idEmp` | Código da Empresa (Obrigatório) / Company ID | `Integer` |
| `consulta[].idPedido` | Nº do pedido no WMS (`nrPedido` do POST) / WMS order number | `String` |
| `consulta[].nrPedidoErp` | Nº do pedido no ERP (`codPedido`/`nrPedidoErp` do POST) / ERP order number | `String` |
| `consulta[].nrPedidoEcom` | Nº do pedido no e-commerce/portal / E-commerce order number | `String` |

```json
{
    "ambiente": "<ambiente>",
    "consulta": [
        { "idEmp": 1, "idPedido": "PTL-000123" },
        { "idEmp": 1, "nrPedidoErp": "45871" },
        { "idEmp": 1, "nrPedidoEcom": "PTL-000124" }
    ]
}
```

**Situação / Status**

| `situacao` | `situacaoDetalhe` | Quando / When |
| --- | --- | --- |
| `PENDENTE` | `AGUARDANDO_SEPARACAO` | Recebido, ainda sem OS de separação / no picking task yet |
| `SEPARACAO` | `EM_SEPARACAO` | Há OS de separação abertas / picking in progress |
| `SEPARACAO` | `SEPARACAO_PARCIAL` | Separado o que tinha saldo; itens sem saldo liberado / partial, items without stock |
| `CONFERENCIA` | `AGUARDANDO_CONFERENCIA` | Separado, aguardando conferência / picked, waiting check |
| `CONFERENCIA` | `EM_CONFERENCIA` | Conferência iniciada / checking |
| `EXPEDICAO` | `AGUARDANDO_EXPEDICAO` | Conferido, aguardando expedição / checked, waiting shipping |
| `FINALIZADO` | `EXPEDIDO` | Expedido / shipped |
| `CANCELADO` | `CANCELADO` | Cancelado / cancelled |

**Retorno / Response**

| Campo / Field | Descrição / Description |
| --- | --- |
| `msg[].busca`, `msg[].encontrado`, `msg[].msg` | O que foi buscado e se achou / what was searched and whether found |
| `msg[].pedidos[]` | Pedidos encontrados (um nº de ERP pode ter mais de um) / orders found |
| `.idPedido`, `.nrPedidoErp`, `.nrPedidoEcom`, `.idCli`, `.docCliente`, `.canal`, `.codDep` | Identificação / identification |
| `.dataPedido`, `.dataInclusao`, `.dataEntrega`, `.cancelado`, `.dataCancelamento` | Datas / dates |
| `.situacao`, `.situacaoDetalhe`, `.situacaoDesc` | Situação (tabela acima) / status |
| `.etapas.separacao` | `status` (`PENDENTE`/`EM_ANDAMENTO`/`CONCLUIDA`/`CANCELADA`), `qtdLiberada`, `qtdSeparada`, `osAbertas`, `osFinalizadas`, `itensSemSaldoLiberado`, `inicio`, `fim` |
| `.etapas.conferencia` | `status`, `qtdConferida`, `volumes`, `ultimaConferencia` |
| `.etapas.expedicao` | `status` |
| `.totais` | `itens`, `qtdSolicitada`, `qtdSeparada`, `qtdConferida`, `volumes` |
| `.notasFiscais[]` | NFs de saída ligadas: `nrNota`, `serie`, `idCliente`, `chaveNfe`, `dataEmissao`, `dataAutorizacao`, `cancelada`, `valorTotal`, `temXml` — detalhe e XML em [GET /nfs](WMS-Nota-Fiscal-de-Saida-(Invoice)#consulta-de-nota-fiscal-de-saída--query-outbound-invoice) |
| `.itens[]` | `seq`, `codItem`, `lote`, `serie`, `idCcusto`, `codDep`, `qtdSolicitada`, `qtdSeparada`, `qtdConferida`, `cancelado`, `incluidoManualmente` |

```json
{
    "data": "2026-11-11 15:02:11",
    "statusCode": 200,
    "msg": [
        {
            "seq": 0,
            "busca": { "idEmp": 1, "idPedido": "PTL-000123", "nrPedidoErp": "", "nrPedidoEcom": "" },
            "encontrado": true,
            "msg": "",
            "pedidos": [
                {
                    "idEmp": 1,
                    "idPedido": "PTL-000123",
                    "nrPedidoErp": "45871",
                    "nrPedidoEcom": "PTL-000123",
                    "idCli": "1050",
                    "docCliente": "12345678000190",
                    "canal": null,
                    "codDep": "ARM",
                    "dataPedido": "2026-11-11",
                    "dataInclusao": "2026-11-11 10:20",
                    "dataEntrega": "2026-11-14",
                    "cancelado": false,
                    "dataCancelamento": null,
                    "situacao": "CONFERENCIA",
                    "situacaoDetalhe": "EM_CONFERENCIA",
                    "situacaoDesc": "Em conferência",
                    "etapas": {
                        "separacao": { "status": "CONCLUIDA", "qtdLiberada": 14, "qtdSeparada": 14, "osAbertas": 0, "osFinalizadas": 2, "itensSemSaldoLiberado": 0, "inicio": "2026-11-11 11:02:00", "fim": "2026-11-11 11:40:00" },
                        "conferencia": { "status": "EM_ANDAMENTO", "qtdConferida": 4, "volumes": 1, "ultimaConferencia": "2026-11-11 14:58:10" },
                        "expedicao": { "status": "PENDENTE" }
                    },
                    "totais": { "itens": 2, "qtdSolicitada": 14, "qtdSeparada": 14, "qtdConferida": 4, "volumes": 1 },
                    "notasFiscais": [],
                    "itens": [
                        { "seq": 1, "codItem": "PRD00001", "lote": "L2401", "serie": "", "idCcusto": "PROJETO-A", "codDep": "ARM", "qtdSolicitada": 4, "qtdSeparada": 4, "qtdConferida": 4, "cancelado": false, "incluidoManualmente": false },
                        { "seq": 2, "codItem": "PRD00002", "lote": "L2390", "serie": "", "idCcusto": "PROJETO-A", "codDep": "ARM", "qtdSolicitada": 10, "qtdSeparada": 10, "qtdConferida": 0, "cancelado": false, "incluidoManualmente": false }
                    ]
                }
            ]
        }
    ]
}
```

> * Pedido não encontrado volta `statusCode 200` com `encontrado: false`. `400` só quando nenhuma busca tem `idEmp` + uma chave. / Not found = 200 with `encontrado: false`; 400 only when no entry is valid.
> * `qtdSeparada`/`qtdConferida` por item: em item sem lote, mostra o que foi separado/conferido do SKU no lote que o WMS escolheu. / For items without a lot, shows what was picked from the lot chosen by the WMS.

---

## Cancelamento de Pedido / Cancel Order

**Endereço / Endpoint**: `https://app.awmaterial.com.br/api/v2/pedido`

**Método / Method**: `DELETE`

Faz o mesmo que o botão **Cancelar** da tela de pedidos: cancela o pedido e as OS de separação abertas; se já houve separação, gera a NF de entrada de devolução (série `DEV`) para o material voltar ao estoque. Pedido já expedido não pode ser cancelado. / Same as the WMS Cancel button: cancels the order and open picking tasks; if already picked, creates the return entry (series `DEV`). Shipped orders cannot be cancelled.

| Campo / Field | Descrição / Description | Tipo / Type |
| --- | --- | --- |
| `pedido[].idEmp` | Código da Empresa (Obrigatório) / Company ID | `Integer` |
| `pedido[].nrPedido` | Nº do pedido no WMS (Obrigatório) / Order number | `String` |
| `pedido[].idCli` | Código do cliente (opcional) / Client ID (optional) | `String` |

```json
{ "ambiente": "<ambiente>", "pedido": [ { "idEmp": 1, "nrPedido": "PTL-000123" } ] }
```

Retorno / Response (`200` só se todos foram cancelados ou já estavam / only when all were cancelled):
```json
{
    "data": "2026-11-11 16:00:00",
    "statusCode": 200,
    "msg": [
        {
            "nrPedido": "PTL-000123",
            "cancelado": true,
            "msg": "Pedido PTL-000123 cancelado. NF de devolução 000012 (série DEV) gerada ...",
            "lgPic": 1,
            "lgPac": 0,
            "nfDevolucao": "000012",
            "serieNfDevolucao": "DEV",
            "pecasDevolucao": 14,
            "osCanceladas": 0
        }
    ]
}
```

Outros retornos por pedido / Other per-order results: `"naoEncontrado": true`, `"Pedido já estava cancelado."`, `"Pedido já expedido no WMS: não pode ser cancelado."`.

---

## Geração de Ordem de Serviço (Separa Pedido) / Generate Picking Tasks

**Objetivo / Goals**: Gerar as Ordens de Serviço (tarefas de separação) para um ou mais pedidos. / Generate the picking tasks for one or more orders.

**Endereço / Endpoint**: `https://app.awmaterial.com.br/api/v2/separaPedido`

Lote, série e **centro de custo** do item do pedido são respeitados: a separação só usa saldo dessa chave (posição fora de quarentena) e a OS sai com o C.Custo. Sem saldo, nenhuma OS do pedido é criada e o resultado vem com `status: erro` (vale também para caixa fechada). / Lot, serial and cost center of the order item are honored; without stock no task is created and the result is `status: erro`.

**Método / Method**: `POST`

| Campo / Field | Descrição / Description | Tipo / Type |
| --- | --- | --- |
| `ambiente` | Nome do ambiente (Obrigatório) / Environment name | `String` |
| `pedido[].idEmp` | Código da Empresa (Obrigatório) / Company ID | `Integer` |
| `pedido[].nrPedido` | Número do Pedido (Obrigatório) / Order number | `String` |
| `pedido[].prioridade` | Prioridade da OS (Obrigatório) / Task priority | `String` |
| `pedido[].deposito` | Depósito de onde o material será separado (Obrigatório) / Source warehouse | `String` |

```json
{
    "ambiente": "<ambiente>",
    "pedido": [
        { "idEmp": 1, "nrPedido": "qeqwe", "prioridade": "1", "deposito": "ARM" },
        { "idEmp": 1, "nrPedido": "qrwerqereq", "prioridade": "1", "deposito": "ARM" }
    ]
}
```

**RETORNO DA API / RESPONSE**

| Campo / Field | Descrição / Description |
| --- | --- |
| `msg[].msg[].resultado.status` | `sucesso`, `aviso` ou `erro` |
| `msg[].msg[].resultado.mensagem` | Mensagem do resultado / result message |

```json
{
    "data": "2025-09-24 23:44:10",
    "statusCode": 200,
    "msg": [
        {
            "cod": 10,
            "seq": 10,
            "msg": [
                { "pedido": 1, "nrPedido": "qeqwe", "prioridade": "1", "deposito": "ARM", "usuario": "wms.api",
                  "resultado": { "status": "aviso", "mensagem": "Pedido não identificado ou já processado." } },
                { "pedido": 1, "nrPedido": "qrwerqereq", "prioridade": "1", "deposito": "ARM", "usuario": "wms.api",
                  "resultado": { "status": "sucesso", "mensagem": "Pedido qrwerqereq teve suas O.S. criadas com sucesso!" } }
            ]
        }
    ]
}
```
