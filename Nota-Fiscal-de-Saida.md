A nota fiscal de saída é um instrumento importante, por se tratar de uma formalização quanto a saída do produto e permitir gerar uma expedição.

### Envio de uma Nota Fiscal

**Objetivo / Goals**: Incluir uma nota fiscal de Saída / Send a invoice

**Endereço / Endpoint**: https://app.awmaterial.com.br/v2/nfs

**Método / Method**: POST

**Conteúdo a ser enviado / Payload**

* ambiente: Nome do ambiente do qual o cliente esta utilizando (Obrigatório) / Name of ambient that yout client is used (Required)
* nota: 
>*  idEmp: Código da Empresa do qual a nota pertence (Obrigatório) - Integer / Company ID that this invoice will be able (Required) - Integer
>*  nrNota: Numero da Nota fiscal (Obrigatório) - String / Invoice Number (Required) - String
>*  serie: Serie da Nota fiscal (Obrigatório) - String / Invoice Serie (Required) - String
>*  idCliente: Código do Cliente (Obrigatório) - Integer/ Client ID (Required) - String
>*  nrEmbarque: Numero do Embarque da Nota - String / Boarding Number - String
>*  nrPedido: Numero do Pedido de Venda (Obrigatório) - String / Order Number (Required) - String
>*  daFaturamento: Data em que a nota foi Faturada (Obrigatório) - Date/ Invoice Date (Required) - String
>*  daEmissao: Data de emissão da Nota (Obrigatório) - Datw/ Invoice Date Emission (Required) - String
>*  naturOperacao: Natureza de Operação (Obrigatório) - String / Operation Nature (Required) - String
>*  chaveNfe: Chave da Nota fiscal (Obrigatório) - String / Invoice Key (Required) - String
>*  daAutNfe: Data da autorização da Nota - Date/ Invoice Key Date (Required) - String
>*  vlTotalNf: Valor total da Nota (Obrigatório) - Decimal/ Total value Invoice  - Decimal
>*  vlIpi: Valor Total de IPI (Obrigatório) - Decimal/ Total IPI Value Invoice  - Decimal
>*  vlIcms: Valor Total de ICMS (Obrigatório) - Decimal/ Total ICMS Value Invoice  - Decimal
>*  itemNota: 
>>*  idProduto: Serie da Nota fiscal (Obrigatório) - String / Invoice Serie (Required) - String
>>*   vlTotalNf: Serie da Nota fiscal (Obrigatório) - String / Invoice Serie (Required) - String


### Cancelamento da Nota Fiscal

**Objetivo / Goals**: Cancelar uma nota fiscal de Saída / Cancel a invoice
**Endereço / Endpoint**: https://app.awmaterial.com.br/v2/nfs
**Método / Method**: DELETE