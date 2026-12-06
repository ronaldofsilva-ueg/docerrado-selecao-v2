# DoCerrado.com.br — base para o processo seletivo

Marketplace de produtos da sociobiodiversidade do Cerrado (Nordeste Goiano), construído com WordPress, WooCommerce e Dokan Lite. Base para teste técnico com candidatos.



Identidade visual: verde `#2E5E3E`, terra `#8A4425`, ipê `#E3A11B` e tinta `#3A4136`.

---

## 1ª etapa - Teste técnico

Implemente a versão básica (a versão completa com todos os requisitos será desenvolvida posteriormente juntamente com a equipe do projeto) os dois plugins abaixo. Cada um deve ser independente, ficar em `wordpress/wp-content/plugins/` e começar com o prefixo `docerrado-`.


### 1. `docerrado-logistica` — Logística compartilhada

Os produtores ficam regiões distantes umas das outras. A ideia é juntar as entregas em rotas de coleta comuns e em pontos de consolidação regionais, para dividir o custo do frete.

Requisitos mínimos:

1. No painel do vendedor/produtor, deve mostrar o plugin **Rotas compartilhadas**, com um mapa e pontos onde tem produtos a serem entregues (com base na venda de outros vendedores, apenas mostrar que existem vendas, não mostrar outras informações), a opção de traçar rotas automaticamente ou pré-cadastrar (rotas consolidadas) **será desenvolvida na versão final do plugin**. Na configuração de preço de frete, o vendedor/produtor deve fazer a configuração se vai usar preço do *frete compartilhado* ou calculado integralmente conforme o Woocommerce + plugin de frete.

2. No checkout, um **método de entrega do WooCommerce** chamado "Entrega compartilhada DoCerrado". A configuração e métodos de aplicação **será implementado na versão final do plugin**.

3. Para o administrador, uma tela de **lotes de coleta**: mostrando pontos onde tem entregas a serem feitas em um mapa.

4. O cliente vê o status logístico em *Minha conta › Pedidos*, e o produtor vê no painel do Dokan quando sua coleta está agendada, **será implementado na versão final do plugin**.

### 2. `docerrado-historia` — História do produtor

Uma página para cada produtor contar sua trajetória e valorizar o saber tradicional.

Requisitos mínimos:

1. No painel do Dokan, o produtor edita a sua história com estas seções: **Quem somos**, **Saber-fazer**, **Do Cerrado à sua casa** e **Impacto**. Também pode enviar uma galeria de fotos e informar um link de vídeo.
2. Um campo de **autorização de uso de imagem** (aceite e data) é obrigatório para publicar fotos.

3. A história só é publicada depois de **aprovada pelo administrador** (moderação), **a ser implementado na versão final do plugin**..

4. Exibição em uma aba "Nossa história" na loja do produtor (Dokan) e em um resumo com link na página de cada produto do produtor, **a ser implementado na versão final do plugin**.

5. Um shortcode `[docerrado_historias]` lista as histórias aprovadas em grade.

### Requisitos gerais

- PHP 8.1+ e compatibilidade com as versões atuais de WordPress, WooCommerce e Dokan Lite.
- Usar as APIs do WordPress e do WooCommerce (hooks, Settings/Shipping API, REST ou AJAX com nonce), com sanitização, escape e verificação de permissões.
- Compatibilidade com HPOS (tabela de pedidos do WooCommerce) e boas práticas Dokan.
- Textos traduzíveis (text domain próprio) e interface em português.
- Nenhuma alteração no núcleo, no WooCommerce ou no Dokan. O tema só pode receber ajustes mínimos de CSS, se precisar.
- Se precisar de dados de teste a mais, acrescente-os em `seed/dados.json` e `scripts/seed.php` ou em um comando WP-CLI do próprio plugin.

### Entrega

- Um repositório Git privado com histórico de commits compartilhado com **ronaldo.ferreira@ueg.br** até dia **11/12/2026**.
- Um `README` em cada plugin explicando a instalação, as decisões tomadas e as limitações e um `README` na raiz da aplicação contendo nome e e-mail do desenvolvedor.
- Opcional: testes automatizados (PHPUnit) e checagem com PHPCS (WordPress Coding Standards).

### Critérios de avaliação

| Critério | Peso |
|---|---|
| Funcionamento dos requisitos mínimos | 35% |
| Qualidade do código e uso correto de padrões, APIs do WordPress, WooCommerce e Dokan | 20% |
| Segurança (nonce, permissões, sanitização e escape) | 20% |
| Experiência de uso no celular para o produtor e para o cliente | 15% |
| Documentação e organização dos commits | 10% |


### Dúvidas
Em caso de dúvidas quanto aos requisitos ou encontre algum erro no projeto-base envie email para **ronaldo.ferreira@ueg.br** relatando **com detalhes** o problema encontrado.