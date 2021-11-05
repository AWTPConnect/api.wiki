Para realizar a autenticação você tem que utilizar o Modo Basic Auth, informando o Login e senha. / To make authentication you need to use Basic Auth, put the login and password.

Este login e senha é fornecido pelo gestor do Sistema, solicitando a ele criar um Usuário do Coletor e relacionar o mesmo a qual empresa será utilizada. Para as integrações dentro do Header você terá que juntar login+senha e transformá-lo em base64. 

This login and password is provide for system manager. Request them to create a Coletor User and relantion to the company tha could be used. Into the Header Integration you put login+password together in base64 mode.


### Exemplo:
Login: usuario
Senha: teste123

Resultado: dXN1YXJpb3Rlc3RlMTIz

Como declarar isto na integração / How to declare into integration:

`
--header 'Authorization: Basic YWRtaW46dGVzdGVu'`