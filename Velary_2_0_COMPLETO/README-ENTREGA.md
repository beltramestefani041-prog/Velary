# VELARY 2.0 — Site PHP + MySQL 8.0 + Java/JDBC

Esta versão evolui o projeto fornecido, preservando as páginas, os estilos e o módulo Java. O alvo de integração é o servidor **MySQL Server 8.0 do Windows**, que já está ativo na máquina da estudante na porta `3306`. O XAMPP será usado para executar o Apache/PHP; o MySQL/MariaDB interno do XAMPP deve permanecer desligado para não disputar a porta.

## O que esta entrega contém

- Cadastro e login com nome, e-mail, data de nascimento opcional, foto opcional, fase de vida, senha e confirmação.
- Senhas armazenadas com `password_hash()`/bcrypt; login com `password_verify()`; alteração de senha dentro do perfil.
- Conta e perfil de saúde criados na mesma transação e relacionados por `usuario.idperfil_saude`.
- Sessão protegida, regeneração do identificador após login/cadastro, token CSRF e consultas preparadas.
- Acompanhamento persistente por conta: ciclo, sintomas, humor e diário emocional. Todas as leituras e gravações usam o `Chave` da conta autenticada.
- Acesso por fase de vida. O perfil **Primeira menstruação** vê conteúdos introdutórios, artigos e vídeos educativos selecionados e serviços de saúde. Páginas especializadas (SOP, endometriose, tentantes, gestação, climatério/menopausa, maturidade, vida sexual e Premium) exigem login e são bloqueadas para esse perfil no servidor, inclusive por acesso direto à URL.
- Biblioteca de artigos educativos e vídeos, com conteúdos especializados filtrados conforme o perfil.
- Localizador de UBS/postos, UPA 24 horas, hospitais, CAPS e farmácias por cidade. A busca abre um mapa externo; o Velary não armazena a localização nem confirma funcionamento em tempo real.
- Cartões de atendimento: SAMU 192 (24h), Ligue 180 (24h) e Polícia Militar 190 para risco imediato.
- Módulo Java 17/Maven/JDBC que autentica a mesma conta e opera nas mesmas quatro tabelas de acompanhamento.
- Diagnóstico PHP/PDO em `teste_conexao.php`.
- Novas demonstrações em slides sobre anatomia do útero, posições e variações anatômicas.
- Página de prevenção com vacina HPV, rastreamento do colo do útero e orientações para avaliação das mamas, com links oficiais.
- Acompanhamento gestacional com DUM, cálculo estimado de semanas/DPP e controle deslizante visual do desenvolvimento.
- Agenda de consultas e parceria com aceite da pessoa convidada; só consultas marcadas podem ser compartilhadas.

## 1. Preparar o site no XAMPP

1. Faça backup do banco `velary` pelo MySQL Workbench antes de testar cadastro/alterações.
2. Extraia este pacote em uma pasta de trabalho. Copie **somente o conteúdo da pasta `web/`** para `C:\xampp\htdocs\Velary_2_0\`. Ao final, o `index.php` deve estar em `C:\xampp\htdocs\Velary_2_0\index.php`.
3. Dentro de `C:\xampp\htdocs\Velary_2_0\config\`, copie `database.local.example.php` e renomeie a cópia para `database.local.php`.
4. Abra `database.local.php` no VS Code/Bloco de Notas e preencha a senha local do usuário MySQL. Use host `127.0.0.1`, porta `3306`, banco `velary`, usuário `root` (ou outro usuário com permissões necessárias). **Não envie esse arquivo nem a senha pelo chat.**
5. No XAMPP, inicie **somente o Apache**. Deixe o botão MySQL do XAMPP desligado. O serviço Windows `MySQL80` continua ligado e atende na porta `3306`.
6. Abra `http://localhost/Velary_2_0/teste_conexao.php`. O diagnóstico deve aprovar a conexão PDO, banco `velary`, tabelas principais, colunas `Chave` e `perfil_saude.fase_vida`.

### Configuração local do banco

Exemplo do conteúdo de `config/database.local.php` (preencha a senha somente no seu computador):

```php
<?php
return [
    'host' => '127.0.0.1',
    'port' => 3306,
    'dbname' => 'velary',
    'username' => 'root',
    'password' => 'COLOQUE_A_SENHA_LOCAL_AQUI',
];
```

O arquivo `database.local.php` já está no `.gitignore` e protegido pelo `.htaccess` da pasta `config/`. Não publique nem compartilhe a cópia preenchida.

## 2. Preparação do banco para as novas telas

A conferência feita no MySQL mostrou que as quatro tabelas de acompanhamento **já possuem `Chave` e chaves estrangeiras para `usuario`**. Não execute novamente `database/01_vincular_registros_a_usuario.sql`.

Execute uma única vez `database/00_PREPARAR_BANCO_VELARY_2_0.sql` no MySQL Workbench com o schema `velary` selecionado. O script: (a) acrescenta `perfil_saude.fase_vida` somente se ainda não existir; (b) cria as tabelas novas `velary_gestacao`, `velary_parceria` e `velary_consulta_agendada` somente se ainda não existirem. É uma migração aditiva, sem DROP, DELETE ou alteração dos registros antigos.

