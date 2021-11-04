A nota fiscal de saída é um instrumento importante, por se tratar de uma formalização quanto a saída do produto e permitir gerar uma expedição.

### Envio de uma Nota Fiscal

**Objetivo / Goals**: Incluir uma nota fiscal de Saída / Send a invoice

**Endereço / Endpoint**: https://app.awmaterial.com.br/v2/nfs

**Método / Method**: POST

**Conteúdo a ser enviado / Payload**

* ambiente: Nome do ambiente do qual o cliente esta utilizando (Obrigatório) / Name of ambient that yout client is used (Required)
* nota: 
* > idEmp: Código da Empresa do qual a nota pertence (Obrigatório) - Integer / Company ID that this invoice will be able (Required) - Integer
* > nrNota: Numero da Nota fiscal (Obrigatório) - String / Invoice Number (Required) - String


### Cancelamento da Nota Fiscal

**Objetivo / Goals**: Cancelar uma nota fiscal de Saída / Cancel a invoice
**Endereço / Endpoint**: https://app.awmaterial.com.br/v2/nfs
**Método / Method**: DELETE