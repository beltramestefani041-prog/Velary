# VELARY

<p align="center">
  <img src="img/logovelary.png" width="420" alt="Logo do Velary">
</p>

Plataforma digital de educação e acompanhamento da saúde feminina, desenvolvida como Projeto Integrador do curso de Análise e Desenvolvimento de Sistemas (ADS), no Senac Paraná.

O VELARY reúne recursos de informação, educação e acompanhamento da saúde feminina, abordando diferentes fases da vida e promovendo o acesso ao conhecimento de maneira acessível.

> **Estado do projeto:** protótipo acadêmico. O site e a aplicação Java funcionam separadamente, sem integração entre as páginas web e o banco de dados MySQL. O conteúdo é educativo e não substitui a orientação de profissionais de saúde.

## O que há no repositório

### Site VELARY

O site é desenvolvido com HTML, CSS e JavaScript. Suas páginas abordam temas como primeiro ciclo e menarca, tentantes e fertilidade, gestação, endometriose, SOP, saúde integral, vida sexual, climatério e maturidade.

Também apresenta telas de perfil, acompanhamento, atendimento preventivo, artigos, vídeos e navegação por temas.

Algumas telas representam fluxos de demonstração ou conceitos em desenvolvimento. Em particular, `assistente.html` está identificado como "em preparação", e `premium.html` apresenta propostas para uma possível versão premium.

### Aplicação Java

A aplicação Java é executada em console e reúne dois módulos principais:

- **Acompanhamento de saúde:** gerenciamento de ciclo menstrual, sintomas, humor e diário emocional.
- **Catálogo educativo:** gerenciamento de fases da saúde e conteúdos educativos associados.

O desenvolvimento utiliza Java 17, Maven, JDBC e MySQL.

A aplicação aplica conceitos de programação orientada a objetos e os padrões arquiteturais MVC (Model-View-Controller) e DAO (Data Access Object).

As operações CRUD incluem cadastro, consulta, atualização e exclusão de registros.

### Arquitetura e organização

O código-fonte está organizado em pacotes, com separação de responsabilidades:

- `model/`: classes que representam as entidades do sistema.
- `view/`: menus e interfaces de interação com o usuário.
- `controller/`: intermediação entre a interface e o acesso aos dados.
- `dao/`: operações de acesso e persistência dos dados.
- `config/`: configurações e conexão com o banco de dados.
- `resources/`: scripts SQL e demais recursos da aplicação.

### Banco de dados

O sistema utiliza MySQL para persistência dos dados.

No módulo de catálogo educativo, destacam-se duas tabelas relacionadas:

- `fase_saude`: armazena as fases da saúde feminina.
- `conteudo_educativo`: armazena conteúdos associados às fases.

A relação é estabelecida pela chave estrangeira `fase_id`, que referencia o campo `id` da tabela `fase_saude`.

As duas tabelas possuem CRUD completo, respeitando as regras de integridade referencial do banco de dados.

O script de criação dessas tabelas está disponível em:

`src/main/resources/mysql/schema.sql`

## Abrir o Velary 2.0 no localhost

Com o Apache do XAMPP iniciado, acesse [Abrir o Velary 2.0](http://localhost/Velary_2_0_COMPLETO/Velary_2_0_COMPLETO/web/index.php). O endereço aponta para a pasta do projeto dentro de `C:\xampp\htdocs`.

Para usar os recursos ligados ao banco, inicie também o MySQL e siga o [guia de integração local](Velary_2_0_COMPLETO/INTEGRACAO-LOCAL-PRIMEIROS-PASSOS.md). O endereço `localhost` funciona somente no computador onde o XAMPP está rodando.

## Como executar o site

O site pode ser executado localmente utilizando um servidor estático.

Na pasta raiz do repositório, execute:

```bash
python -m http.server 8000
```

Depois, acesse:

`http://localhost:8000/`

Algumas telas utilizam fontes externas e a tela de perfil de saúde consulta a API pública do IBGE para carregar estados e municípios. Esses recursos dependem de conexão com a internet.

## Como executar a aplicação Java

### Requisitos

- JDK 17 ou superior.
- IntelliJ IDEA.
- MySQL Server.
- Dependências Maven.

### Configuração

1. Inicie o servidor MySQL.
2. Crie o banco de dados com o nome `velary`.
3. Execute o script SQL disponibilizado em `src/main/resources/mysql/schema.sql` para criar as tabelas do catálogo educativo.
4. Configure as variáveis de ambiente `VELARY_DB_USER` e `VELARY_DB_PASSWORD` com as credenciais de acesso ao MySQL.

A aplicação também utiliza as demais tabelas necessárias ao módulo de acompanhamento de saúde, que devem estar disponíveis no banco `velary`.

### Execução pelo IntelliJ IDEA

1. Abra a pasta `velary-java-integrado` no IntelliJ IDEA.
2. Abra o arquivo `pom.xml` como projeto Maven.
3. Configure o JDK 17.
4. Verifique as dependências Maven.
5. Configure as credenciais do MySQL