Não execute `BACKUP_VELARY_ESTRUTURA.sql` nem scripts do laboratório no banco principal. O dump estrutural contém instruções de remoção/recriação de tabelas e não é uma migração.

## 3. Testar cadastro e login

1. Acesse `http://localhost/Velary_2_0/cadastro.php?criar=1`.
2. Cadastre uma conta de demonstração com e-mail que ainda não esteja no banco, senha de 8 a 72 caracteres e fase de vida correspondente.
3. Para validar a regra pedida, escolha **Primeira menstruação**. A conta deve ser criada e entrar no acompanhamento.
4. Teste sair e entrar novamente em `cadastro.php?login=1`.
5. Abra `Meu perfil`, altere a fase e teste a alteração de senha com a senha atual.
6. Para a demonstração, use dados fictícios. Não cadastre informações reais de saúde.

## 4. Testar persistência por usuária

1. Entre com a conta de demonstração.
2. Em `acompanhamento.php`, salve um ciclo, sintoma, humor e diário fictícios.
3. Atualize a página; os registros devem continuar aparecendo para a mesma conta.
4. Crie uma segunda conta de demonstração e confirme que ela não visualiza os registros da primeira.
5. Entre no Java com a mesma conta e consulte os registros. Depois crie um registro no Java e atualize o site para confirmar que ambos usam o mesmo schema.

## 5. Gestação, agenda e parceria

1. No perfil de uma conta de demonstração, selecione a fase `Gestação`.
2. Acesse `gravidez-acompanhamento.php` e informe uma DUM fictícia para validar o cálculo estimado da idade gestacional e da DPP. A equipe de pré-natal pode ajustar a datação.
3. Abra `consultas.php`, cadastre uma consulta fictícia e marque a opção de compartilhamento.
4. Em `parceiro.php`, convide uma segunda conta de demonstração pelo e-mail. A pessoa convidada entra com sua própria senha e aceita o convite; não existe envio automático de e-mail nesta versão.
5. Depois do aceite, a segunda conta só visualizará consultas que a titular marcou para compartilhar. O diário, os sintomas e o ciclo permanecem privados.

## 6. Java no IntelliJ IDEA

1. Abra `velary-java-integrado/pom.xml` no IntelliJ e use JDK 17 ou superior.
2. Na configuração de execução da classe `br.com.velary.Main`, adicione variáveis de ambiente:
   - `VELARY_DB_URL=jdbc:mysql://127.0.0.1:3306/velary?serverTimezone=America/Sao_Paulo&characterEncoding=UTF-8`
   - `VELARY_DB_USER=root`
   - `VELARY_DB_PASSWORD=sua_senha_local`
3. Execute `br.com.velary.Main` e entre com o mesmo e-mail e senha cadastrados no site.
4. O Java não chama uma API PHP: PHP (PDO) e Java (JDBC) conectam diretamente ao mesmo MySQL `velary`.

## 7. Limites importantes

- A integração é local. Não foi possível, neste ambiente de construção, conectar ao MySQL que roda no computador Windows da estudante. A conexão final, o cadastro e a persistência cruzada precisam ser validados no XAMPP/Workbench/IntelliJ dela.
- O mapa usa Google Maps Search para localizar categorias por cidade; resultados, horários e disponibilidade precisam ser confirmados diretamente com cada unidade. Não afirmamos que uma unidade específica funciona 24 horas sem fonte oficial.
- SAMU 192: serviço gratuito, 24 horas, todos os dias, conforme Ministério da Saúde: https://www.gov.br/saude/pt-br/composicao/saes/samu-192/
- Ligue 180: serviço gratuito, 24 horas, todos os dias, conforme Ministério das Mulheres: https://www.gov.br/mulheres/pt-br/ligue180
- 190 deve ser acionado em situação de emergência policial ou risco imediato.
- O Velary é educativo e não fornece diagnóstico nem substitui atendimento profissional. Utilize dados fictícios na apresentação acadêmica.

## 8. Arquivos principais

- Site PHP: pasta `web/`.
- Conexão PDO: `web/config/database.php` e modelo `web/config/database.local.example.php`.
- Sessão, CSRF, fase de vida e controle de acesso: `web/includes/app.php`.
- Cadastro/login: `web/cadastro.php`.
- Acompanhamento com persistência: `web/acompanhamento.php`.
- Perfil e alteração de senha/fase: `web/perfil.php`.
- Temas e conteúdos: `web/temas.php`, `web/noticias.php`, `web/videos.php`.
- Serviços de saúde e contatos: `web/saude.php` (também acessível por `web/atendimento.php`).
- Migração única: `database/00_PREPARAR_BANCO_VELARY_2_0.sql`.
- Anatomia e demonstrações: `web/corpo.php`.
- Prevenção e exames: `web/prevencao.php`.
- Acompanhamento gestacional: `web/gravidez-acompanhamento.php`.
- Agenda compartilhável: `web/consultas.php`.
- Convites e aceite de parceria: `web/parceiro.php`.
- Java: `velary-java-integrado/`.
