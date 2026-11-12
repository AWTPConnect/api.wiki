# WMS — AWMaterial API (Cloud WMS)

Documentação da API do **WMS AWMaterial**. Outros produtos: [Início](Home).

O AWMaterial é um WMS (Warehouse Management System) completo, disponível 24 horas por dia, 7 dias por semana. Esta API permite:

* Gerenciar o fluxo de mercadorias (recebimento, armazenagem, separação, conferência e expedição).
* Consultar estoque por lote, série, centro de custo, pallet e validade.
* Automatizar entradas, saídas, pedidos e ordens de produção.
* Integrar com ERP, e-commerce, portais de pedido e transportadoras.

A API é **RESTful**, troca `JSON` e usa `HTTP Status Codes`. Toda chamada leva o `ambiente` no corpo JSON (inclusive `GET`) e [Basic Auth](WMS-Autenticação-(Authentication)).

| Ambiente / Environment | URL base |
| --- | --- |
| Produção / Production | `https://app.awmaterial.com.br/api/v2/` |
| Homologação / Staging | `https://apphom.awmaterial.com.br/api/v2/` |

---

### Fluxo de operações / Operations flow

![Fluxo do WMS AWMaterial com os endpoints de cada etapa](img/wms-fluxo.svg)

Cada etapa mostra o endpoint da API que a alimenta ou consulta. Os pontos coloridos percorrem os três caminhos: **entrada** (verde), **saída/pedido** (azul) e **produção** (laranja); **transporte** em roxo.

