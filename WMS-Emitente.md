# API de Emitente / Emitter API

Este endpoint é utilizado para a criação, atualização e consulta de emitentes (ex: Clientes, Fornecedores, Transportadoras) no WMS.

---

### Criar ou Atualizar Emitente / Create or Update Emitter

**Objetivo / Goals**: Gravar ou atualizar (via `ON DUPLICATE KEY UPDATE`) os dados de um ou mais emitentes no WMS. / Save or update (via `ON DUPLICATE KEY UPDATE`) the data for one or more emitters in the WMS.

**Endereço / Endpoint**: `https://app.awmaterial.com.br/api/v2/emitente`

**Método / Method**: `POST`

**Conteúdo a ser enviado / Payload**

| Campo / Field | Descrição / Description | Tipo / Type |
| :--- | :--- | :--- |
| `ambiente` | Nome do ambiente (Obrigatório) / Environment name (Required) | `String` |
| `emitentes` | Lista de emitentes a serem criados/atualizados (Obrigatório) / List of emitters to be created/updated (Required) | `Array<Object>` |
| `emitentes[].idEmp` | ID da Empresa (Obrigatório) / Company ID (Required) | `Integer` |
| `emitentes[].codigo` | Código único do emitente (Obrigatório, será usado como `idEmitente`) / Unique emitter code (Required, used as `idEmitente`) | `Integer` ou `String` |
| `emitentes[].nome` | Razão Social ou Nome do emitente (Obrigatório) / Emitter's Legal Name or Name (Required) | `String` |
| `emitentes[].doc` | Documento (CPF/CNPJ), sem pontuação (Recomendado) / Document (CPF/CNPJ), no punctuation (Recommended) | `String` |
| `emitentes[].tipo` | Tipo do emitente: 'J' para Jurídica (2), 'F' ou nulo para Física (1) (Opcional) / Emitter type: 'J' for Legal (2), 'F' or null for Physical (1) (Optional) | `String` |
| `emitentes[].ie` | Inscrição Estadual (Opcional). Padrão: 'ISENTO' / State Registration (Optional). Default: 'ISENTO' | `String` |
| `emitentes[].endereco` | Logradouro (ex: Rua, Avenida) (Opcional) / Street address (e.g., Street, Avenue) (Optional) | `String` |
| `emitentes[].nrEnd` | Número do endereço (Opcional) / Address number (Optional) | `String` ou `Integer` |
| `emitentes[].bairro` | Bairro (Opcional) / Neighborhood (Optional) | `String` |
| `emitentes[].cidade` | Cidade (Opcional) / City (Optional) | `String` |
| `emitentes[].estado` | UF do Estado (ex: 'SP') (Opcional) / State (e.g., 'SP') (Optional) | `String` |
| `emitentes[].cep` | CEP, sem pontuação (Opcional) / Zip Code, no punctuation (Optional) | `String` |
| `emitentes[].pais` | País em ISO-3 (ex.: `USA`, `DEU`). Fora do Brasil = exterior (Opcional, novo) / Country, ISO-3; non-Brazil = abroad (Optional, new) | `String` |
| `emitentes[].estrangeiro` | `true` marca o emitente como do exterior (Opcional, novo) / `true` flags a foreign emitter (Optional, new) | `Boolean` |

#### Emitente no exterior / Foreign emitter

Novo em 2026-12-17. O emitente é tratado como **estrangeiro** quando vier `"estrangeiro": true` (aceita também `1`, `"S"`, `"SIM"`), `"estado": "EX"` ou um `pais` diferente de Brasil (`BR`, `BRA`, `BRASIL`). Segue a mesma regra do cadastro manual de Clientes/Fornecedores do WMS, que mostra o selo **Exterior**. A mesma regra vale para o bloco `cliente[]` da [API de Pedidos](WMS-Pedido-(Order)). / New on 2026-12-17. The emitter is **foreign** when `"estrangeiro": true`, `"estado": "EX"` or a non-Brazil `pais` is sent — same rule as the WMS client screen and the order `cliente[]` block.

| Campo gravado / Stored field | Regra no exterior / Rule for foreign emitters |
| --- | --- |
| UF / State | Sempre `EX` / Always `EX` |
| País / Country | Sigla enviada em `pais` (letras, até 3); sem `pais` = `EX` / `pais` as sent (letters, up to 3); none = `EX` |
| Documento / Document | Letras e números, até 20 (sem CPF/CNPJ); vazio = `codigo` / Letters and digits, up to 20; empty = `codigo` |
| CEP / Zip code | Livre, até 12 (ex.: `SW1A 1AA`); vazio = `00000000` / Free, up to 12; empty = `00000000` |
| Número / Number | Vazio ou `0` = `S/N` / Empty or `0` = `S/N` |
| Cidade / City | Vazia = `Exterior` / Empty = `Exterior` |
| Inscrição estadual / State reg. | Não gravada / Not stored |

Emitente brasileiro (sem nenhum desses sinais) é gravado exatamente como antes. / Brazilian emitters are stored exactly as before.

