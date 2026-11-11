# Bem-vindo ao AWMaterial API: Seu WMS na Nuvem

Olá Dev! Seja bem-vindo à documentação da API do AWMaterial, seu parceiro para uma gestão logística eficiente e moderna.

O AWMaterial é um WMS (Warehouse Management System) completo, disponível 24 horas por dia, 7 dias por semana. Esta API permite:

* Gerenciar o fluxo de mercadorias (recebimento, armazenagem, separação, conferência e expedição).
* Consultar estoque por lote, série, centro de custo, pallet e validade.
* Automatizar entradas, saídas, pedidos e ordens de produção.
* Integrar com ERP, e-commerce, portais de pedido e transportadoras.

A API é **RESTful**, troca `JSON` e usa `HTTP Status Codes`. Toda chamada leva o `ambiente` no corpo JSON (inclusive `GET`) e [Basic Auth](Autenticação---(Authentication)).

| Ambiente / Environment | URL base |
| --- | --- |
| Produção / Production | `https://app.awmaterial.com.br/api/v2/` |
| Homologação / Staging | `https://apphom.awmaterial.com.br/api/v2/` |

---

### Endpoints

| Rota | Métodos | Para que serve | Página |
| --- | --- | --- | --- |
| `saldo` | GET | Saldo por posição (simples) ou por lote/série/C.Custo/pallet/validade com disponível real (detalhado) | [Consulta de Saldo](Consulta-Saldo-(Balance)) |
| `pedido` | POST, GET, DELETE | Incluir pedido (com lote/série/C.Custo), consultar detalhe, lista por período e **situação**, cancelar | [Pedido](Pedido-(Order)) |
| `separaPedido` | POST | Gerar as OS de separação do pedido | [Pedido](Pedido-(Order)#geração-de-ordem-de-serviço-separa-pedido--generate-picking-tasks) |
| `nfs` | POST, GET, DELETE | NF de saída: incluir (com XML), **consultar NF + XML**, cancelar | [Nota Fiscal de Saída](Nota-Fiscal-de-Saida-(Invoice)) |
| `nfe` | POST, GET | NF de entrada | [Nota Fiscal de Entrada](Nota-Fiscal-de-Entrada---(Input)) |
| `ordemProducao` | POST, GET, DELETE | Ordem de Produção: criar/liberar, encerrar com consumo, cancelar, consultar | [Ordem de Produção](Ordem-de-Produção-(Production-Order)) |
| `os` | POST | OS de armazenagem | [OS - Atividade](OS---Atividade---(Activite)) |
| `produto` | POST | Cadastro de produtos | [Produto](Produto-(Products)) |
| `emitente` | POST, GET | Clientes e fornecedores | [Emitente](Emitente) |
| `posicao` | GET | Posições de estoque | [Posição](Posição) |
| `movimentacao` | POST | Movimentação de estoque | [Movimentação](Movimentacao) |
| `webhook` | qualquer / any | Recepção de webhooks (`/webhook/<ambiente>/<idEmp>/<entidade>`) | [Webhook (AWMaterial)](Webhook-(AWMaterial)) · [Webhook (Monitor360)](Webhook-(Monitor360)) |

### Roteiros / Guides

* **[Fluxo: pedido a partir do saldo](Fluxo-Portal-de-Pedidos-(Order-Portal-Flow))** — portal em que o cliente escolhe lote/série/C.Custo pelo saldo do WMS, inclui o pedido, acompanha a situação e baixa a NF + XML.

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

![img_001_fluxo](https://user-images.githubusercontent.com/93733255/170597809-6e83f1b8-9aad-4416-8c38-15d035f8ecdc.png)
