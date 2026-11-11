# API de Ordem de Produção / Production Order API

Novo em 2026-11. Integra as Ordens de Produção (OP) do ERP com o WMS: o WMS separa os insumos e entrega na posição da máquina (depósito fabril), e no encerramento baixa o consumo real. / New in 2026-11. Integrates ERP production orders: the WMS picks the raw materials, delivers them to the machine position (production warehouse) and, on closing, posts the real consumption.

| Método | O que faz / What it does |
| --- | --- |
| `POST /ordemProducao` | [Cria ou atualiza a OP](#criar-ou-atualizar-op--create-or-update) (e libera, opcional); com `acao` [encerra ou cancela](#encerrar-ou-cancelar--close-or-cancel) |
| `GET /ordemProducao` | [Consulta](#consulta--query) uma OP ou lista por status/período |
| `DELETE /ordemProducao` | [Cancela](#cancelamento--cancel) a OP |

URL base: `https://app.awmaterial.com.br/api/v2/` — homologação / staging: `https://apphom.awmaterial.com.br/api/v2/`.

**Ciclo / Lifecycle** (`status`):

| `status` | `statusDesc` | Significado / Meaning |
| --- | --- | --- |
| `1` | Aberta | Criada; ainda pode ser alterada pelo POST / created, still editable |
| `2` | Liberada | OS de separação dos insumos geradas / picking tasks created |
| `3` | Em separação | Separação em andamento / picking in progress |
| `4` | Abastecida | Insumos entregues no destino / materials delivered |
| `5` | Encerrada | Consumo baixado / consumption posted |
| `0` | Cancelada | Cancelada / cancelled |

> A OP é identificada pela chave **`origem` + `idOrigem`** (o id da OP no seu sistema): reenviar a mesma chave atualiza a OP enquanto ela estiver Aberta. / The order is keyed by `origem` + `idOrigem`; re-sending updates it while Open.
>
> As OS de separação da OP usam o número `OP-<idOp>`; por isso nenhum pedido de venda pode começar com `OP-`.

---

## Criar ou atualizar OP / Create or update

**Endereço / Endpoint**: `https://app.awmaterial.com.br/api/v2/ordemProducao`

**Método / Method**: `POST`

| Campo / Field | Descrição / Description | Tipo / Type |
| --- | --- | --- |
| `ambiente` | Nome do ambiente (Obrigatório) / Environment name | `String` |
| `ordens` | Lista de OPs (Obrigatório) / List of orders | `Array<Object>` |
| `ordens[].idEmp` | Código da Empresa (Obrigatório) / Company ID | `Integer` |
| `ordens[].origem` | Sistema de origem (padrão `API`, até 20) / Source system | `String` |
| `ordens[].idOrigem` | Id da OP na origem (Obrigatório, até 60) / Source order id (Required) | `String` |
| `ordens[].codigoOrigem` | Número/código da OP exibido ao usuário / Display code | `String` |
| `ordens[].codItemProd`, `descProd` | Produto acabado (opcional; não precisa existir no WMS) / Finished product | `String` |
| `ordens[].qtdPlanejada` | Quantidade planejada (Obrigatório, > 0) / Planned quantity | `Decimal` |
| `ordens[].idUnid` | Unidade / Unit | `String` |
| `ordens[].tipoOrdem` | Tipo da ordem / Order type | `String` |
| `ordens[].prioridade` | 1 a 9 (padrão 5) / 1–9 (default 5) | `Integer` |
| `ordens[].dtNecessidade` | Data/hora de necessidade / Need date | `DateTime` |
| `ordens[].codDepDest` | Depósito de destino — ativo e marcado como **Fabril** (Obrigatório) / Destination warehouse, must be "production" | `String` |
| `ordens[].posDest` | Posição de destino (máquina) — cadastrada e não de expedição (Obrigatório) / Destination position | `String` |
| `ordens[].obs` | Observação / Note | `String` |
| `ordens[].liberar` | `true` = libera logo após gravar (gera as OS de separação) / release right after saving | `Boolean` |
| `ordens[].itens[]` | Insumos (Obrigatório, ao menos 1) / Raw materials | `Array<Object>` |
| `itens[].seq` | Sequência (padrão: próxima) / Sequence | `Integer` |
| `itens[].codItem` | SKU do insumo (Obrigatório) / Material SKU | `String` |
| `itens[].qtd` (ou `qtdNecessaria`) | Quantidade necessária (Obrigatório, > 0) / Required quantity | `Decimal` |
| `itens[].idUnid` | Unidade / Unit | `String` |
| `itens[].codDepOri` | Depósito de origem (não pode ser fabril) / Source warehouse | `String` |
| `itens[].pci` | Lote exigido / Required lot | `String` |
| `itens[].controlaWms` | `0` = item não controlado no WMS (água, serviço): não separa / not WMS-controlled | `Integer` |
| `itens[].idOrigemItem` | Id do insumo na origem (usado no encerramento) / Source item id | `String` |
| `itens[].obs` | Observação / Note | `String` |

**EXEMPLO DE PAYLOAD / PAYLOAD EXAMPLE**
```json
{
    "ambiente": "<ambiente>",
    "ordens": [
        {
            "idEmp": 1,
            "origem": "ERP",
            "idOrigem": "98765",
            "codigoOrigem": "OP-2026-0042",
            "codItemProd": "ACAB001",
            "descProd": "PRODUTO ACABADO 1",
            "qtdPlanejada": 500,
            "idUnid": "KG",
            "prioridade": 5,
            "dtNecessidade": "2026-11-12 08:00:00",
            "codDepDest": "PRO",
            "posDest": "MAQ_01",
            "liberar": true,
            "itens": [
                { "seq": 1, "codItem": "INS001", "qtd": 250, "idUnid": "KG", "codDepOri": "ARM", "idOrigemItem": "e-1" },
                { "seq": 2, "codItem": "INS002", "qtd": 40, "idUnid": "KG", "pci": "L555", "idOrigemItem": "e-2" },
                { "seq": 3, "codItem": "AGUA", "qtd": 200, "idUnid": "L", "controlaWms": 0, "idOrigemItem": "e-3" }
            ]
        }
    ]
}
```

**RETORNO DA API / RESPONSE**
```json
{
    "data": "2026-11-11 09:00:00",
    "statusCode": 200,
    "msg": [
        { "cod": 200, "seq": 0, "idOp": 10, "idOrigem": "98765", "msg": "OP 10 criada.", "liberacao": { "ok": true, "msg": "2 OS de separação gerada(s)." } }
    ]
}
```

`cod` por OP: `200` criada/alterada · `400` erro de validação (motivo em `msg`) · `409` OP já liberada em diante, não pode mais ser alterada. O `statusCode` geral é `400` se alguma OP falhou.

---

## Encerrar ou cancelar / Close or cancel

Mesmo `POST /ordemProducao`, com `acao` em cada OP (localizada por `idOp` ou `origem` + `idOrigem`). / Same POST with `acao`.

| Campo / Field | Descrição / Description | Tipo / Type |
| --- | --- | --- |
| `ordens[].acao` | `encerrar` ou `cancelar` | `String` |
| `ordens[].idOp` ou `origem` + `idOrigem` | OP a encerrar/cancelar / order to act on | — |
| `ordens[].qtdProduzida` | (encerrar) Quantidade produzida; padrão = planejada / produced quantity | `Decimal` |
| `ordens[].consumos[]` | (encerrar) Consumo real por insumo: `{ "idOrigemItem" ou "seq", "qtd" }`. Insumo sem consumo informado usa a sugestão do WMS (necessário × produzido ÷ planejado, limitado ao entregue) | `Array<Object>` |
| `ordens[].limitarAoEntregue` | (encerrar) `true` corta cada consumo no que foi entregue no destino / cap each consumption at what was delivered | `Boolean` |
| `ordens[].motivo` | (cancelar) Motivo / reason | `String` |

```json
{
    "ambiente": "<ambiente>",
    "ordens": [
        {
            "idEmp": 1, "origem": "ERP", "idOrigem": "98765", "acao": "encerrar",
            "qtdProduzida": 480, "limitarAoEntregue": true,
            "consumos": [ { "idOrigemItem": "e-1", "qtd": 242 }, { "idOrigemItem": "e-2", "qtd": 39.5 } ]
        }
    ]
}
```

O consumo baixa o insumo do depósito fabril (movimento de consumo de OP); a sobra continua no depósito fabril. / Consumption is posted from the production warehouse; leftovers stay there.

---

## Consulta / Query

**Endereço / Endpoint**: `https://app.awmaterial.com.br/api/v2/ordemProducao`

**Método / Method**: `GET` — filtros no corpo JSON **ou** na URL (`?idEmp=1&idOp=10`). / Filters in the JSON body or in the URL.

| Campo / Field | Descrição / Description |
| --- | --- |
| `idEmp` | Código da Empresa (Obrigatório) |
| `idOp` ou `origem` + `idOrigem` | Uma OP / one order |
| `status` | Lista de status separados por vírgula, ex.: `1,2,3` / comma-separated |
| `dataIni`, `dataFim` | Período de inclusão / creation period (YYYY-MM-DD) |
| `origem` | Filtra pela origem / filter by source |
| `pagina` | Página (100 por página) / page (100 per page) |

```json
{ "ambiente": "<ambiente>", "idEmp": 1, "origem": "ERP", "idOrigem": "98765" }
```

Retorno de uma OP / Single order response:
```json
{
    "data": "2026-11-11 10:00:00",
    "statusCode": 200,
    "msg": {
        "idOp": 10, "origem": "ERP", "idOrigem": "98765", "codigoOrigem": "OP-2026-0042",
        "codItemProd": "ACAB001", "descProd": "PRODUTO ACABADO 1", "qtdPlanejada": 500, "qtdProduzida": null, "idUnid": "KG",
        "codDepDest": "PRO", "posDest": "MAQ_01", "dtNecessidade": "2026-11-12 08:00:00",
        "status": 3, "statusDesc": "Em separação", "daInc": "2026-11-11 09:00:00", "daLib": "2026-11-11 09:00:01", "daEnc": null,
        "itens": [
            { "seq": 1, "codItem": "INS001", "idUnid": "KG", "qtdNecessaria": 250, "qtdSeparada": 120, "qtdConsumida": 0, "qtdSobra": 0,
              "codDepOri": "ARM", "pci": null, "controlaWms": 1, "idOrigemItem": "e-1" }
        ]
    }
}
```

Lista / List: `msg` = `{ "total", "pagina", "porPagina", "totalPaginas", "ordens": [ ...mesmo formato... ] }`. OP inexistente: `404`.

---

## Cancelamento / Cancel

**Método / Method**: `DELETE /ordemProducao`

```json
{ "ambiente": "<ambiente>", "ordens": [ { "idEmp": 1, "origem": "ERP", "idOrigem": "98765", "motivo": "Cancelada no ERP" } ] }
```

Retorno por OP: `{ "cod": 200|400|404, "seq", "idOp", "msg" }`.

> Se o módulo ainda não foi instalado na base, todas as chamadas voltam `400` com `Modulo de Ordem de Producao nao instalado nesta base.`
