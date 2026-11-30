# Implementação técnica do Velary

Este documento explica como as tecnologias existentes na versão `Velary_2_0_COMPLETO` participam da construção do sistema. Ele é separado dos documentos acadêmicos da atividade da Profa. Denise.

## Tecnologias e responsabilidades

| Parte | Tecnologia | Responsabilidade observada |
| --- | --- | --- |
| Interface web | HTML, CSS, JavaScript e PHP | Exibe as páginas, recebe formulários, controla a sessão e executa as operações da área web. |
| Acesso web ao banco | PHP com PDO | Abre conexões com o banco, valida os dados e executa consultas parametrizadas. |
| Persistência | MySQL, administrado por comandos SQL | Armazena contas, perfis e registros de acompanhamento. |
| Módulo Java | Java com JDBC | Oferece operações de acompanhamento pelo módulo Java e conecta diretamente ao mesmo banco MySQL. |

## Como os módulos se conectam

```mermaid
flowchart LR
    pessoa[Usuária]
    navegador[Navegador e formulários web]
    php[Aplicação web PHP e PDO]
    java[Módulo Java e JDBC]
    mysql[(Banco MySQL Velary)]

    pessoa --> navegador
    navegador --> php
    php --> mysql
    java --> mysql
```

A aplicação PHP e o módulo Java são dois clientes do mesmo banco. O PHP não chama uma API Java: cada módulo estabelece sua própria conexão com o MySQL. O Java é um módulo separado, não um servidor de API.

## Dados e acesso por conta

O esquema contém registros de ciclo menstrual, sintomas, humor e diário emocional, além de tabelas usadas pelos demais recursos do Velary. Os registros de acompanhamento são associados à conta pelo campo `Chave`; as consultas e alterações do PHP e do Java devem respeitar essa associação para cada usuária.

O PHP usa sessões, validação de formulários e consultas parametrizadas. O módulo Java autentica as contas do sistema e usa JDBC para acessar os dados. As credenciais de conexão são configuradas localmente; não devem ser incluídas neste documento nem enviadas ao Git.

## Arquivos de referência

Na pasta `Velary_2_0_COMPLETO`, os principais pontos de referência são:

- `web/acompanhamento.php` e `web/includes/app.php`: formulários, sessão, validação e operações PHP/PDO.
- `velary-java-integrado/src/main/java/br/com/velary/`: conexão JDBC, DAO e operações do módulo Java.
- `database/`: scripts SQL de estrutura e alterações do banco.

Os scripts SQL são referências de estrutura. Este documento não pede para executá-los; alguns arquivos de preparação ou backup podem recriar estruturas.
