Este Endpoint tem como objetivo controlar as operações de Pedido / This endpoint has to target operation control to the ORDER.

### Envio de um Pedido / Send Order

**Objetivo / Goals**: Incluir um Pedido de Venda / Send a order

**Endereço / Endpoint**: https://api2.monitor360.com.br/awmaterial/v2/pedido

**Método / Method**: POST

**Conteúdo a ser enviado / Payload**

* ambiente: Nome do ambiente do qual o cliente esta utilizando (Obrigatório) / Name of ambient that yout client is used (Required)
* pedido: 
>*  idEmp: Código da Empresa do qual a nota pertence (Obrigatório) - Integer / Company ID that this invoice will be able (Required)
>*  nrPedido: Numero do Pedido (Obrigatório) - String / Order Number (Required)
>*  idCli: Código do Cliente (Obrigatório) - Integer/ Client ID (Required)
>*  nomeCliente: Neste campo deve ser informado o CNPJ - String / Fiscal Document like CPF or CNPJ
>*  daEntrega: Data da Entrega (Obrigatório) - Date/ Delivery Date (Required)
>*  daFaturamento: Data em que a nota foi Faturada (Obrigatório) - Date/ Invoice Date (Required)
>*  daPedido: Data de emissão do pedido (Obrigatório) - Date/ Order Date Emission (Required)
>*  qtdSku: Quantidade de Itens (Obrigatório) - Integer/ Item Quantity (Required)
>*  qtdPc: Quantidade total de Peças (Obrigatório) - Decimal/ Total quantity of peaces (Required)
>*  codDepos: Código do Deposito (Obrigatório) - String / Warehouse (Required)
>*  obs: Observação - string/ Observation
>*  nrColeta: Id Coleta - string/ Pickup Id
>*  validaEstoque: Valida Estoque - boolean/ Check Storage
>*  cliente (Lista não obrigatória, porém se enviar estar atento aos requisitos obrigatórios)
>>*  nome: Razão social - String/ Client Name (Required) - String
>>*  endereco: Endereço - String/ Address (Required) - String
>>*  nrEnd: Numero do Endereço - String/ Address Number (Required) - String
>>*  cep: CEP - String/ Zipcode (Required) - String
>>*  bairro: Bairro - String/ Neighborhood (Required) - String
>>*  cidade: Cidade - String/ City (Required) - String
>>*  estado: Estado - String/ State (Required) - String
>>*  codigo: Código do Cliente - String/ Id Client (Required) - String
>*  itemPedido: 
>>*  nrEntrega: Numero da Entrega - String/ Delivery Number (Required) - String
>>*  seq: Sequencia do Item do Pedido (Obrigatório) - Integer/ Item sequence into Order (Required)
>>*  seqRec: Sequencia da recepção do Item no Pedido - Integer/ Item sequence receive into Invoice
>>*  codItem: Id do Produto (Obrigatório) - String / Product ID (Required)
>>*  lote: ID do LOTE (Obrigatório) - String / Lote ID (Required)
>>*  idUn: Unidade de Medida do Produto (Obrigatório) - String / Unit of measurement (Required)
>>*  qtd: Quantidade do Item (Obrigatório) - String / Amount (Required)
>>*  obsIt: Observação  - String / Observation
>*  volume (Lista não obrigatória, porém se enviar estar atento aos requisitos obrigatórios) 
>>*  seq: Sequencia do Item do Pedido (Obrigatório) - Integer/ Item sequence into Order (Required)
>>*  barcode: Código de barra do pacote - String / Barcode package
>>*  peso: peso (Obrigatório) - Float / Weight  (Required)
>>*  altura: altura (Obrigatório) - Float / Height  (Required)
>>*  largura: largura (Obrigatório) - Float / Width (Required)
>>*  comprimento: comprimento (Obrigatório) - Float / Length(Required)
>>*  obs: Observação  - String / Observation

**PAYLOAD**

`
{
    "ambiente": "ambiente",
    "pedido": [
        {
            "idEmp": 1,
            "nrPedido": "00074",
            "idCli": "002",
            "nomeCliente": "EVANDRO",
            "daEntrega": "2021-08-19",
            "daPedido": "2021-08-19",
            "qtdSku": "2",
            "qtdPc": "12",
            "obs": "OBS PEDIDO",
            "nrColeta": "516FP",
            "validaEstoque": true,
            "cliente": [
                {
                    "nome": "XXXXX",
                    "endereco": "XXXXXX",
                    "cep": "XXXXXX",
                    "nrEnd": "XXXXXX",
                    "bairro": "XXXXXX",
                    "cidade": "XXXXXX",
                    "estado": "XXXXXX"
                }
            ],
            "itemPedido": [
                {
                    "nrEntrega": "nr2",
                    "seq": "10",
                    "seqRec": "10",
                    "codItem": "XXX012",
                    "lote": "90hsfisufd",
                    "qtd": 5,
                    "idUn": "UN",
                    "obsIt": "OBS Item"
                },
                {
                    "nrEntrega": "nr2",
                    "seq": "20",
                    "seqRec": "20",
                    "codItem": "XXX013",
                    "lote": "90hsfisufd",
                    "qtd": 7,
                    "idUn": "UN",
                    "obsIt": "OBS Item"
                }
            ],
            "volume": [
                {
                    "seq": 1,
                    "barcode": "skdfhsdkjffkjlsdgfnskcvncxlkçjvl",
                    "peso": 0.000,
                    "altura": 0.000,
                    "largura": 0.001,
                    "comprimento": 0.001,
                    "chaveNfe": "111111111111111111111111111111111111111111111",
                    "obs": ""
                }
            ]
        }
    ]
}
`

