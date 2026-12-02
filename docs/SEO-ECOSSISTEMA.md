# Ecossistema SEO unificado | Blog de Marketing Digital

**Regra de redator unico:** Claude Blog escreve uma versao; SEO Machine decide e faz o QA final, mas nao reexecuta seu proprio escritor e seus agentes de otimizacao para o mesmo post. So usar os comandos legados do SEO Machine como fallback declarado quando Claude Blog nao estiver disponivel. Assim nao temos dois artigos nem duas notas independentes para a mesma pauta.

Site: https://blogdemarketingdigital.com.br
Atualizado: 02/12/2026.
Objetivo: evitar pautas repetidas, usar dados reais e consolidar uma fila unica de correcoes.

## Responsabilidade exclusiva

| Trabalho | Ferramenta principal |
| --- | --- |
| Consultas, cliques, impressões, CTR e paginas | GSC pela ponte SerpBear/Contabo, repo privado diogomanala/ferramentas-studio |
| Monitoramento de ranking, seis termos, semanal | SerpBear self-hosted |
| Auditoria tecnica externa: crawl, indexacao, links, schema, PageSpeed | Jev SEO |
| Pesquisa, fontes, factcheck, qualidade editorial, GEO e voz | Claude Blog |
| Priorizar, decidir e impedir pautas semelhantes | SEO Machine |
| Publicar artigos e imagens no WordPress | Plugin proprio WP Auto Post |
| Metadados e correcoes SEO dentro do site | BMD Performance Core + Rank Math |

Nao usar WPVibe para esse fluxo. O publicador historico `data_sources/modules/wordpress_publisher.py` deste repositorio foi escrito para Yoast e nao sera acionado: o site atualmente usa Rank Math e ja possui WP Auto Post. Nao criar outro endpoint ou instalar outro plugin sem antes identificar os existentes.

## Gate antes de escrever

```bash
python scripts/seo_preflight.py --topic "Meta Ads mostra compras que nao aconteceram?" --refresh
```

O script consulta o inventario **publico** dos posts do WordPress. Nenhuma credencial, API paga ou ferramenta adicional.

Estados e codigos:
- `EXISTS` (3): titulo igual. Reutilizar a URL e atualizar.
- `REVIEW` (2): titulo semanticamente proximo. Verificar intencao de busca, SERP, artigo e consultas GSC. Nao publicar antes da decisao.
- `NEW` (0): nao identificou correspondencia forte no titulo. Conferir conteudo e intencao antes de aprovar.
- `ERROR` (4): inventario indisponivel ou incompleto. Nao autorizar criacao.

O gate e uma heuristica lexical de triagem, nao prova que duas URLs competem no Google. Nao cria, edita, apaga ou publica posts.

Modo offline para testes: `--snapshot <arquivo.json>`. Nunca confundir snapshot historico com a verificacao ao vivo. Inventario de todas as URLs e necessario para cobrir o acervo, e nao so 50 posts recentes.

## Publicacao

1. GSC e WordPress indicam oportunidade nao repetida.
2. Claude Blog pesquisa com fontes primarias, verifica dados e prepara rascunho pt-BR.
3. SEO Machine revisa, checa intencao, H1, links internos, imagens reais, legibilidade mobile e originalidade.
4. **WP Auto Post** recebe o rascunho aprovado, com imagem destacada e metadados compativeis com Rank Math. Preferir atualizacao por ID para pautas existentes e prevencao de criacao duplicada.
5. Registrar URL publicada, keyword principal, fontes, data e mudancas.
6. Medir efeito usando periodos GSC comparaveis apos pelo menos 28 dias.

**Nao foi programada publicacao automatica nesta primeira integracao.** A rota/tokens atuais do WP Auto Post devem ser verificados na instalacao, sem adivinhar endpoints. A configuracao da infraestrutura SEO de producao e mantida.

## Jev SEO sem redundancia e sem custos surpresas

Repositorio: https://github.com/AgriciDaniel/jev-seo

```bash
# Executar na pasta em que jev-seo ja estiver instalado
bin/jevseo doctor
bin/jevseo audit https://blogdemarketingdigital.com.br --max-pages 60 --no-jev
```

Este modo nao chama Jev pago nem DataForSEO e produz **auditoria parcial**: regras deterministicas, crawl e PageSpeed conforme disponibilidade. O julgamento semantico Jev fica sem avaliacao. Nao usar `--full` (DataForSEO pago) sem autorizacao. Se necessario, executar por amostras representativas, pois 60 paginas nao sao todo o blog.

A fonte primaria do resultado é `audit.json`; PDF, XLSX e Markdown sao tres representacoes do mesmo relatorio. Manter UMA fila de acoes para os achados, sem reexecutar outra auditoria identica no Claude Blog.

## Claude Blog usado como componente editorial

Repositorio: https://github.com/AgriciDaniel/claude-blog

Preferir: `blog-factcheck`, `blog-brand`, `blog-style`, `blog-write`, `blog-geo`. Usar `blog-cannibalization` para aprofundar casos sinalizados pelo gate, e `blog-decay` somente quando houver duas exportacoes GSC comparaveis.

Nao instalar novo GSC, novo publicador WP ou outra fila editorial. As notas internas de qualidade/GEO nao sao metricas validadas de ranking.

## SerpBear/GSC que ja temos

Repo privado: `diogomanala/ferramentas-studio`.
- Issues de operacao usam prefixo `[VPS-OPS]`.
- `serpbear_blog_gsc_opportunities` devolve oportunidades de consultas/paginas.
- `serpbear_blog_gsc_report` devolve relatorio agregado.
- Consultar o `lastFetched` antes de solicitar refresh. Dados antigos nao sao atuais.
- Credenciais continuam na Contabo. Nunca enviar chaves ao GitHub ou ao modelo.

## Plano de ativacao

**Fase A (código nesta branch):** config, comando unico, comparacao de pautas no inventario publico. Sem alterar WordPress/Contabo.

**Fase B:** testar o gate nos exemplos de Reels e artigos existentes; revisar falsos positivos antes de adotar para novos posts.

**Fase C:** validar o contrato real do WP Auto Post e a escrita Rank Math em rascunhos. Integrar apenas se faltar coordenacao; nao criar outro publicador.

**Fase D:** fazer auditoria Jev SEO no modo nao pago, reconciliar com auditoria BMD Performance Core e levar os achados para uma unica fila. Nada de agendar chamadas pagas ou jobs GitHub Actions.

Separacao por funcao e protecao de credenciais sao prioridades, nao quantidade de skills instaladas.
