A nota fiscal de saída é um instrumento importante, por se tratar de uma formalização quanto a saída do produto e permitir gerar uma expedição.

### Envio de uma Nota Fiscal

**Objetivo / Goals**: Incluir uma nota fiscal de Saída / Send a invoice

**Endereço / Endpoint**: https://app.awmaterial.com.br/v2/nfs

**Método / Method**: POST

**Conteúdo a ser enviado / Payload**

* ambiente: Nome do ambiente do qual o cliente esta utilizando (Obrigatório) / Name of ambient that yout client is used (Required)
* nota: 
> idEmp: Código da Empresa do qual a nota pertence (Obrigatório) - Integer / Company ID that this invoice will be able (Required) - Integer
> nrNota: Numero da Nota fiscal (Obrigatório) - String / Invoice Number (Required) - String
> serie: Serie da Nota fiscal (Obrigatório) - String / Invoice Serie (Required) - String
> idCliente: Código do Cliente (Obrigatório) - Integer/ Client ID (Required) - String
> nrEmbarque: Serie da Nota fiscal - String / Invoice Serie  - String
> nrPedido: Serie da Nota fiscal (Obrigatório) - String / Invoice Serie (Required) - String
> daFaturamento: Serie da Nota fiscal (Obrigatório) - Date/ Invoice Serie (Required) - String
> daEmissao: Serie da Nota fiscal (Obrigatório) - Datw/ Invoice Serie (Required) - String
> naturOperacao: Serie da Nota fiscal (Obrigatório) - String / Invoice Serie (Required) - String
> chaveNfe: Serie da Nota fiscal (Obrigatório) - String / Invoice Serie (Required) - String
> daAutNfe: Serie da Nota fiscal (Obrigatório) - Date/ Invoice Serie (Required) - String
> vlTotalNf: Serie da Nota fiscal (Obrigatório) - Decimal/ Invoice Serie (Required) - String
> vlIpi: Serie da Nota fiscal (Obrigatório) - Decimal/ Invoice Serie (Required) - String
> vlIcms: Serie da Nota fiscal (Obrigatório) - Decimal/ Invoice Serie (Required) - String
> itemNota: 
> > idProduto: Serie da Nota fiscal (Obrigatório) - String / Invoice Serie (Required) - String
>>  vlTotalNf: Serie da Nota fiscal (Obrigatório) - String / Invoice Serie (Required) - String


### Cancelamento da Nota Fiscal

**Objetivo / Goals**: Cancelar uma nota fiscal de Saída / Cancel a invoice
**Endereço / Endpoint**: https://app.awmaterial.com.br/v2/nfs
**Método / Method**: DELETE