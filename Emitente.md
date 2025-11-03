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

**EXEMPLO DE PAYLOAD / PAYLOAD EXAMPLE**
```json
{
    "ambiente": "wms_century",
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

curl --location --request POST '[https://app.awmaterial.com.br/api/v2/emitente](https://app.awmaterial.com.br/api/v2/emitente)' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--header 'Authorization: Basic XXXXXX' \
--data-raw '{
    "ambiente": "wms_century",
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
