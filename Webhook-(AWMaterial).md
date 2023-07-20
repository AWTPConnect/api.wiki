### Qual a diferença entre API e webhook?

Então qual é a diferença? A diferença é que o cliente consome a API REST do servidor diretamente por meio de requisições HTTP, enquanto que os WebHooks são requisições HTTP das quais o cliente deve aguardar.

***
### Como ativar webhook?

1. Solicite à equipe da AWTP liberar o ambiente de WEBHOOK
2. À equipe da AWTP enviará uma URL da qual você pode utilizar. Tal como: https://api2.monitor360.com.br/awmaterial/v2/webhook/parte1/parte2/parte3
> * parte1: Ambiente, este ambiente é o mesmo do qual utiliza para acessar seu ambiente Admin e Coletor
> * parte2: Código da Empresa que esta realizando os envios
> * parte3: Entidade do qual deseja realizar os envios. Entidades existentes:
> > * produtos
> > * saldo
> > * pedido
> > * nfe - Nota Fiscal de Entrada
> > * nfs - Nota Fiscal de Saída
> > * os - Atividade
> * Exemplo: https://api2.monitor360.com.br/awmaterial/v2/webhook/awtp/1/produto
3. Após receber o OK da Equipe da AWTP, basta configurar em seu sistema ou em sua operação que a AWTP receberá as informações.
**IMPORTANTE: ** Após o envio das informações é importante alinhar com a AWTP o que será enviado, de forma que a AWTP possa preparar a leitura dos conteudos

### Como enviar o conteúdo:

`
curl --location --request POST 'https://api2.monitor360.com.br/awmaterial/v2/webhook/awtp/1/produtos' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
    "ambiente": "awtp",
    "produtos":[
        {
            "idEmp": 1,
            "nrPedido":"471",
            "idCli":"1204"
        }
    ]
}'
`

### Qual a resposta esperada:
A aplicação que envia as informações receberá:
* data: Data em que a transação foi recebida
* statusCode: Código do resultado da transação:
> * 200 = Sucesso, conteudo Recebido
> * 400 = Problemas no envio (Pode ser conteúdo, tipo ou formato errado)
> * 500 = Problemas no servidor da AWTP, por gentileza informar à AWTP por meio da abertura de um chamado ou contato com um dos executivos
* msg: Neste conteúdo receberá o idTrans, sendo um identificador Único da chamada, utilizado para que possa conferir se o mesma foi processada ou não. Além deste ID receberá um status e informações adicionais.

`
{
    "data": "2022-03-28 21:50:05",
    "statusCode": 200,
    "msg": {
        "idTrans": "40ca10ce62da6788a245d0bb66271236",
        "status": "success"
    }
}
`

### Quais são as configurações necessário para configurar no OMIE:

* Pedido de Venda: https://api2.monitor360.com.br/awmaterial/v2/webhook/< ambiente >/<Cód. Empresa>/pedido 
> * Habilitar as funções de Incluir, alterar e alterar etapa

* Produto: https://api2.monitor360.com.br/awmaterial/v2/webhook/< ambiente >/<Cód. Empresa>/produto 
> * Habilitar as funções de Incluir e alterar

* https://api2.monitor360.com.br/awmaterial/v2/webhook/< ambiente >/<Cód. Empresa>/pedComp
> * Habilitar as funções de Incluir, alterar e alterar etapa