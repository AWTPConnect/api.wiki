Para realizar a autenticação você tem que utilizar o Modo Basic Auth, informando o Login e senha.

Este login e senha é fornecido pelo gestor do Sistema, solicitando a ele criar um Usuário do Coletor e relacionar o mesmo a qual empresa será utilizada. Para as integrações dentro do Headear você terá que juntar login+senha e transformá-lo em base64. 

### Exemplo:
Login: usuario
Senha: teste123

Resultado: dXN1YXJpb3Rlc3RlMTIz

Como declarar isto na integração:

`
--header 'Authorization: Basic YWRtaW46dGVzdGVu'`