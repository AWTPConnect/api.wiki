# Webhooks

Este documento explica o que são Webhooks no contexto da nossa API, como ativá-los e como utilizá-los para integrações, incluindo um guia para a plataforma OMIE.

---

### Qual a diferença entre API e Webhook?

A principal diferença está em **quem inicia a comunicação**.

* **API (Consulta / Polling)**: Sua aplicação (o cliente) precisa **solicitar** os dados do servidor em intervalos regulares para saber se há algo novo. É como perguntar "Já chegou?" repetidamente.

* **Webhook (Notificação / Push)**: O servidor **envia** os dados para a sua aplicação automaticamente assim que um evento específico acontece. O servidor avisa "Chegou!". Sua aplicação apenas aguarda ser notificada.

No nosso caso, com Webhooks, seu sistema não precisa consultar nossa API. Em vez disso, quando um evento ocorre no seu sistema (ex: um novo pedido é criado), você o envia para uma URL de Webhook nossa, e nós o recebemos.

### Como ativar um Webhook?

Siga estes passos para configurar o envio de dados para o nosso WMS via Webhook:

1.  **Solicite a Liberação**: Entre em contato com a equipe da AWTP para solicitar a liberação do ambiente de Webhook.
2.  **Receba a URL**: A equipe da AWTP fornecerá uma URL única para você. A estrutura da URL será a seguinte:

    > `https://api2.monitor360.com.br/awmaterial/v2/webhook/{parte1}/{parte2}/{parte3}`
    >
    > * **{parte1}**: `ambiente` - O mesmo nome de ambiente que você utiliza para acessar o Admin e o Coletor.
    > * **{parte2}**: `Cód. Empresa` - O código da sua empresa que realizará os envios.
    > * **{parte3}**: `Entidade` - O tipo de dado que será enviado. Entidades disponíveis:
    >     * `produtos`
    >     * `saldo`
    >     * `pedido`
    >     * `nfe` (Nota Fiscal de Entrada)
    >     * `nfs` (Nota Fiscal de Saída)
    >     * `os` (Atividade / Ordem de Serviço)
    >
    > **Exemplo de URL final**:
    > ```text
    > [https://api2.monitor360.com.br/awmaterial/v2/webhook/awtp/1/produtos](https://api2.monitor360.com.br/awmaterial/v2/webhook/awtp/1/produtos)
    > ```

3.  **Configure e Alinhe**: Após a confirmação da nossa equipe, configure seu sistema para enviar requisições `POST` para a URL fornecida.
    > **IMPORTANTE:** É fundamental alinhar com a equipe da AWTP o layout exato do JSON que será enviado para cada entidade, garantindo que nosso sistema esteja preparado para interpretar os dados corretamente.

### Como enviar o conteúdo (Exemplo)

O envio é feito através de uma requisição `POST` com o `Content-Type` como `application/json`. O corpo da requisição (`payload`) deve conter os dados da entidade.

**EXEMPLO DE CHAMADA / CALL EXAMPLE** (`produtos`)
```bash
curl --location --request POST '[https://api2.monitor360.com.br/awmaterial/v2/webhook/awtp/1/produtos](https://api2.monitor360.com.br/awmaterial/v2/webhook/awtp/1/produtos)' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--data-raw '{
    "ambiente": "awtp",
    "produtos": [
        {
            "idEmp": 1,
            "idItem": "SKU-WEBHOOK-01",
            "descItem": "Produto enviado via Webhook",
            "ativo": true,
            "un": "UN",
            "peso": 1.5,
            "altura": 0.2,
            "largura": 0.15,
            "comprimento": 0.1
        }
    ]
}'
```

### Qual a resposta esperada?

Após o envio, a AWTP retornará uma resposta imediata confirmando o recebimento da sua transação.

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
    "data": "2025-09-24 23:58:25",
    "statusCode": 200,
    "msg": {
        "idTrans": "40ca10ce62da6788a245d0bb66271236",
        "status": "success"
    }
}
```

---

### Configurações para Integração com OMIE ERP

Para clientes que utilizam o ERP OMIE, estas são as URLs e configurações recomendadas para os Webhooks:

* **Pedido de Venda:**
    * **URL**: `https://api2.monitor360.com.br/awmaterial/v2/webhook/<ambiente>/<Cód. Empresa>/pedido`
    * **Habilitar as funções**: Incluir, Alterar e Alterar Etapa.

* **Produto:**
    * **URL**: `https://api2.monitor360.com.br/awmaterial/v2/webhook/<ambiente>/<Cód. Empresa>/produtos`
    * **Habilitar as funções**: Incluir e Alterar.

* **Pedido de Compra:**
    * **URL**: `https://api2.monitor360.com.br/awmaterial/v2/webhook/<ambiente>/<Cód. Empresa>/pedComp`
    * **Habilitar as funções**: Incluir, Alterar e Alterar Etapa.