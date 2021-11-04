**Objetivo**: consultar o saldo de estoque disponível
**Endereço**: https://app.awmaterial.com.br/v2/saldo
**Método**: GET

**Conteúdo de envio**:
* ambiente: Nome do Ambiente que o Cliente utiliza, será enviado por ele (_Obrigatório_)
* Saldo: 
> * codItem_de: Filtro utilizado, para informar o código de item inicial
> * codItem_ate: Filtro utilizado, para informar o código de item Final
> * data_de: Filtro utilizado, para informar o data inicial referente a ultima movimentação daquele Item
> * data_ate: Filtro utilizado, para informar o data inicial referente a ultima movimentação daquele Item
> * reg_pag: Filtro utilizado, para definir os registros por paginas (Caso não informado será retornado 300 registros por pagina)
> * pag: Filtro utilizado, para definir a pagina da qual você esta lendo (_Obrigatorio_)