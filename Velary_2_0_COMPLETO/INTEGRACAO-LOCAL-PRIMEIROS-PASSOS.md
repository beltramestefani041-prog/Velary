# VELARY 2.0 — instalação local (PHP + MySQL 8.0 + Java)

## O que já sabemos sobre o computador

- O servidor que contém o banco `velary` é o **MySQL Server 8.0.46 do Windows**.
- O serviço `MySQL80` está em execução e ocupa a porta `3306`.
- O MariaDB do XAMPP não deve ser iniciado, pois tentaria usar a mesma porta.
- Use o XAMPP para iniciar **somente o Apache**. Mantenha o botão MySQL do XAMPP desligado.
- As tabelas `ciclo_menstrual`, `sintomas`, `humor` e `diario_emocional` já foram conferidas: possuem a coluna `Chave` e as FKs para `usuario`. **Não execute novamente** `database/01_vincular_registros_a_usuario.sql`.

## 1. Instalar os arquivos do site

1. Extraia o ZIP `Velary_2_0_COMPLETO.zip` em uma pasta fora do `htdocs`, por exemplo `C:\Users\Stefani\Downloads\Velary_2_0_COMPLETO`.
2. Copie **o conteúdo da pasta `web`** para uma pasta nova chamada `C:\xampp\htdocs\Velary_2_0`.
3. Confira que este arquivo existe: `C:\xampp\htdocs\Velary_2_0\index.php`.
4. No XAMPP, clique em **Start somente no Apache**. Deixe o MySQL do XAMPP parado. O serviço `MySQL80` do Windows permanece ligado.

## 2. Configurar a conexão PHP sem compartilhar senha

1. Abra `C:\xampp\htdocs\Velary_2_0\config`.
2. Faça uma cópia de `database.local.example.php` e renomeie para `database.local.php`.
3. Abra a cópia no VS Code e preencha a senha do usuário MySQL que já funciona no PowerShell/Workbench.
4. Use `host=127.0.0.1`, `port=3306`, `dbname=velary`, `username=root` (ou o usuário local apropriado).
5. **Não envie a senha, o arquivo preenchido ou prints com credenciais.** O arquivo local está protegido pelo `.htaccess` e listado no `.gitignore`.

Exemplo do arquivo local:

```php
<?php
return [
    'host' => '127.0.0.1',
    'port' => 3306,
    'dbname' => 'velary',
    'username' => 'root',
    'password' => 'SENHA_PREENCHIDA_SOMENTE_NO_SEU_PC',
];
```

## 3. Preparar o banco para o Velary 2.0

1. Faça um backup completo do schema `velary` no MySQL Workbench antes da migração.
2. No Workbench, abra o arquivo `database/00_PREPARAR_BANCO_VELARY_2_0.sql` que ficou na pasta extraída do ZIP (fora do htdocs).
3. Confirme que o arquivo seleciona `USE velary;` — não altere para `velary_lab`.
4. Execute o script uma vez. Ele é aditivo: adiciona `perfil_saude.fase_vida` apenas se não existir e cria as três tabelas novas `velary_gestacao`, `velary_parceria` e `velary_consulta_agendada` apenas se ainda não existirem. Não contém `DROP`, `DELETE` ou limpeza dos registros antigos.
5. **Não execute** `BACKUP_VELARY_ESTRUTURA.sql`, `database/01_vincular_registros_a_usuario.sql` ou scripts de laboratório no banco principal.

## 4. Abrir o diagnóstico e testar cadastro/login

1. Acesse `http://localhost/Velary_2_0/teste_conexao.php`.
2. Confira que a conexão PDO, banco `velary`, colunas `Chave`, campo `perfil_saude.fase_vida` e as três tabelas novas aparecem como aprovadas.
3. Acesse `http://localhost/Velary_2_0/cadastro.php?criar=1`.
4. Use dados fictícios para criar uma conta de teste. Teste sair, entrar novamente e alterar a senha no perfil.
5. A senha é armazenada com `password_hash()`/bcrypt; não é salva em texto aberto.

## 5. Conferir as novas áreas

- `corpo.php`: slides de anatomia, posição do útero e variações anatômicas.
- `prevencao.php`: slides sobre HPV, rastreamento do colo do útero, mamografia e próximos passos quando um exame tem alteração.
- `gravidez-acompanhamento.php`: selecione a fase `Gestação` no perfil, informe a DUM fictícia e navegue pelo controle deslizante das semanas. A idade gestacional e a DPP são estimativas; a equipe de pré-natal pode ajustar a datação.
- `consultas.php`: registre uma consulta ou exame. Marque o checkbox para permitir compartilhamento com a parceria.
- `parceiro.php`: convide a pessoa pelo e-mail usado na conta Velary. Ela precisa entrar ou criar conta com esse e-mail e aceitar o convite. **Não há envio automático de e-mail nesta versão.**
- O parceiro só visualiza consultas marcadas para compartilhamento depois do aceite. O diário, sintomas, ciclo e demais dados continuam privados.
- `saude.php`: localizador por cidade de UBS/postos, UPA, hospitais e contatos de urgência. Confirme horário e endereço diretamente com a unidade; a busca externa não verifica funcionamento em tempo real.

## 6. Testar a persistência do acompanhamento

1. Entre com a conta fictícia e abra `acompanhamento.php`.
2. Registre ciclo, sintoma, humor e diário fictícios.
3. Atualize a página e confirme a persistência.
4. Crie uma segunda conta e confirme que ela não vê os registros da primeira.

## 7. Java no IntelliJ IDEA

1. Abra `velary-java-integrado/pom.xml` no IntelliJ com JDK 17 ou superior.
2. Na configuração de execução de `br.com.velary.Main`, configure:
   - `VELARY_DB_URL=jdbc:mysql://127.0.0.1:3306/velary?serverTimezone=America/Sao_Paulo&characterEncoding=UTF-8`
   - `VELARY_DB_USER` com seu usuário local do MySQL.
   - `VELARY_DB_PASSWORD` com a senha local do MySQL.
3. Execute `br.com.velary.Main` e entre com a mesma conta fictícia criada no site.
4. O Java e o PHP acessam diretamente o mesmo schema MySQL `velary` — PHP por PDO e Java por JDBC. O Java não chama uma API PHP.

## Limites desta entrega

- A validação sintática dos arquivos PHP foi realizada; os módulos JS novos também passaram na verificação de sintaxe.
- A conexão real ao MySQL do Windows não pode ser feita a partir deste ambiente de construção. O diagnóstico `teste_conexao.php` e o teste de gravação/leitura devem ser executados no XAMPP/Workbench/IntelliJ local.
- Convites de parceiro funcionam por conta e aceite; não existe serviço de e-mail configurado para disparar notificações.
- Comparações de tamanho do bebê são aproximadas e educativas, não medem o bebê. A Caderneta Brasileira da Gestante e o pré-natal são as referências.
- Conteúdo educativo não substitui diagnóstico, rastreamento individual ou tratamento. Use fontes oficiais e orientação profissional.