| Etapa | Quem faz | Endpoint | Página |
| --- | --- | --- | --- |
| Recebimento fiscal | ERP | `POST /nfe` | [NF de Entrada](WMS-Nota-Fiscal-de-Entrada-(Input)) |
| Recebimento físico e armazenagem | WMS (coletor) · OS por API | `POST /os` | [OS / Atividade](WMS-OS-Atividade-(Activity)) |
| Saldo disponível | ERP / portal | `GET /saldo` (`filtro`) | [Saldo](WMS-Consulta-Saldo-(Balance)) |
| Pedido de venda | ERP / portal | `POST /pedido` | [Pedido](WMS-Pedido-(Order)) |
| Separação | WMS ou ERP | `POST /separaPedido` | [Pedido](WMS-Pedido-(Order)#geração-de-ordem-de-serviço-separa-pedido--generate-picking-tasks) |
| Picking, conferência, expedição | WMS (coletor) | `GET /pedido` (`consulta`) acompanha | [Pedido](WMS-Pedido-(Order)#modo-3--consulta-de-situação--mode-3--status-query) |
| Faturamento | ERP | `POST /nfs` (+ `xmlNfe`) · `GET /nfs` | [NF de Saída](WMS-Nota-Fiscal-de-Saida-(Invoice)) |
| Ordem de produção e consumo | ERP | `POST /ordemProducao` (`acao: encerrar`) | [Ordem de Produção](WMS-Ordem-de-Produção-(Production-Order)) |
| Ocorrências, CONEMB, conciliação | Transportadora / TMS | — | — |

<details>
<summary>Versão em texto (Mermaid)</summary>

```mermaid
flowchart LR
  subgraph ERP["ERP / Portal"]
    PC[Pedido de compra] --> RF["Recebimento fiscal<br/>POST /nfe"] --> SAL["Saldo disponível<br/>GET /saldo"]
    SAL --> PV["Pedido de venda<br/>POST /pedido"]
    OP["Ordem de produção<br/>POST /ordemProducao"]
    ENC["Apontamento / consumo<br/>acao: encerrar"]
    FAT["Faturamento NF-e<br/>POST /nfs"] --> BO["Acompanhamento<br/>GET /pedido · GET /nfs"]
  end
  subgraph WMS["WMS"]
    RFI[Recebimento físico] --> ARM["Armazenagem<br/>POST /os"]
    SEP["Separação<br/>POST /separaPedido"] --> PIC[Picking] --> D{OP?}
    D -- pedido --> CONF[Conferência / packing] --> EXP[Expedição]
    D -- OP --> MAQ[Entrega na máquina]
  end
  subgraph TR["Transporte"]
    OCO[Ocorrências] --> CNB[CONEMB / CT-e] --> CON[Conciliação de frete]
  end
  PC --> RFI
  ARM --> SAL
  PV --> SEP
  OP --> SEP
  MAQ --> ENC
  CONF --> FAT
  EXP --> OCO
  CON --> BO
```
</details>

### Testar no Postman

Baixe a [collection do Postman](WMS-Postman) com todos os endpoints e exemplos prontos — inclusive a sequência saldo → pedido → situação → NF.

---

### Endpoints

| Rota | Métodos | Para que serve | Página |
| --- | --- | --- | --- |
| `saldo` | GET | Saldo por posição (simples) ou por lote/série/C.Custo/pallet/validade com disponível real (detalhado) | [Consulta de Saldo](WMS-Consulta-Saldo-(Balance)) |
| `pedido` | POST, GET, DELETE | Incluir pedido (com lote/série/C.Custo), consultar detalhe, lista por período e **situação**, cancelar | [Pedido](WMS-Pedido-(Order)) |
| `separaPedido` | POST | Gerar as OS de separação do pedido | [Pedido](WMS-Pedido-(Order)#geração-de-ordem-de-serviço-separa-pedido--generate-picking-tasks) |
| `nfs` | POST, GET, DELETE | NF de saída: incluir (com XML), **consultar NF + XML**, cancelar | [Nota Fiscal de Saída](WMS-Nota-Fiscal-de-Saida-(Invoice)) |
| `nfe` | POST, GET | NF de entrada | [Nota Fiscal de Entrada](WMS-Nota-Fiscal-de-Entrada-(Input)) |
| `ordemProducao` | POST, GET, DELETE | Ordem de Produção: criar/liberar, encerrar com consumo, cancelar, consultar | [Ordem de Produção](WMS-Ordem-de-Produção-(Production-Order)) |
| `os` | POST | OS de armazenagem | [OS - Atividade](WMS-OS-Atividade-(Activity)) |
| `produto` | POST | Cadastro de produtos | [Produto](WMS-Produto-(Products)) |
| `emitente` | POST, GET | Clientes e fornecedores | [Emitente](WMS-Emitente) |
| `posicao` | GET | Posições de estoque | [Posição](WMS-Posição) |
| `movimentacao` | POST | Movimentação de estoque | [Movimentação](WMS-Movimentacao) |
| `webhook` | qualquer / any | Recepção de webhooks (`/webhook/<ambiente>/<idEmp>/<entidade>`) | [Webhook do WMS](WMS-Webhook) · [Webhook do Integrador 360](Integrador-360-Webhook) |

### Roteiros / Guides

* **[Fluxo: pedido a partir do saldo](WMS-Fluxo-Portal-de-Pedidos-(Order-Portal-Flow))** — portal em que o cliente escolhe lote/série/C.Custo pelo saldo do WMS, inclui o pedido, acompanha a situação e baixa a NF + XML.

### O que mudou / Changelog

| Data | Mudança |
| --- | --- |
| 2026-11 | `GET /saldo` modo detalhado (`filtro`): lote, série, C.Custo, pallet, validade e disponível real |
| 2026-11 | `POST /pedido`: `serie`, `idCcusto`, `codDep`, `pallet` por item, `nrPedidoEcom`, `nrPedidoErp`; validação de saldo igual à tela do WMS |
| 2026-11 | `GET /pedido` modo `consulta`: situação por nº WMS, ERP ou e-commerce (separação, conferência, expedição, finalizado) |
| 2026-11 | `GET /nfs`: NF de saída + itens + XML autorizado |
| 2026-11 | `ordemProducao` (POST/GET/DELETE): Ordem de Produção |
| 2026-11 | `GET /pedido` modo `filtro`: lista por período, paginada |
| 2026-10 | `DELETE /pedido` passou a cancelar de fato (com NF de devolução quando já separado); `canal` no POST |
| 2026-09 | `POST /nfs` aceita `xmlNfe` (XML autorizado) |

### Códigos de retorno / Status codes

| `statusCode` | Significado |
| --- | --- |
| `200` | Sucesso / Success |
| `400` | Erro no conteúdo enviado, login inválido ou ambiente inválido / Bad request |
| `404` | Registro não encontrado (rotas que distinguem) / Not found |
| `409` | Conflito: registro não pode mais ser alterado (Ordem de Produção) / Conflict |
| `500` | Serviço indisponível / Unavailable |

Toda resposta tem o formato `{ "data": "AAAA-MM-DD HH:MM:SS", "statusCode": 200, "msg": ... }`.
