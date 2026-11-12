# Fluxo: pedido a partir do saldo / Order-from-stock flow

Roteiro para quem monta um **portal de pedidos** em que o cliente escolhe o que quer a partir do saldo real do WMS (lote, série, centro de custo, pallet, validade) e acompanha o pedido até a nota fiscal.

Guide for an **order portal** where the customer picks items from the real WMS stock (lot, serial, cost center, pallet, expiry) and tracks the order up to the invoice.

```
1. GET  /saldo   (filtro)      -> o que existe e está disponível, por lote/série/C.Custo/pallet
2. POST /pedido                -> grava o pedido com a mesma chave escolhida no passo 1
3. GET  /pedido  (consulta)    -> situação: separação, conferência, expedição, finalizado
4. GET  /nfs     (consulta)    -> NF de saída + XML autorizado
```

Todas as chamadas usam [Basic Auth](WMS-Autenticação-(Authentication)) e o campo `ambiente` no corpo JSON (também no GET).

| Ambiente / Environment | URL base |
| --- | --- |
| Produção / Production | `https://app.awmaterial.com.br/api/v2/` |
| Homologação / Staging | `https://apphom.awmaterial.com.br/api/v2/` |

---

## 1. Consultar o saldo / Query the stock

`GET /saldo` com o objeto `filtro` ([detalhe](WMS-Consulta-Saldo-(Balance)#modo-detalhado--detailed-mode)).

```json
{
    "ambiente": "<ambiente>",
    "filtro": {
        "idEmp": 1,
        "idCcusto": "PROJETO-A",
        "codItem": ["PRD00001", "PRD00002"],
        "somenteDisponivel": true,
        "pagina": 1,
        "porPagina": 100
    }
}
```

Cada linha de `msg.saldos` é uma combinação **SKU + depósito + lote + série + centro de custo**, já com:

* `qtdDisponivel` = estoque − alocado (separações em andamento) − pedidos ainda não liberados com a mesma chave;
* `validade`, `diasValidade`, `vencido`, `loteBloqueado`;
* `pallets[]` com pallet, posição e quantidade de cada um.

Use `codItem`, `codDep`, `lote`, `serie` e `idCcusto` da linha escolhida no item do pedido (passo 2). Mostre ao cliente só `qtdDisponivel` — é o que o WMS consegue separar.

## 2. Incluir o pedido / Create the order

`POST /pedido` ([detalhe](WMS-Pedido-(Order)#envio-de-um-pedido--send-order)). Um item por combinação de lote/série/C.Custo:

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
            "validaEstoque": true,
            "itemPedido": [
                { "seq": 1, "codItem": "PRD00001", "lote": "L2401", "serie": "", "idCcusto": "PROJETO-A", "pallet": 40196, "qtd": 4 },
                { "seq": 2, "codItem": "PRD00002", "lote": "L2390", "idCcusto": "PROJETO-A", "qtd": 10 }
            ]
        }
    ]
}
```

Quando algum item traz `serie`, `idCcusto` ou `pallet`, o WMS valida **igual à tela de pedido do admin**: a chave tem que ter saldo disponível no depósito, lote vencido é recusado (a menos que `permiteLoteVencido: true`) e lote bloqueado nunca passa. Se faltar saldo, nada é gravado e `msg` diz qual item e quanto há.

> O `pallet` é conferido (precisa ter saldo naquele pallet), mas **não fica preso ao pedido**: o pallet que sai de fato é o que o operador bipa na separação.

## 3. Acompanhar a situação / Track the status

`GET /pedido` com `consulta` ([detalhe](WMS-Pedido-(Order)#modo-3--consulta-de-situação--mode-3--status-query)). Busca por `idPedido`, `nrPedidoErp` ou `nrPedidoEcom`:

```json
{ "ambiente": "<ambiente>", "consulta": [ { "idEmp": 1, "nrPedidoEcom": "PTL-000123" } ] }
```

| `situacao` | Significado |
| --- | --- |
| `PENDENTE` | Recebido, aguardando liberação para separação |
| `SEPARACAO` | Em separação (ou separação parcial por falta de saldo) |
| `CONFERENCIA` | Separado aguardando conferência, ou em conferência |
| `EXPEDICAO` | Conferido, aguardando expedição |
| `FINALIZADO` | Expedido |
| `CANCELADO` | Cancelado |

`situacaoDetalhe` traz o passo exato (`AGUARDANDO_SEPARACAO`, `EM_SEPARACAO`, `SEPARACAO_PARCIAL`, `AGUARDANDO_CONFERENCIA`, `EM_CONFERENCIA`, `AGUARDANDO_EXPEDICAO`, `EXPEDIDO`, `CANCELADO`) e `etapas` mostra quantidades e datas de cada etapa. Se já houver NF, ela aparece em `notasFiscais`.

## 4. Nota fiscal e XML / Invoice and XML

`GET /nfs` com `consulta` ([detalhe](WMS-Nota-Fiscal-de-Saida-(Invoice)#consulta-de-nota-fiscal-de-saída--query-outbound-invoice)):

```json
{ "ambiente": "<ambiente>", "consulta": [ { "idEmp": 1, "nrPedidoEcom": "PTL-000123" } ], "incluirXml": true, "formatoXml": "base64" }
```

Devolve o cabeçalho e os itens da NF e o XML autorizado (`xml.conteudo`, em base64 por padrão). O XML existe quando o ERP o enviou ao WMS (`POST /nfs` com `xmlNfe`) ou quando foi anexado na tela de NF de Saída; senão `xml.disponivel` vem `false`.

---

### Boas práticas / Good practices

* Consulte o saldo de novo logo antes de enviar o pedido: outro pedido pode ter consumido o mesmo lote.
* `nrPedido` é a chave do pedido no WMS (até 40 caracteres) e não pode começar com `OP-` (reservado às Ordens de Produção).
* Pedido já em separação não aceita alteração pelo POST (`Pedido ja iniciado`). Para desistir antes da expedição use `DELETE /pedido`.
* Consulte a situação a cada poucos minutos, não a cada segundo.
