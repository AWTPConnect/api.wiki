**Objetivo / Goals**: enviar uma atividade para ser criada / send a activite to do it
**Endpoint**: https://api2.monitor360.com.br/awmaterial/v2/os

**Método / Method**: POST

**Conteúdo de envio / Request**:
* ambiente: Nome do Ambiente que o Cliente utiliza, será enviado por ele (_Obrigatório_) / Name of enviroment
* os: 
> * idEmp: Código da Empresa. (integer) / ID Company
> * codItem: Código do item (String) / SKU Product 
> * qtd: Quantidade a ser realizada (decimal) / Amount to be move
> * idAtiv: ID da atividade a ser realizada (string) / Activit ID to be done
> > * SEP - SEPARAÇÃO
> > * ARM - ARMAZENAGEM
> > * REP - TRANSFERENCIA
> * idUnid: Código da Unidade de Medida (String) / United Measure
> * posOrig: Posição de Origem do produto. Esta informação deve ser enviada quando existir o Report de Produção (string) / Original Position. This data will be send when exist producting report
> * user: Usuario (string) / User
> * depOrig: Depósito origem do produto (String) / Original Warehouse
> * depDest: Depósito Destino do produto (String) / Destiny Warehouse
> * lote: Lote (string) / Lote
> * dtValidLote: Data de Validade do Lote (date) / Valid Date Lote
> * serie: Numero de Série do produto (string) / Serial Number of Product
> * pedido: Numero do Pedido (string) / Order number
> * etiqueta: Código de barra da Etiqueta (string) / Barcode layer

**PAYLOAD**:
`
{
    "ambiente": "ambiente",
    "os": [
        {
            "idEmp": 1,
            "codItem": "157.148.5C",
            "qtd": 122.0,
            "idAtiv": "SEP",
            "idUnid": "UN",
            "posOrig": "ACA1",
            "posDest": "ACA1",
            "user": "admin",
            "depOrig": "61",
            "depDest": "61",
            "lote": "20210819",
            "dtValidLote": "2022-01-01",
            "serie": "20210819",
            "pedido": "PPP3234",
            "etiqueta": "ET1",
            "diamExt": "12.700",
            "diamExt2": "0.000",
            "espessura": "0.900",
            "matPrima": null,
            "fabricante": null,
            "barcode": null,
            "sitInsp": null,
            "comprimento": "6000.000",
            "data": "2023-03-29",
            "nrNf": null,
            "situacaoInspecao": null
        }
    ]
}
`

**CHAMADA / REQUEST**:

`
curl --location --request POST 'https://api2.monitor360.com.br/awmaterial/v2/os' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--header 'Authorization: Basic XXXXXXXXXX' \
--data-raw '{
    "ambiente": "AMBIENTE",
    "os":[
        {
            "idEmp": 1,
            "codItem":"157.148.5C",
            "qtd":122.0,
            "idUnid": "UN",
            "posOrig": "ACA1",
            "posDest": "ACA1",
            "user": "admin",
            "depOrig": "61",
            "depDest": "61",
            "lote": "20210819",
            "dtValidLote": "2022-01-01",
            "serie": "20210819",
            "pedido": "PPP3234",
            "etiqueta": "ET1"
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
    ]
}
`