### Qual a diferença entre API e webhook?

Então qual é a diferença? A diferença é que o cliente consome a API REST do servidor diretamente por meio de requisições HTTP, enquanto que os WebHooks são requisições HTTP das quais o cliente deve aguardar.

***
### Como ativar webhook?

1. Solicite à equipe da AWTP liberar o ambiente de WEBHOOK
2. À equipe da AWTP enviará uma URL da qual você pode utilizar. Tal como: https://app.awmaterial.com.br/v2/webhook/parte1/parte2/parte3
> * parte1: Ambiente, este ambiente é o mesmo do qual utiliza para acessar seu ambiente Admin e Coletor
> * parte2: Código da Empresa que esta realizando os envios
> * parte3: Entidade do qual deseja realizar os envios. Entidades existentes:
> > * produtos
> > * saldo
> > * pedido
> > * nfe - Nota Fiscal de Entrada
> > * nfs - Nota Fiscal de Saída
> > * os - Atividade
> * Exemplo: https://app.awmaterial.com.br/v2/webhook/awtp/1/produto
3. Após receber o OK da Equipe da AWTP, basta configurar em seu sistema ou em sua operação que a AWTP receberá as informações.
**IMPORTANTE: ** Após o envio das informações é importante alinhar com a AWTP o que será enviado, de forma que a AWTP possa preparar a leitura dos conteudos

### Como enviar o conteúdo:

`curl --location --request POST 'https://app.awmaterial.com.br/v2/webhook/awtp/1/produtos' \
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
}'`