**EXEMPLO DE CHAMADA / CALL EXAMPLE**

`

curl --location --request POST 'https://api2.monitor360.com.br/awmaterial/v2/pedido' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--header 'Authorization: Basic XXXXXX' \
--data-raw '<Conteudo no Formato json>'

`

**RETORNO DA API / RESPONSE**

`

{
    "data": "2021-11-05 20:08:56",
    "statusCode": 200,
    "msg": "Gravado com Sucesso"
}

`

* data: Data do retorno / Return date
* statusCode: semelhante ao HTTP Status Code, possiveis retorno / Like http status code, possible return:
> * 200: Sucesso / Sucess
> * 400: Erro no conteudo enviado / Bad Request
> * 500: Serviço indisponível / Unvailable
* msg: Descrição ou apoio quando erro 400 / Description or help when status code 400

### Busca Informações de um Pedido / Check Order Details

**Objetivo / Goals**: Buscar Informações de um Pedido de Venda / Check Order Details

**Endereço / Endpoint**: https://api2.monitor360.com.br/awmaterial/v2/pedido

**Método / Method**: GET

**Conteúdo a ser enviado / Payload**

* ambiente: Nome do ambiente do qual o cliente esta utilizando (Obrigatório) / Name of ambient that yout client is used (Required)
* pedido: 
>*  idEmp: Código da Empresa do qual a nota pertence (Obrigatório) - Integer / Company ID that this invoice will be able (Required)
>*  nrPedido: Numero do Pedido (Obrigatório) - String / Order Number (Required)
>*  idCli: Código do Cliente (Obrigatório) - Integer/ Client ID (Required)

**PAYLOAD**
`

{

    "ambiente": "ambiente",
    "pedido":[
        {
            "idEmp": 1,
            "nrPedido":"471",
            "idCli":"1204"
        },
        {
            "idEmp": 1,
            "nrPedido":"465",
            "idCli":"1802"
        }
    ]

}

`

**EXEMPLO DE CHAMADA / CALL EXAMPLE**

`

curl --location --request GET 'https://api2.monitor360.com.br/awmaterial/v2/pedido' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--header 'Authorization: Basic XXXXXX' \
--data-raw '<Conteudo no Formato json>'

`

**RETORNO DA API / RESPONSE**

`

{

    "data": "2021-11-05 20:08:56",
    "statusCode": 200,
    "msg": [
        {
            "idEmp": "1",
            "idPedido": "471",
            "idCli": "1204",
            "totalSku": 7,
            "totalPecas": 3438,
            "pesoTotal": 1711.9360000000001,
            "cubagemTotal": 4.6790400000000005,
            "totalVolume": "273",
            "picking": "Realizado",
            "packing": "Realizado",
            "expedicao": "Em aberto",
            "itens": [
                {
                    "sku": "700001",
                    "lote": null,
                    "qtdSolicitada": "800.00",
                    "qtdSeparada": "800.0000",
                    "sitPic": "Realizado",
                    "sitPac": "Realizado",
                    "sitExp": "Em aberto",
                    "pesoItem": "0.372",
                    "pesoTotalItem": "297.6000000",
                    "cubagemItem": "0.00192000",
                    "cubagemTotal": 1.536
                },
                {
                    "sku": "700002",
                    "lote": null,
                    "qtdSolicitada": "750.00",
                    "qtdSeparada": "750.0000",
                    "sitPic": "Realizado",
                    "sitPac": "Realizado",
                    "sitExp": "Em aberto",
                    "pesoItem": "0.368",
                    "pesoTotalItem": "276.0000000",
                    "cubagemItem": "0.00192000",
                    "cubagemTotal": 1.44
                },
                ...
            ]
        }
    ]
}

`

* data: Data do retorno / Return date
* statusCode: semelhante ao HTTP Status Code, possiveis retorno / Like http status code, possible return:
> * 200: Sucesso / Sucess
> * 400: Erro no conteudo enviado / Bad Request
> * 500: Serviço indisponível / Unvailable
* msg: Descrição ou apoio quando erro 400 / Description or help when status code 400

