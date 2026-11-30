# Velary 2.0 — Atualização do módulo Meu Primeiro Ciclo

## O que esta atualização entrega

Esta atualização organiza a área **Meu Primeiro Ciclo** em uma experiência responsiva para celular, com glassmorphism claro e a personagem ilustrada do Velary.

Inclui:

- Cabeçalho compacto e navegação interna por âncoras.
- Abertura do módulo com personagem e chamadas para aprender ou pedir ajuda.
- Atalhos para aulas, anatomia, absorventes e Velary Play.
- Quatro slides educativos com navegação acessível.
- Ilustrações SVG do sistema reprodutor e de produtos menstruais.
- Explicações de posições e variações anatômicas do útero, sem sugerir autodiagnóstico.
- Orientações sobre tipos de absorventes, troca, higiene e descarte.
- Mini-jogo de mitos e verdades já existente, mais uma missão interativa de descarte correto.
- Avatar personalizável e armário de recompensas.
- Placar pessoal local, sem ranking público de menores.
- Área de orientação para buscar UBS, Meu SUS Digital, Dignidade Menstrual e serviços de urgência.
- Guia estático para iniciar uma conversa com pessoa adulta de confiança.
- Navegação inferior otimizada para celular.

## Instalar no XAMPP sem perder a configuração do banco

1. Extraia o ZIP em uma pasta temporária.
2. Abra a pasta `web` que veio dentro do ZIP.
3. No Explorador do Windows, abra a pasta `web` que já está no seu projeto XAMPP. No ambiente usado durante os testes, o caminho é:

   `C:\xampp\htdocs\Velary_2_0_COMPLETO\Velary_2_0_COMPLETO\web`

4. Copie o conteúdo da pasta `web` nova para a pasta `web` existente e aceite mesclar/substituir os arquivos do site.
5. **Não apague nem substitua `web/config/database.local.php`.** Esse arquivo contém a configuração local da conexão e não é incluído no pacote.
6. Não execute SQL para esta atualização. O módulo utiliza as tabelas já existentes e a conexão já testada.
7. No XAMPP, mantenha o Apache ligado e o MySQL interno do XAMPP desligado. O serviço Windows `MySQL80` permanece como servidor MySQL principal.
8. No navegador, use `Ctrl + F5` e abra:

   `http://localhost/Velary_2_0_COMPLETO/Velary_2_0_COMPLETO/web/primeiro-ciclo.php`

## O que é local e o que ainda não é sincronizado

- A experiência de slides é executada no navegador.
- A pontuação da missão de descarte e o progresso visual do avatar são armazenados no navegador atual (`localStorage`). Não são enviados ao MySQL nesta etapa.
- O placar é privado e local; não existe ranking público de menores.
- A seção “Como conversar com alguém de confiança” é um guia educativo. Não é um chat ativo.
- A área SUS contém orientação e links oficiais. A página `saude.php` oferece o fluxo de busca de serviços já existente; disponibilidade e horários devem ser confirmados junto ao serviço local.
- Esta atualização não cria ainda a conta de cuidador nem as permissões de compartilhamento. Isso será uma etapa própria, com controle de acesso e proteção reforçada para dados de menores.
- O conteúdo é educativo e não substitui avaliação profissional.

## Validação técnica realizada no pacote

- 33 arquivos PHP passaram por `php -l` sem erros de sintaxe.
- `web/js/primeiro-ciclo-mobile.js` passou por `node --check`.
- As 15 ilustrações SVG do projeto foram verificadas como XML válido.
- As imagens locais referenciadas em `primeiro-ciclo.php` foram conferidas.
- As tags de estrutura principais (`section` e `div`) foram verificadas quanto ao balanceamento.

A validação visual final deve ser feita no navegador e, preferencialmente, em um celular real. A sintaxe aprovada não substitui o teste funcional de cada interação no ambiente local.
