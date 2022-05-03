**Objetivo / Goals**: cria ou altera um produto / Create ou update a product
**Endpoint**: https://api2.monitor360.com.br/awmaterial/v2/produtos

**Método / Method**: POST

**Conteúdo de envio / Request**:
* ambiente: Nome do Ambiente que o Cliente utiliza, será enviado por ele (_Obrigatório_) / Name of enviroment
* os: 
> * idEmp: Código da Empresa. (integer) / ID Company
> * barcode: Código Barras EAN do Produto (String) / Product Barcode EAN
> * idItem: Código do item (String) / SKU Product 
> * descItem: Descrição do Produto (String) / Product Description
> * ativo: Informa se o item esta ativo (boolean) / Info if product is active
> * peso: Peso (decimal) / Weight
> * altura: Altura (decimal) / Height
> * largura: Largura (decimal) / Width
> * comprimento: Comprimento (decimal) / Length
> * un: Unidade de Medida (String) / Unit of measurement
> * ncm: NCM (string) / Comum Mercosul Name (Code)
> * urlImg: URL das imagens (String) / URL Images

**PAYLOAD**:
`
{

    "ambiente": "ambiente",
     "produtos": [
        {
            "idEmp": 5,
            "barcode": "1234567890123",
            "idItem": "SKU 123",
            "descItem": "Desc API",
            "ativo": true,
            "peso": 2.300,
            "altura": 0.10,
            "largura": 0.25,
            "comprimento": 0.12,
            "un": "516FP",
            "ncm": "12345",
            "urlImg": "12345"
        }
    ]
}
`

**CHAMADA / REQUEST**:

`
curl --location --request POST 'https://api2.monitor360.com.br/awmaterial/v2/produtos' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--header 'Authorization: Basic XXXXXXXXXX' \
--data-raw '{
    "ambiente": "ambiente",
    "produtos": [
        {
            "idEmp": 5,
            "barcode": "1234567890123",
            "idItem": "SKU 123",
            "descItem": "Desc API",
            "ativo": true,
            "peso": 2.300,
            "altura": 0.10,
            "largura": 0.25,
            "comprimento": 0.12,
            "un": "516FP",
            "ncm": "12345",
            "urlImg": "12345"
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