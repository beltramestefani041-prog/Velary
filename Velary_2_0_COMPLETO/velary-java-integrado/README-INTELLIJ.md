# Velary Java — integração JDBC com o mesmo MySQL do PHP

## Requisitos
- JDK 17 ou superior.
- IntelliJ IDEA com suporte a Maven.
- MySQL ativo com o schema `velary`.
- A migração `../database/01_vincular_registros_a_usuario.sql` aplicada no banco principal.

## Abrir no IntelliJ
1. Abra a pasta `velary-java-integrado` ou diretamente o arquivo `pom.xml`.
2. Aguarde o Maven baixar o MySQL Connector/J e o jBCrypt.
3. Em **Run > Edit Configurations**, selecione a configuração de `br.com.velary.Main`.
4. Em **Environment variables**, informe os mesmos dados de conexão usados no PHP:
   - `VELARY_DB_URL=jdbc:mysql://127.0.0.1:3306/velary?serverTimezone=America/Sao_Paulo&characterEncoding=UTF-8`
   - `VELARY_DB_USER=seu_usuario_mysql`
   - `VELARY_DB_PASSWORD=sua_senha_mysql`
5. Execute `br.com.velary.Main`.
6. Entre com o mesmo e-mail e senha cadastrados na página `cadastro.php`.

O Java lê e grava nas tabelas `ciclo_menstrual`, `sintomas`, `humor` e `diario_emocional` do schema `velary`. As quatro operações são filtradas pela coluna `Chave`, que identifica a conta autenticada.

## Demonstração de integração cruzada
1. Cadastre uma conta na página PHP.
2. Grave um sintoma ou ciclo em `acompanhamento.php`.
3. Abra este projeto no IntelliJ, autentique-se com a mesma conta e escolha a opção de listagem correspondente.
4. Cadastre um novo registro pelo Java e atualize a tela PHP. O registro deve aparecer na lista da mesma conta.

A aplicação Java não cria banco ou tabelas e não executa `schema.sql` SQLite. O schema MySQL já existente é a fonte única dos dados.