**EXEMPLO — EMITENTE NO EXTERIOR / FOREIGN EMITTER EXAMPLE**
```json
{
    "ambiente": "<ambiente>",
    "emitentes": [
        {
            "idEmp": 1,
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
        },
        {
            "idEmp": 1,
            "codigo": 900002,
            "tipo": "J",
            "estado": "EX",
            "pais": "DEU",
            "nome": "BEISPIEL GMBH",
            "doc": "",
            "endereco": "Hauptstrasse",
            "nrEnd": "",
            "bairro": "Berlin",
            "cep": "",
            "cidade": "Berlin"
        }
    ]
}
```
No segundo emitente, o documento é gravado como `900002`, o CEP como `00000000` e o número como `S/N`. / For the second emitter, document is stored as `900002`, zip as `00000000` and number as `S/N`.

**EXEMPLO DE PAYLOAD / PAYLOAD EXAMPLE**
```json
{
    "ambiente": "<ambiente>",
    "emitentes": [
        {
            "idEmp": 1,
            "codigo": "123456",
            "nome": "Meu Cliente Exemplo LTDA",
            "doc": "12345678000199",
            "tipo": "J",
            "ie": "123456789110",
            "endereco": "Rua Exemplo",
            "nrEnd": "100",
            "bairro": "Centro",
            "cidade": "São Paulo",
            "estado": "SP",
            "cep": "01001000"
        }
    ]
}
```

**EXEMPLO DE CHAMADA / CALL EXAMPLE**

```Bash

curl --location --request POST 'https://app.awmaterial.com.br/api/v2/emitente' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--header 'Authorization: Basic XXXXXX' \
--data-raw '{
    "ambiente": "<ambiente>",
    "emitentes": [
        {
            "idEmp": 1,
            "codigo": "123456",
            "nome": "Meu Cliente Exemplo LTDA",
            "doc": "12345678000199",
            "tipo": "J",
            "ie": "123456789110",
            "endereco": "Rua Exemplo",
            "nrEnd": "100",
            "bairro": "Centro",
            "cidade": "São Paulo",
            "estado": "SP",
            "cep": "01001000"
        }
    ]
}'
```

**EXEMPLO DE RETORNO (SUCESSO) / SUCCESS RESPONSE EXAMPLE**

```json
{
    "data": "2025-11-03 11:30:00",
    "statusCode": 200,
    "msg": "Emitentes processados com sucesso"
}
```

### Consultar Emitente / Query Emitter

**Objetivo / Goals**: Consultar os dados de um ou mais emitentes com base no idEmp e docFiscal (prioritário) ou idEmp e idEmitente. / Query the data for one or more emitters based on idEmp and docFiscal (priority) or idEmp and idEmitente.
**Endereço / Endpoint**: `https://app.awmaterial.com.br/api/v2/emitente`

**Método / Method**: `GET`

**Conteúdo a ser enviado / Payload**

**Conteúdo a ser enviado / Payload**: Nota: Embora o método seja GET, esta API espera os filtros no body da requisição, assim como no POST. Note: Although the method is GET, this API expects the filters in the request body, just like the POST.

| Campo / Field | Descrição / Description | Tipo / Type |
| :--- | :--- | :--- |
| `ambiente` | Nome do ambiente (Obrigatório) / Environment name (Required) | `String` |
| `emitentes` | Lista de filtros de emitentes (Obrigatório) / List of emitter filters (Required) | `Array<Object>` |
| `emitentes[].idEmp` | ID da Empresa (Obrigatório) / Company ID (Required) | `Integer` |
| `emitentes[].docFiscal` | Documento (CPF/CNPJ) do emitente (Opcional, prioritário se informado) / Emitter's Document (CPF/CNPJ) (Optional, has priority if sent) | `String` |
| `emitentes[].idEmitente` | Código único do emitente (Opcional, usado se `docFiscal` não for informado) / Unique emitter code (Optional, used if `docFiscal` is not sent) | `Integer` ou `String` |


**Retorno da API (Sucesso GET)**: 

| Campo / Field | Descrição / Description | Tipo / Type |
| :--- | :--- | :--- |
| `data` | Data e hora do retorno / Return date and time | `String` |
| `statusCode` | Código de status da requisição (200) / Request status code (200) | `Integer` |
| `msg` | Array contendo os resultados da busca / Array containing the search results | `Array<Object>` |
| `msg[].idEmp` | ID da Empresa / Company ID | `Integer` |
| `msg[].idEmitente` | ID do Emitente / Emitter ID | `Integer` |
| `msg[].docFiscal` | Documento (CPF/CNPJ) / Document | `String` |
| `msg[].tpEmitente` | Tipo de Emitente (1=Física, 2=Jurídica) / Emitter Type | `Integer` |
| `msg[].razaoSoc` | Razão Social / Legal Name | `String` |
| `msg[].nomeFant` | Nome Fantasia / Trade Name | `String` |
| `msg[].pais` | País / Country | `String` |
| `msg[].cepPrin` | CEP / Zip Code | `String` |
| `msg[].tipLog` | Tipo do Logradouro / Address Type | `String` |
| `msg[].logradouro` | Endereço / Address | `String` |
| `msg[].nrEnd` | Número / Number | `String` |
| `msg[].bairro` | Bairro / Neighborhood | `String` |
| `msg[].cidade` | Cidade / City | `String` |
| `msg[].uf` | Estado / State | `String` |
| `msg[].obs` | Observações / Observations | `String` |
| `msg[].situacao` | Situação (1=Ativo) / Status (1=Active) | `Integer` |
| `msg[].eMail` | E-mail | `String` |
| `msg[].inscEstadual` | Inscrição Estadual / State Registration | `String` |
