Para realizar a autenticação você tem que utilizar o Modo Basic Auth, informando o Login e senha. / To make authentication you need to use Basic Auth, put the login and password.

Este login e senha é fornecido pelo gestor do Sistema, solicitando a ele criar um Usuário do Coletor e relacionar o mesmo a qual empresa será utilizada. Para as integrações dentro do Header você terá que juntar login+senha e transformá-lo em base64. 

This login and password is provide for system manager. Request them to create a Coletor User and list the company tha could be used. Into the Header Integration you put login+password together in base64 mode.


### Exemplo:
Login: usuario
Senha: teste123

Resultado: dXN1YXJpb3Rlc3RlMTIz

Como declarar isto na integração / How to declare into integration:

`
--header 'Authorization: Basic YWRtaW46dGVzdGVu'`

---

### Usuário de integração / Integration user

Recomendamos um usuário exclusivo para a integração. No cadastro de usuários do WMS (Usuários → Editar → **Integração (API)**, opção disponível para o administrador geral):

* **Somente API** — o usuário não entra no coletor nem no painel; serve só para a API. / API-only user: cannot log in to the WMS screens.
* **API em todas as empresas da base** — a API aceita qualquer `idEmp` da base sem vincular empresa por empresa. Sem essa opção, o usuário precisa estar vinculado (ativo) à empresa consultada no saldo; caso contrário a resposta é `cod 52 — Usuário da integração sem acesso à empresa`. / Accepts any company of the environment.

A senha pode ser trocada pela tela normalmente: a API aceita a senha nova logo em seguida.
