# Diagrama de Classes do Velary

Este diagrama descreve conceitos do domínio do projeto, sem representar classes específicas de uma linguagem ou tabelas do banco.

```mermaid
classDiagram
    class Usuaria {
      +id
      +nome
      +email
    }
    class PerfilSaude {
      +faseDaVida
      +observacoes
    }
    class RegistroCiclo {
      +dataInicio
      +dataFim
      +fluxo
      +observacoes
    }
    class Sintoma {
      +tipo
      +intensidade
      +dataRegistro
    }
    class RegistroHumor {
      +tipo
      +nivel
      +dataRegistro
    }
    class DiarioEmocional {
      +dataRegistro
      +humor
      +relato
      +gratidao
      +energia
    }
    class ConteudoEducativo {
      +titulo
      +resumo
      +assunto
    }
    class FaseDaVida {
      +nome
      +descricao
    }

    Usuaria "1" --> "0..1" PerfilSaude : mantém
    Usuaria "1" --> "0..*" RegistroCiclo : registra
    Usuaria "1" --> "0..*" Sintoma : registra
    Usuaria "1" --> "0..*" RegistroHumor : registra
    Usuaria "1" --> "0..*" DiarioEmocional : escreve
    ConteudoEducativo "0..*" --> "0..*" FaseDaVida : é organizado por
```

Uma usuária pode manter um perfil e vários registros de acompanhamento. O conteúdo educativo pode ser associado a uma ou mais fases da vida.
