# Brief editorial piloto | 02/12/2026

## Veredito
**PUBLICADO EM 02/12/2026, WordPress #9298, após autorização do usuário.** URL: https://blogdemarketingdigital.com.br/lovable-nao-aparece-google-apos-migrar/

Pauta: **Site do Lovable não aparece no Google após migrar? 7 testes**

- Intenção: diagnóstico SEO técnico de site já publicado, especialmente React + Vite exportado para Hostinger, Vercel e Netlify.
- Palavra-chave alvo (hipótese, sem volume confirmado): `lovable não aparece no google após migrar`.
- Secundárias: `site exportado lovable seo`, `lovable hostinger google indexação`, `site react não indexa google`, `lovable sitemap search console`.
- URL sugerida: `/lovable-nao-aparece-google-apos-migrar/`.
- Meta title: `Lovable não aparece no Google após migrar? 7 testes`.
- Meta description: `Migrou um site do Lovable para Hostinger, Vercel ou Netlify e ele sumiu do Google? Confira HTML, sitemap, canonical e Search Console em 7 testes.`
- Categoria sugerida: WordPress & Web / SEO.
- Status: **publicado**; imagem destacada WordPress #9297, arquivo WebP de 1200 × 630. Rank Math configurado.

## Por que essa pauta
1. Evidência de demanda no mercado: resultados específicos em português no Google publicados entre outubro e novembro de 2026, e dúvidas de usuários em comunidades Lovable. A SERP ampla sobre "Lovable não aparece no Google" já tem concorrentes especializados; por isso **não** usar uma pauta genérica.
2. Gap escolhido: **problema após exportar e trocar de hospedagem**, distinguindo o pré-render automático no domínio Lovable da renderização no destino. Parte dos concorrentes menciona isso, mas não foca no diagnóstico por tipo de deploy e status HTTP.
3. Valor original proposto: matriz de sintomas, teste de HTML da URL pública, checklist de rotas reais e links verificáveis à documentação.
4. Relevância para o blog: complementa artigos existentes sobre exportação Lovable e sobre falhas de publicação com IA. Não precisa concorrer por essas mesmas intenções.
5. Monetização ética: links internos para guias e ferramentas próprias; suporte técnico só como possibilidade sem CTA artificial.

**Importante: não há volume de buscas, dificuldade ou previsão de cliques comprovados para essa consulta.** A amostra GSC disponível (último snapshot confirmado 27/11/2026) mede visibilidade geral do blog e não demonstra tráfego orgânico para esta palavra-chave. Classificação: potencial comercial/temático **bom**; probabilidade de ranking **não quantificada**.

## Comparação com o próprio acervo
- https://blogdemarketingdigital.com.br/como-exportar-projeto-lovable-github/ responde **como exportar código e dados**.
- https://blogdemarketingdigital.com.br/site-ia-funciona-preview-quebra-publicacao/ responde **por que o site quebra na hospedagem** (tela branca, imagens, login).
- A pauta proposta responde **por que o site está funcionando mas não está indexado / visível na pesquisa**.

**Gate testado offline:** algoritmo lexical de `scripts/seo_preflight.py` reexecutado localmente com amostra de títulos publicados. Meta Ads retornou `EXISTS`, Reels semelhante retornou `REVIEW`, pauta nova sobre Lovable retornou `NEW`. Houve cinco verificações positivas incluindo normalização pt-BR. Isso **não equivale** a ter executado o script remoto contra todos os posts do WordPress: consulta ao vivo pendente.

## SERP / concorrentes observados (02/12/2026)
- https://www.notadosite.com.br/blog/site-feito-no-lovable-nao-aparece-no-google — guia amplo, explicação e testes em projetos antigos.
- https://seowrench.com/pt/blog/lovable-site-not-showing-on-google — sete conferências da versão atual.
- https://nothuman.agency/seo/lovable-seo/ — SEO e renderização por geração do projeto.
- https://heartscale.ifsolucoes.com/blog/lovable-seo-site-nao-aparece-no-google/ — guia indexação e Search Console.
- https://www.reddit.com/r/lovable/comments/1y8spzp/lovable_sites_basically_invisible_to_google_and/ — problemas atuais relatados pela comunidade; fonte contextual, não comprovação técnica.

Não prometer concorrência baixa: há páginas especializadas recentes. Apostar em **nicho de exportação + demonstração técnica reproduzível**.

## Fontes primárias (confirmadas em 02/12/2026)
1. Lovable SEO e AEO: https://docs.lovable.dev/features/seo-aeo.md
2. Lovable migração para TanStack Start: https://docs.lovable.dev/features/upgrade-to-tanstack-start.md
3. Google Search Central, JavaScript SEO: https://developers.google.com/search/docs/crawling-indexing/javascript/javascript-seo-basics
4. Google, testar URL: https://developers.google.com/search/help/debug
5. Google, recrawl: https://developers.google.com/search/docs/crawling-indexing/ask-google-to-recrawl

## Precisão técnica obrigatória
- Projetos novos Lovable criados desde 13/05/2026 usam SSR TanStack Start (Enterprise desde 22/06/2026); projetos antigos React/Vite hospedados **no Lovable** recebem pré-renderização para bots verificados. Não afirmar que todo site Lovable é invisível.
- Google consegue executar JavaScript em muitos casos. `<div id="root"></div>` no HTML inicial é um indício de CSR, **não prova** impossibilidade de indexação. Usar Inspeção de URL no Search Console para ver o que o Google renderizou.
- A pré-renderização operacional do Lovable não acompanha automaticamente arquivos exportados para outro provedor; confirmar a forma de build/deploy antes de prescrever SSR.
- Site publicado e indexado não garante ranqueamento em buscas genéricas. `site:` não substitui Inspeção de URL.
- Sitemap facilita descoberta mas não obriga indexação.
- Não recomendar Indexing API como método genérico de solicitar indexação de páginas comuns.
- Não alegar screenshots ou teste de projetos específicos que não foram executados.

## Estrutura útil
1. Resposta rápida + tabela hospedagem/stack.
2. Os sete testes: URL pública, stack, HTML, Search Console, robots/noindex, canonical e sitemap/rotas.
3. O que corrigir por stack: React/Vite estático vs TanStack SSR.
4. Erros que não resolvem (reenviar sitemap todo dia, trocar título às cegas, contratar pré-render sem diagnosticar).
5. Checklist copiável e FAQ.
6. Links internos para exportação e problemas de deploy.

## Brief de imagem destacada
Foto editorial realista, **1200x630**: notebook com navegador exibindo site genérico de criação web à esquerda e ferramentas de inspeção de desenvolvimento à direita; celular com Search Console conceitual ao lado. **Não** fabricar prints reais da Meta, do Google ou do Lovable; não usar logotipos falsos. Composição clean com área livre para headline, alto contraste, ALT descritivo, WebP preferencial. A imagem deve ser revisada visualmente e definida como destacada pelo WP Auto Post. Imagem destacada criada, importada e definida (WordPress #9297).

## Critérios de aprovação
- Executar o gate completo contra o WordPress antes da publicação.
- Revisar a fonte do post para Google/Lovable com data de 02/12/2026.
- Não duplicar intenção com os dois artigos existentes.
- Confirmar 404 real de URLs inexistentes apenas com exemplo claramente rotulado, sem simular testes.
- Conferir 1 H1, 7 testes aplicáveis, links internos corretos, imagem destacada e contraste mobile.
- WP Auto Post único publicador, Rank Math para SEO; nenhuma publicação nesta etapa.
