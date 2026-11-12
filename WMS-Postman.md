# WMS — Collection do Postman

Todos os endpoints da API v2 do WMS prontos para testar no [Postman](https://www.postman.com/downloads/), com exemplos de payload e de resposta. / Every WMS API v2 endpoint, ready to run in Postman.

### Arquivos / Files

| Arquivo | Para que serve |
| --- | --- |
| [AWTP-WMS-API-v2.postman_collection.json](https://raw.githubusercontent.com/wiki/AWTPConnect/api/postman/AWTP-WMS-API-v2.postman_collection.json) | Collection: 29 requisições em 7 pastas |
| [AWTP-WMS-Homologacao.postman_environment.json](https://raw.githubusercontent.com/wiki/AWTPConnect/api/postman/AWTP-WMS-Homologacao.postman_environment.json) | Ambiente de homologação (`apphom.awmaterial.com.br`) |
| [AWTP-WMS-Producao.postman_environment.json](https://raw.githubusercontent.com/wiki/AWTPConnect/api/postman/AWTP-WMS-Producao.postman_environment.json) | Ambiente de produção (`app.awmaterial.com.br`) |

### Como importar / How to import

1. No Postman: **Import** → **Link** → cole o link da collection (ou baixe o arquivo e arraste para a janela).
2. Importe também um dos ambientes e selecione-o no canto superior direito.
3. No ambiente, preencha:

| Variável | O que é |
| --- | --- |
| `ambiente` | Nome do ambiente (base) fornecido pela AWTP |
| `usuario` / `senha` | Usuário de integração (Basic Auth — já configurado na collection) |
| `idEmp` | Código da empresa |

Pronto: todas as requisições herdam a autenticação e usam `{{ambiente}}` e `{{idEmp}}` no corpo.

### Pastas / Folders

| Pasta | Conteúdo |
| --- | --- |
| **0. Fluxo: saldo → pedido → situação → NF** | Sequência pronta do [fluxo do portal de pedidos](WMS-Fluxo-Portal-de-Pedidos-(Order-Portal-Flow)). Cada passo grava variáveis para o próximo: o saldo escolhe a primeira linha disponível (`codItem`, `lote`, `serie`, `idCcusto`, `pallet`), o pedido gera um número novo (`nrPedidoPortal`) e a situação e a NF consultam por ele. Dá para rodar tudo de uma vez no **Collection Runner**. |
| Saldo | Saldo detalhado (lote/série/C.Custo/pallet/validade) e saldo simples por posição |
| Pedido | Incluir (com lote/C.Custo e clássico), consultar por número, listar por período, situação, cancelar, gerar separação |
| Nota fiscal de saída | Enviar com XML, consultar NF + XML (texto ou base64), cancelar |
| Nota fiscal de entrada | Enviar e consultar o recebimento |
| Ordem de produção | Criar e liberar, encerrar com consumo, consultar, cancelar |
| Cadastros e estoque | Produto, emitente, posições, movimentação, OS de armazenagem |

As requisições principais têm **exemplos de resposta salvos** (aba *Examples*) e **testes** automáticos (aba *Test Results*).

> **Atenção:** os passos que gravam (POST/DELETE) alteram dados de verdade na base informada em `ambiente`. Para testar, use uma base/empresa de teste combinada com a AWTP.

### GET com corpo

A API recebe os filtros dos `GET` no **corpo JSON** (como nos `POST`). O Postman envia corpo em `GET` normalmente; em outras ferramentas, verifique se a opção está habilitada.

[← WMS](WMS) · [Início](Home)
