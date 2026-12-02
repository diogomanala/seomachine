# /seo-ecossistema

> **Regra de nao redundancia:** Claude Blog e o unico redator quando instalado. SEO Machine nao deve rodar outra geracao de artigo nem uma segunda revisao editorial completa; apenas coordena o gate, a decisao e a checagem final. Se Claude Blog nao estiver disponivel, o redator legado SEO Machine pode funcionar como fallback declarado, nunca em paralelo.

Coordenador editorial e tecnico do blogdemarketingdigital.com.br, sem criar novo motor de SEO.

## Preflight obrigatorio
- Consulte `config/seo-ecosystem.json` e `docs/SEO-ECOSSISTEMA.md`.
- Nunca chamar WPVibe, GSC Wizard pago, DataForSEO, SerpApi adicional ou Jev pago sem autorizacao.
- A fonte para paginas/consultas/cliques/CTR é GSC via ponte existente no SerpBear Contabo.
- O WP Auto Post é o unico publicador; BMD Performance Core + Rank Math administram SEO WordPress.

## Para nova pauta
1. Antes de escrever, rode: `python scripts/seo_preflight.py --topic "<titulo>" --refresh`.
2. `EXISTS`: nao publicar URL nova, revisar a existente.
3. `REVIEW`: comparar intencao de busca, SERP, consultas GSC e o corpo dos candidatos. Decidir entre atualizar, consolidar ou pauta realmente distinta.
4. `ERROR`: abortar publicacao; nao assumir que o site nao tem post sobre o tema.
5. `NEW`: apenas liberacao inicial; ainda conferir intencao de busca e links internos.
6. Use claude-blog para pesquisa, fontes primarias, factcheck, escrita natural pt-BR, GEO e revisao.
7. Revise titulo, links, imagem destacada, contraste, fontes, dados tecnicos e atualidade.
8. Encaminhe um rascunho para revisao e publique pelo **WP Auto Post**. Nunca use o publicador legado com Yoast do seomachine e nunca use WPVibe.
9. Registre a URL, keyword principal, decisao editorial, fontes e data para proxima revisao.

## Para auditoria
- SEO tecnico (indexacao, canonical, schema, links, Core Web Vitals): **jev-seo**, somente modo tecnico sem pago por padrao (`--no-jev`, sem `--full`). Limite inicial 60 URLs, resultado amostral.
- Pesquisa editorial, estrutura, factcheck, estilo e GEO: **claude-blog**.
- Quedas em cliques, posicoes e CTR: **SerpBear/GSC na Contabo**, sem novo coletor.
- Para o mesmo problema detectado por ferramentas diferentes, agrupar em UMA acao com evidencias complementares.
- Alteracoes de canonical, redirect, noindex, taxonomias ou SEO em lote exigem revisao humana, nunca sao efeitos automaticos da auditoria.

## Resposta
Entregar uma unica fila:
`URL | consulta | problema | evidencia | fonte | prioridade | esforco | acao | responsavel | status`.

Nunca tratar score de ferramenta como garantia de ranking. Similaridade de titulos e apenas triagem; a confirmacao depende da intencao da busca, do conteudo e das evidencias GSC.
