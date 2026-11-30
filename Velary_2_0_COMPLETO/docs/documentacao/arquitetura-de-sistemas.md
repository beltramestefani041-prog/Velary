# Arquitetura de sistemas — Velary

## Visão geral

O Velary organiza conteúdo educativo sobre saúde feminina e recursos para que a usuária registre e consulte informações pessoais de acompanhamento. A arquitetura abaixo apresenta os principais limites e responsabilidades do sistema em nível lógico.

```mermaid
flowchart TB
    visitante[Visitante]
    usuaria[Usuária cadastrada]

    subgraph velary[Velary]
        interface[Área de acesso e navegação]
        conteudo[Consulta de conteúdo educativo]
        conta[Conta, sessão e perfil]
        acompanhamento[Registros pessoais de acompanhamento]
        persistencia[(Persistência dos dados)]
    end

    visitante --> interface
    usuaria --> interface
    interface --> conteudo
    interface --> conta
    interface --> acompanhamento
    conta --> persistencia
    acompanhamento --> persistencia
```

## Componentes e responsabilidades

- **Área de acesso e navegação:** apresenta as páginas e os recursos disponíveis.
- **Conteúdo educativo:** organiza informações por assunto e fase da vida, incluindo ciclo menstrual, saúde integral, fertilidade, gravidez, SOP, endometriose e menopausa.
- **Conta e perfil:** identifica a usuária e mantém os dados pessoais vinculados à sua conta.
- **Acompanhamento:** permite registrar e consultar ciclo menstrual, sintomas, humor e diário emocional.
- **Persistência:** guarda contas, perfis e registros para consultas posteriores.

## Regras de arquitetura

- Cada registro pessoal deve permanecer vinculado à conta que o criou.
- O conteúdo tem finalidade educativa e não substitui orientação profissional.
- A interface deve informar o resultado de uma ação e permitir que a usuária revise seus registros.
- Acesso a dados pessoais deve ser controlado e limitado à usuária correspondente.

Esta é a visão lógica solicitada para a atividade. As tecnologias e as conexões concretas da versão analisada estão descritas separadamente em [Implementação técnica](../implementacao/arquitetura-tecnologica.md).
