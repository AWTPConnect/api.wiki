**Objetivo**: consultar o saldo de estoque disponível

**Endereço**: https://app.awmaterial.com.br/v2/saldo

**Método**: GET

**Conteúdo de envio**:
* ambiente: Nome do Ambiente que o Cliente utiliza, será enviado por ele (_Obrigatório_)
* Saldo: 
> * codItem_de: Filtro utilizado, para informar o código de item inicial. Este conteúdo deve ser do tipo String
> * codItem_ate: Filtro utilizado, para informar o código de item Final. Este conteúdo deve ser do tipo String
> * data_de: Filtro utilizado, para informar o data inicial referente a ultima movimentação daquele Item. Este conteúdo tem que ser do tipo datetime.
> * data_ate: Filtro utilizado, para informar o data inicial referente a ultima movimentação daquele Item. Este conteúdo tem que ser do tipo datetime.
> * reg_pag: Filtro utilizado, para definir os registros por paginas (Caso não informado será retornado 300 registros por pagina). Este campo tem que ser do tipo Inteiro
> * pag: Filtro utilizado, para definir a pagina da qual você esta lendo (_Obrigatório_). Este campo tem que ser do tipo Inteiro

Exemplo do Json:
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

Exemplo de uma chamada cUrl (Request):
`
curl --location --request GET 'https://app.awmaterial.com.br/v2/saldo' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--header 'Authorization: Basic YWRtaW46dGVzdGVu' \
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

Retorno da chamada (Response):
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