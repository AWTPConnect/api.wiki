**Objetivo / Goals**: consultar o saldo de estoque disponível / read the balance available

**Endpoint**: https://api2.monitor360.com.br/awmaterial/v2/saldo

**Método / Method**: GET

**Conteúdo de envio / Request**:
* ambiente: Nome do Ambiente que o Cliente utiliza, será enviado por ele (_Obrigatório_) / Name of enviroment
* Saldo: 
> * codItem_de: Filtro utilizado, para informar o código de item inicial. (String) / Filter could be used put initial sku product
> * codItem_ate: Filtro utilizado, para informar o código de item Final. (String) / Filter could be used put final sku product
> * data_de: Filtro utilizado, para informar o data inicial referente a ultima movimentação daquele Item. (Datetime) / Filter could be used put initial date the last moviment od the product
> * data_ate: Filtro utilizado, para informar o data inicial referente a ultima movimentação daquele Item. (Datetime) / Filter could be used put final date the last moviment od the product
> * reg_pag: Filtro utilizado, para definir os registros por paginas (Caso não informado será retornado 300 registros por pagina). (Integer) / Register per page
> * pag: Filtro utilizado, para definir a pagina da qual você esta lendo (_Obrigatório_). (Integer) / Number Page

**PAYLOAD**:
`
{

    "ambiente": "ambiente",
    "saldo":[
        {
            "codItem_de":"",
            "codItem_ate":"ZZZZZZZ",
            "data_de": "2021-01-01 01:00:01",
            "date_ate": "2021-12-01 24:01:01",
            "reg_pag": 10,
            "pag": 1
        }
    ]
}
`

**CHAMADA / REQUEST**:

`

curl --location --request GET 'https://api2.monitor360.com.br/awmaterial/v2/saldo'

--header 'Content-Type: application/json' 

--header 'Accept: application/json' 

--header 'Authorization: Basic xxxxxxx' 

--data-raw '{
    "ambiente": "ambiente",
    "saldo":[
        {
            "codItem_de":"",
            "codItem_ate":"ZZZZZZZ",
            "data_de": "2021-01-01 01:00:01",
            "date_ate": "2021-12-01 24:01:01",
            "reg_pag": 10,
            "pag": 1
        }
    ]
}'

`

**Retorno /Response**:

`
{

    "data": "2021-11-04 16:15:59",
    "statusCode": 200,
    "msg": [
        {
            "company": "156",
            "sku": "EX01968",
            "barcode": "7899101038112",
            "position": "9 22 0 26",
            "warehouse": "MOT",
            "qaunt": "2.0000",
            "alocation": "0000000000000000.0000",
            "serie": "",
            "lote": "",
            "pallet": null,
            "lastEntry": "2021-06-28"
        },
        {
            "company": "156",
            "sku": "EX04413",
            "barcode": "7898179500075",
            "position": "CH1",
            "warehouse": "CH1",
            "qaunt": "1.0000",
            "alocation": "0000000000000000.0000",
            "serie": "",
            "lote": "",
            "pallet": null,
            "lastEntry": "2021-10-15"
        }
    ]
}
`