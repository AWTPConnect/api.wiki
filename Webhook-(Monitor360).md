# Webhooks (Monitor 360)

Este documento explica como utilizar Webhooks para enviar dados de plataformas externas (ERP, E-commerce, etc.) para o sistema Monitor 360 da AWTP.

---

### Qual a diferença entre API e Webhook?

A principal diferença está em **quem inicia a comunicação**.

* **API (Consulta / Polling)**: Sua aplicação (o cliente) precisa **solicitar** os dados do servidor em intervalos regulares para saber se há algo novo. É como perguntar "Já chegou?" repetidamente.

* **Webhook (Notificação / Push)**: O servidor **envia** os dados para a sua aplicação automaticamente assim que um evento específico acontece. Neste caso, quando um evento ocorre no seu sistema (ex: um novo pedido é criado), você o envia para uma URL de Webhook nossa, e nós o recebemos.

### Como ativar um Webhook?

Siga estes passos para configurar o envio de dados para o nosso WMS via Webhook:

1.  **Solicite a Liberação**: Entre em contato com a equipe da AWTP para solicitar a liberação do ambiente de Webhook do Monitor 360.
2.  **Receba a URL**: A equipe da AWTP fornecerá uma URL única para você. A estrutura da URL será a seguinte:

    > `https://api2.monitor360.com.br/awmaterial/v2/webhook/{parte1}/{parte2}/{parte3}`
    >
    > * **{parte1}**: `Cód. Empresa` - O código da sua empresa que realizará os envios.
    > * **{parte2}**: `Entidade` - O tipo de dado que será enviado (ex: `saldo`, `pedido`, `produtos`, `nfe`, `nfs`).
    > * **{parte3}**: `Plataforma` - A plataforma de origem da requisição (ex: `Varejonline`, `VTEX`, `OMIE`, `SAP`, `PROTHEUS`).
    >
    > **Exemplo de URL final**:
    > ```text
    > [https://api.monitor360.com.br/webHook/0/pedido/vtex](https://api.monitor360.com.br/webHook/0/pedido/vtex)
    > ```
    > > **Atenção:** A URL exata (domínio e caminho) será confirmada pela equipe da AWTP no momento da ativação.

3.  **Configure e Alinhe**: Após a confirmação da nossa equipe, configure seu sistema para enviar requisições `POST` para a URL fornecida.
    > **IMPORTANTE:** É fundamental alinhar com a equipe da AWTP o layout exato do JSON que será enviado para cada entidade, garantindo que nosso sistema esteja preparado para interpretar os dados corretamente.

### Como enviar o conteúdo (Exemplo)

O envio é feito através de uma requisição `POST` com o `Content-Type` como `application/json`. O corpo da requisição (`payload`) deve conter os dados da entidade.

**EXEMPLO DE CHAMADA / CALL EXAMPLE** (para a entidade `pedido`)
```bash
curl --location --request POST '[https://api.monitor360.com.br/webHook/0/pedido/vtex](https://api.monitor360.com.br/webHook/0/pedido/vtex)' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--data-raw '{
    "ambiente": "awtp",
    "pedido": [
        {
            "idEmp": 1,
            "nrPedido": "471",
            "idCli": "1204"
        }
    ]
}'
```

### Qual a resposta esperada?

Após o envio, o Monitor 360 retornará uma resposta imediata confirmando o recebimento da sua transação.

| Campo / Field | Descrição / Description                                                              | Tipo / Type     |
| ------------- | ------------------------------------------------------------------------------------ | --------------- |
| `data`        | Data e hora em que a transação foi recebida / Date and time the transaction was received | `String`        |
| `statusCode`  | Código de status da transação / Transaction status code                              | `Integer`       |
| `msg`         | Objeto contendo o ID único da transação e o status. / Object containing the unique transaction ID and status. | `Object`        |
| `msg.idTrans` | Identificador Único da chamada, usado para rastrear o processamento. / Unique call identifier, used to track processing. | `String`        |
| `msg.status`  | Status do recebimento (`success` ou `error`). / Receipt status.                      | `String`        |

> * **Status Code `200`**: **Sucesso**. O conteúdo foi recebido e enfileirado para processamento.
> * **Status Code `400`**: **Erro no Envio**. Verifique se o formato do JSON, o `Content-Type` ou os dados estão corretos.
> * **Status Code `500`**: **Erro no Servidor**. Por favor, informe à equipe da AWTP.

**EXEMPLO DE RETORNO / RESPONSE EXAMPLE**
```json
{
    "data": "2025-09-25 00:00:22",
    "statusCode": 200,
    "msg": {
        "idTrans": "40ca10ce62da6788a245d0bb66271236",
        "status": "success"
    }
}
```