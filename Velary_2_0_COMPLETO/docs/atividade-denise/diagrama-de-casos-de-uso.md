# Diagrama de Casos de Uso do Velary

O diagrama apresenta as principais funções percebidas pelas pessoas que usam o sistema e pela equipe responsável pelos conteúdos.

```mermaid
flowchart LR
    visitante["Visitante"]
    usuaria["Usuária cadastrada"]
    equipe["Equipe responsável pelo conteúdo"]

    subgraph sistema["Sistema Velary"]
        consultar([Consultar conteúdo educativo])
        criarConta([Criar conta])
        acessar([Acessar conta])
        perfil([Manter perfil de saúde])
        ciclo([Registrar e consultar ciclo menstrual])
        sintomas([Registrar e consultar sintomas])
        humor([Registrar e consultar humor])
        diario([Registrar e consultar diário emocional])
        organizar([Organizar conteúdo educativo])
    end

    visitante --> consultar
    visitante --> criarConta
    usuaria --> consultar
    usuaria --> acessar
    usuaria --> perfil
    usuaria --> ciclo
    usuaria --> sintomas
    usuaria --> humor
    usuaria --> diario
    equipe --> organizar
```

Os casos de uso descrevem objetivos do sistema. Eles não especificam como cada função é implementada.
