# Site do Lovable não aparece no Google após migrar? 7 testes

**Meta Title**: Lovable não aparece no Google após migrar? 7 testes

**Meta Description**: Migrou um site do Lovable para Hostinger, Vercel ou Netlify e ele sumiu do Google? Confira HTML, sitemap, canonical e Search Console em 7 testes.

**Target Keyword**: lovable não aparece no google após migrar

**Secondary Keywords**: site exportado lovable seo, lovable hostinger indexação, React Vite Google, lovable sitemap search console

**URL Slug**: lovable-nao-aparece-google-apos-migrar

**Category**: Wordpress & Web

**Status**: RASCUNHO PARA REVISÃO. Não publicar sem confirmar inventário WP e testar links.

---

Você exportou um site do Lovable, publicou em outra hospedagem e ele abre normalmente. O formulário funciona, o layout está certo, mas quando procura o nome do negócio no Google não encontra o endereço.

Antes de pedir para a IA refazer todas as páginas, é melhor descobrir **o que o Google consegue acessar**. Em muitos casos, o problema está na configuração do domínio, na indexação ou na forma como a nova hospedagem entrega o conteúdo.

Este guia foi preparado para projetos que saíram do Lovable e passaram a funcionar na Hostinger, Vercel, Netlify ou servidor próprio. Se a página está quebrada ou aparece uma tela branca, o diagnóstico é outro: confira primeiro nosso artigo sobre [sites criados com IA que quebram após a publicação](https://blogdemarketingdigital.com.br/site-ia-funciona-preview-quebra-publicacao/).

## Resposta rápida: qual é o seu caso?

| Situação | O que investigar primeiro |
| --- | --- |
| Continua hospedado no Lovable, com domínio próprio | Publicação pública, Google Search Console, sitemap e indexação |
| Era React + Vite e foi exportado para hospedagem estática | HTML inicial, renderização JavaScript e o que o Google vê |
| Usa TanStack Start e foi migrado | Se o novo servidor executa a aplicação corretamente e entrega HTML renderizado |
| A página inicial aparece, mas as páginas internas não | Links, URLs canônicas, sitemap, retorno 404 e conteúdo de cada rota |
| O domínio antigo aparece, mas o novo não | Redirecionamentos, domínio preferido e canonicals |

A diferença entre React/Vite e TanStack Start importa. Segundo a [documentação oficial do Lovable](https://docs.lovable.dev/features/seo-aeo.md), projetos novos criados desde 13 de maio de 2026, ou desde 22 de junho no Enterprise, usam TanStack Start com renderização no servidor. Projetos antigos hospedados no Lovable recebem uma versão pré-renderizada para robôs verificados, como o Googlebot.

**Isso não significa que todo site React seja invisível para o Google.** O Google consegue executar JavaScript, mas há situações em que scripts bloqueados, erros ou renderização tardia dificultam o processamento. O diagnóstico precisa usar o Search Console, não só o código-fonte.

## Teste 1. Confira se o endereço público realmente está pronto

Abra a URL final em uma aba anônima. Não use apenas a prévia do Lovable nem um endereço que depende da sua sessão de administrador.

Verifique se o site:

- abre com HTTPS;
- exibe o conteúdo sem pedir login;
- usa o domínio que você pretende divulgar;
- não redireciona visitantes para o endereço antigo;
- mantém a mesma página ao abrir em outro navegador.

Se o site não está publicado ou exige autenticação, suas páginas privadas não devem ser tratadas como conteúdo público para indexação.

## Teste 2. Identifique o tipo de projeto e a hospedagem atual

No próprio Lovable, pergunte:

```text
What stack is this project on?
```

Se você ainda tem acesso ao código, confira o arquivo `package.json`. Procure dependências e scripts que indiquem TanStack Start ou Vite.

**React + Vite antigo:** pode gerar uma aplicação estática em que o HTML inicial tem pouco conteúdo e o navegador monta as páginas usando JavaScript. Na hospedagem original, o Lovable pode entregar uma cópia pré-renderizada para robôs reconhecidos. Não presuma que esse serviço acompanhe automaticamente o ZIP enviado para outra empresa.

**TanStack Start:** depende de um ambiente de execução compatível com a renderização no servidor. Hospedar apenas uma pasta de arquivos estáticos, sem conferir a configuração do projeto, pode produzir um resultado diferente do original.

Antes de migrar ou atualizar a arquitetura, leia o [guia oficial de atualização para TanStack Start](https://docs.lovable.dev/features/upgrade-to-tanstack-start.md). A migração pode consumir créditos e exige testes.

## Teste 3. Veja o HTML que a hospedagem está entregando

Abra a página publicada e use a função **Exibir código-fonte da página** do navegador. Procure uma frase visível da sua página, como o título principal de um serviço.

Se o código inicial contém apenas um contêiner como `<div id="root"></div>` e arquivos JavaScript, a página pode depender de renderização no cliente.

Esse teste responde **o que está no HTML inicial**. Ele não prova, sozinho, o que o Google conseguiu indexar. Segundo o [Google Search Central](https://developers.google.com/search/docs/crawling-indexing/javascript/javascript-seo-basics), o Google pode executar JavaScript depois de rastrear a página e usar o HTML renderizado para indexação.

A pergunta mais importante vem no próximo teste.

## Teste 4. Inspecione a URL no Google Search Console

Abra o [Google Search Console](https://search.google.com/search-console/), selecione a propriedade do domínio atual e cole a URL exata na barra de inspeção.

Confira o status informado pelo Google. Dependendo do resultado, você poderá encontrar situações como:

- URL desconhecida pelo Google;
- página descoberta, mas ainda não indexada;
- página rastreada, mas não indexada;
- outra URL escolhida como canônica;
- bloqueio por `noindex` ou acesso impedido.

Use **Testar URL publicada** para inspecionar a versão atual. Quando disponível, veja a página rastreada e o HTML renderizado. Compare o conteúdo que o Google recebeu com o texto que aparece para uma pessoa no navegador.

Não trate a busca `site:seudominio.com` como auditoria conclusiva. A inspeção da URL na propriedade correta fornece informações específicas sobre rastreamento e indexação.

## Teste 5. Procure bloqueios em robots.txt, meta robots e cabeçalhos

Confira o endereço `https://seudominio.com/robots.txt`.

Ele pode conter regras válidas para impedir o rastreamento de áreas internas, mas não deve bloquear sem querer as páginas públicas importantes.

Depois, no HTML da URL que você quer indexar, procure por instruções como:

```html
<meta name="robots" content="noindex">
```

Também é necessário observar o cabeçalho HTTP `X-Robots-Tag`, que pode impedir indexação mesmo sem uma meta tag visível no código-fonte.

Um cuidado: bloquear uma URL no `robots.txt` pode impedir que o Google rastreie a página e encontre certas instruções nela. Não faça alterações gerais de `robots.txt` sem entender o escopo das regras.

## Teste 6. Verifique canonical e domínio preferido

Um erro comum depois de mudar de hospedagem é o site abrir em `www.seudominio.com`, mas o HTML informar outra URL como canônica.

Confira a tag `rel="canonical"` da página inicial e de uma página interna importante. Ela deve representar a URL que você pretende tornar principal, sem apontar todas as páginas para a home por engano.

Se existe uma cópia no domínio antigo e outra no novo, defina qual será a versão oficial e planeje redirecionamentos coerentes quando apropriado.

Não use canonical como atalho para consertar páginas sem conteúdo. Primeiro confirme se cada rota entrega uma página verdadeira, com título, informações e finalidade própria.

## Teste 7. Confira sitemap, links internos e erros 404

Abra `https://seudominio.com/sitemap.xml` ou o endereço de sitemap informado pela plataforma.

Verifique se o conteúdo é **um sitemap XML válido** com as URLs certas. Em aplicações de página única, às vezes o servidor devolve a própria `index.html` até para uma URL inexistente. A resposta HTTP 200 não prova que o sitemap existe.

Depois teste uma URL inexistente, por exemplo:

```text
https://seudominio.com/pagina-que-nao-existe-123456
```

Se ela exibe o aplicativo normal com HTTP 200, você pode ter um problema de **soft 404**. O Google recomenda tratamento coerente de erros também em aplicações JavaScript. <https://developers.google.com/search/docs/crawling-indexing/javascript/javascript-seo-basics>

Por fim, confira a navegação. Cada página que merece indexação deve ser acessível por links que o robô possa descobrir, preferencialmente elementos HTML `<a href="...">`. Botões que só executam funções JavaScript nem sempre substituem links rastreáveis.

Com o sitemap correto, envie seu endereço ao Search Console. Isso ajuda o Google a descobrir páginas, mas **não garante que ele vá indexá-las**.

## O que fazer depois de descobrir a causa?

| Diagnóstico | Próxima ação |
| --- | --- |
| Página ainda não descoberta | Melhorar links internos, conferir sitemap e solicitar inspeção da URL |
| `noindex` ativo por engano | Remover a instrução na origem correta, publicar e testar novamente |
| Canonical para domínio antigo | Corrigir a URL preferida e conferir redirecionamentos |
| Projeto React + Vite exportado, com conteúdo dependente de JS | Testar renderização no Google; avaliar SSR ou pré-renderização no novo ambiente se necessário |
| TanStack Start publicado como arquivos estáticos sem runtime adequado | Rever o processo de build e a hospedagem compatível |
| Sitemap responde HTML da aplicação | Publicar um sitemap XML verdadeiro |
| Páginas internas sem links rastreáveis | Adicionar navegação com URLs reais e conteúdo próprio |

Evite trocar toda a tecnologia antes de saber qual problema existe. Às vezes uma meta tag ou canonical resolve uma barreira técnica. Em outros casos, uma reconfiguração de deploy é necessária.

## O que não fazer

**Não solicite indexação diariamente achando que isso força o Google.** Segundo a [documentação de rastreamento do Google](https://developers.google.com/search/docs/crawling-indexing/ask-google-to-recrawl), a descoberta e o processamento podem levar dias ou semanas, e a solicitação não garante indexação.

**Não confunda página indexada com palavra-chave bem posicionada.** A indexação só indica que o Google pode considerar a página nos resultados. Conteúdo, relevância, concorrência e outros fatores afetam a classificação.

**Não aceite relatórios automáticos como prova isolada de que o Google não lê sua página.** Projetos antigos ainda hospedados no Lovable podem entregar conteúdo diferente para robôs verificados e ferramentas de inspeção genéricas. O Search Console é fundamental para confirmar a visão do Google.

## Checklist antes de encerrar

- [ ] Domínio final abre em HTTPS e sem autenticação
- [ ] Stack do projeto identificada
- [ ] Conteúdo no HTML inicial ou renderizado pelo Google verificado
- [ ] URL principal inspecionada no Search Console
- [ ] Nenhum `noindex` indevido na página ou no cabeçalho
- [ ] Canonical coerente em cada rota
- [ ] Sitemap XML real e links internos rastreáveis
- [ ] URLs inexistentes não passam por páginas legítimas com código 200
- [ ] Alterações publicadas e reinspecionadas

## Perguntas frequentes

### O Lovable já não resolveu o problema de SEO em 2026?

Ele melhorou bastante a infraestrutura. Projetos novos usam renderização no servidor e projetos antigos hospedados no Lovable recebem pré-renderização para robôs verificados. Ainda assim, domínio, metadados, sitemap, estrutura de páginas e configuração da hospedagem precisam ser conferidos.

### Google indexa site React?

Sim, o Google pode executar JavaScript. Isso não elimina a necessidade de testar conteúdo renderizado, erros de execução, links e configuração de rastreamento.

### Migrar do Lovable para Vercel ou Hostinger prejudica o SEO?

Não necessariamente. O risco está em mudar URLs, perder conteúdo renderizável, usar canonicals antigos ou publicar o projeto em um ambiente incompatível. Uma migração bem planejada pode preservar as páginas e sua capacidade de indexação.

### Preciso pagar por um serviço de pré-renderização?

Não decida isso antes de testar. Projetos modernos com renderização no servidor e aplicações que o Google consegue renderizar corretamente podem não precisar de serviço adicional. Avalie a arquitetura e a hospedagem real.

### Quanto tempo leva para aparecer no Google?

Não existe prazo garantido. Primeiro remova impedimentos técnicos e solicite inspeção quando apropriado; depois acompanhe o estado da URL no Search Console.

## Continue o diagnóstico

Se você ainda não sabe exatamente o que foi exportado, consulte nosso guia de [como exportar o projeto Lovable para GitHub](https://blogdemarketingdigital.com.br/como-exportar-projeto-lovable-github/). Caso o problema seja tela branca, imagens faltando ou login que não funciona, veja [como corrigir sites de IA que quebram após publicar](https://blogdemarketingdigital.com.br/site-ia-funciona-preview-quebra-publicacao/).

**Fontes verificadas em 02/12/2026:** [Lovable SEO e pesquisa por IA](https://docs.lovable.dev/features/seo-aeo.md), [upgrade para TanStack Start](https://docs.lovable.dev/features/upgrade-to-tanstack-start.md), [Google Search Central: JavaScript SEO](https://developers.google.com/search/docs/crawling-indexing/javascript/javascript-seo-basics), [Depurar páginas no Google](https://developers.google.com/search/help/debug).

*Este é um guia de diagnóstico, não o relato de um teste de hospedagem executado neste artigo. Exemplos de URL e código são ilustrativos. Antes de publicar, conferir todos os links e a imagem destacada.*
