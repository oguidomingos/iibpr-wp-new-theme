# Plano de Otimização da Copywriting - Dra. Flávia Meira (Revisado para Estilo Divino)

Este documento detalha o planejamento para a criação de novas seções e a estilização de componentes para o arquivo `copywriting.md`, visando otimizar a estrutura e a experiência do usuário, com foco nas seções a serem implementadas como novas `template-parts` e na aplicação de um padrão visual luxuoso, com inspiração grega, clean, dourada e divina.

## 1. Análise da Estrutura Atual e Correlação com `template-parts` Existentes

O arquivo `copywriting.md` possui as seguintes seções, e a seguir, a correlação com as `template-parts` encontradas em `wp-content/themes/flaviaadv/theme/template-parts/layout/`:

*   **Seção 1: Hero Divino**
    *   **Status:** Provavelmente implementada em `hero-section.php`.
*   **Seção 2: Você Não Está Sozinho**
    *   **Status:** Provavelmente implementada em `empathy-section.php`.
*   **Seção 4: Sobre a Dra. Flávia Meira**
    *   **Status:** Provavelmente implementada em `authority-section.php`.
*   **Seção 5: Resultados que Inspiram Confiança**
    *   **Status:** **NÃO IMPLEMENTADA** como `template-part` específica.
*   **Seção 6: Reconhecimento e Parcerias de Alto Nível**
    *   **Status:** **NÃO IMPLEMENTADA** como `template-part` específica.
*   **Seção 7: Nossa Proposta de Valor**
    *   **Status:** **NÃO IMPLEMENTADA** como `template-part` específica.
*   **Seção 8: Benefícios que Transformam**
    *   **Status:** Provavelmente implementada em `benefits-section.php`.
*   **Seção 9: Processo em 3 Passos**
    *   **Status:** Provavelmente implementada em `process-section.php`.
*   **Seção 10: Vídeo Demonstrativo**
    *   **Status:** **NÃO IMPLEMENTADA** como `template-part` específica.
*   **Seção 11: Estudo de Caso – “Recomeço Planejado”**
    *   **Status:** **NÃO IMPLEMENTADA** como `template-part` específica.
*   **Seção 12: Guia de Excelência – Isca Digital**
    *   **Status:** **NÃO IMPLEMENTADA** como `template-part` específica.
*   **Seção 13: Garantia Absoluta & Perguntas Frequentes**
    *   **Status:** **NÃO IMPLEMENTADA** como `template-part` específica.
*   **Seção 14: Depoimentos dos Eleitos & Chamada para Ação**
    *   **Status:** Provavelmente implementada em `testimonials-section.php`.
*   **Formulário de Contato Imediato**
    *   **Status:** Provavelmente implementada em `contact-form-section.php`.

**Observação:** A "Seção 3" está ausente no `copywriting.md` original e será uma nova seção a ser criada.

## 2. Proposta de Novas Seções

### 2.1. Nova Seção 3: A Ponte para a Sua Liberdade

**Posicionamento:** Inserida entre a "Seção 2: Você Não Está Sozinho" e a "Seção 4: Sobre a Dra. Flávia Meira".

**Objetivo:** Conectar a dor do cliente (abordada na Seção 2) com a solução e a expertise da Dra. Flávia, preparando o terreno para a apresentação detalhada da profissional na Seção 4. Reforçar a empatia e a segurança oferecidas, posicionando a Dra. Flávia como a guia essencial nesse processo.

**Conteúdo Proposto:**

```markdown
Seção 3: A Ponte para a Sua Liberdade

"A incerteza pode ser um fardo pesado. Mas e se houvesse um caminho claro, guiado por quem realmente entende suas necessidades e anseios?"

Muitos se sentem perdidos diante da complexidade legal, temendo o desconhecido e os custos ocultos. A Dra. Flávia Meira surge como a ponte segura para atravessar esse momento, transformando a angústia em clareza e a burocracia em um processo humanizado.

Aqui, cada passo é planejado com precisão e empatia, garantindo que você não apenas resolva questões legais, mas também reencontre sua paz e liberdade.
```

## 3. Diretrizes de Design "Lovable" - Inspiração Grega e Divina

Para garantir uma identidade visual coesa e sofisticada, todas as seções (existentes e novas) seguirão as diretrizes de design abaixo, inspiradas na estética grega, com toques dourados e uma sensação de excelência.

### 3.1. Paleta de Cores “Cores do Olimpo”

| Propósito             | Cor Hex   | Uso Principal                                   |
| :-------------------- | :-------- | :---------------------------------------------- |
| Primária (Ouro Antigo) | `#B8860B` | Botões CTA, ícones principais, destaques de títulos |
| Secundária (Marinha Profunda) | `#0D1B2A` | Background geral, header/footer, textos de destaque |
| Neutra Clara          | `#F2F1ED` | Seções alternadas, fundos de cards, campos de formulário |
| Neutra Pura           | `#FFFFFF` | Texto claro sobre fundos escuros, espaços em branco |
| Destaque / Hover      | `#FFD700` | Estado hover de botões e links, microinterações douradas |

### 3.2. Tipografia “Clássica Grega & Moderna”

| Elemento    | Fonte                 | Peso  | Tamanho / Uso                               |
| :---------- | :-------------------- | :---- | :------------------------------------------ |
| Headings    | `Cinzel`, serif       | `700` | H1: `3rem` (48px), H2: `2.25rem` (36px)     |
| Subheads    | `Playfair Display`, serif | `600` | `1.5rem` (24px) – `1.75rem` (28px)          |
| Body        | `Lato`, sans-serif    | `400` | `1rem` (16px)                               |
| CTA Text    | `Lato`, sans-serif    | `600` | `1rem` (16px) – `1.125rem` (18px)           |
| Citações    | `Georgia`, serif italic | `400i` | `1rem` (16px)                               |

*   **Line-height:** `1.5` para corpo/subheads; `1.2` para headings.
*   **Kerning/Tracking:** `+0.5px` em headings para um ar mais aberto e elegante.

### 3.3. Layout e Grid “Templo de Atena”

*   **Container Máximo:** `1200px` centralizado, padding horizontal `24px` (móvel `16px`).
*   **Grid:** `12` colunas, gutter de `24px`.
*   **Spacing Base:** unidade `8px`.
*   **Seção vertical:** `100px` topo/baixo em desktop; `50px` tablet; `25px` mobile.
*   **Cards/Blocos:** cantos arredondados leves (`6px`), sombra sutil “`0 0 15px rgba(0,0,0,0.07)`”.

### 3.4. Elementos de Interface “Detalhes Divinos”

*   **Botões CTA**
    *   **Primário:**
        *   Fundo `#B8860B`, texto `#FFFFFF`, borda `2px` sólida `#B8860B`
        *   Hover: fundo `#FFD700`, border-color `#FFD700`, transição `0.2s`
    *   **Secundário:**
        *   Fundo transparente, texto `#B8860B`, borda `2px` `#B8860B`
        *   Hover: fundo `#B8860B`, texto `#FFFFFF`
*   **Links de Texto:** `#B8860B`, underline animado dourado no hover.
*   **Formulários:**
    *   Campos com borda `#CCCCCC`, foco em `#B8860B`
    *   Label acima do input; mensagem de erro em `#E03E3E`
*   **Ícones:** estilo line-icon minimalista (traço `#0D1B2A`, preenchimento transparente)
*   **Scroll Animations:** fade-in e slide-up suaves (`data-AOS`)

### 3.5. Imagem & Fotografia “Templo Iluminado”

*   **Fotografia Corporativa:**
    *   Tons levemente desaturados, sobreposição de gradiente dourado escuro (`linear-gradient(135deg, rgba(184,134,11,0.7), rgba(13,27,42,0.7))`).
*   **Ilustrações & Gráficos:**
    *   Vetoriais elegantes, linhas finas, detalhes em dourado
*   **Depoimentos:**
    *   Molduras tipo medalhão, foto em círculo com borda `#B8860B`, sombra suave

### 3.6. Responsividade & Acessibilidade “Inclusão Olímpica”

*   **Breakpoints:**
    *   Mobile (`< 768px`)
    *   Tablet (`768–1024px`)
    *   Desktop (`> 1024px`)
*   **Contraste de Texto:** WCAG AA (`≥ 4.5:1`)
*   **Keyboard Navigation:** foco visível em botões/links
*   **ARIA Labels:** em modais, botões de formulário, carrosséis

### 3.7. Estrutura HTML Semântica

```html
<header>…</header>
<main>
  <section id="hero">…</section>
  <section id="empathy">…</section> <!-- Seção 2: Você Não Está Sozinho -->
  <section id="bridge-to-freedom">…</section> <!-- Nova Seção 3 -->
  <section id="authority">…</section> <!-- Seção 4: Sobre a Dra. Flávia Meira -->
  <section id="results-confidence">…</section> <!-- Seção 5: Resultados que Inspiram Confiança -->
  <section id="partnerships-recognition">…</section> <!-- Seção 6: Reconhecimento e Parcerias de Alto Nível -->
  <section id="value-proposition">…</section> <!-- Seção 7: Nossa Proposta de Valor -->
  <section id="benefits">…</section> <!-- Seção 8: Benefícios que Transformam -->
  <section id="process">…</section> <!-- Seção 9: Processo em 3 Passos -->
  <section id="video-demonstration">…</section> <!-- Seção 10: Vídeo Demonstrativo -->
  <section id="case-study">…</section> <!-- Seção 11: Estudo de Caso -->
  <section id="digital-bait">…</section> <!-- Seção 12: Guia de Excelência -->
  <section id="guarantee-faq">…</section> <!-- Seção 13: Garantia & FAQ -->
  <section id="testimonials">…</section> <!-- Seção 14: Depoimentos -->
  <section id="contact-form">…</section> <!-- Formulário de Contato -->
</main>
<footer>…</footer>
```

### 3.8. Estilo (CSS/SASS) - Exemplo de Variáveis e Mixins

```scss
// Variáveis
$color-gold:    #B8860B;
$color-navy:    #0D1B2A;
$color-accent:  #FFD700;
$gray-light:    #F2F1ED;
$white:         #FFFFFF;
$font-heading:  'Cinzel', serif;
$font-body:     'Lato', sans-serif;
$spacing-unit:  8px;

// Mixins e Grid
@mixin container-max { max-width:1200px; margin:0 auto; padding:0 24px; }
@include media('mobile') { padding:0 16px; }

// Botões
.btn-primary {
  background: $color-gold;
  color: $white;
  border: 2px solid $color-gold;
  &:hover { background: $color-accent; border-color: $color-accent; }
}
```

### 3.9. Interatividade “Toque dos Deuses”

*   **AOS Animations:** `fade`, `slide` nos blocos principais
*   **Smooth Scroll:** para âncoras do menu
*   **Validação de Formulário:** feedback inline (JS vanilla ou lib leve)
*   **Webhook CRM:** enviar leads automaticamente ao HubSpot ou RD Station

### 3.10. Imagens & Assets

*   **Formato:** WEBP/JPEG (qualidade 80%)
*   **Gradiente Hero:** ouro → marinha sobre foto corporativa
*   **SVG Inline:** ícones com stroke `$color-gold`

### 3.11. Acessibilidade & SEO

*   **Headings:** H1–H3 corretos
*   **alt:** descritivos em todas as imagens
*   **Meta Tags:** título, descrição, Open Graph com preview dourado

### 3.12. Responsividade “Templo em Todos os Tamanhos”

*   **Mobile:** tipografia reduzida; seções colapsadas em 1 coluna
*   **Tablet:** 2 colunas para cards; espaçamento intermediário
*   **Desktop:** grid completo de 12 colunas; espaçamentos maiores

### 3.13. Deploy & Performance “Velocidade Olímpica”

*   **Minificação:** CSS/JS
*   **Lazy-load:** imagens fora da viewport
*   **Lighthouse:** `≥ 90` para performance e acessibilidade

## 4. Planejamento de Componentes para Seções a Serem Implementadas (Revisado com Estilo Divino)

Para cada seção, detalharemos os componentes e diretrizes de estilização, aplicando as novas diretrizes de design.

### 4.1. Seção 1: Hero Divino (`hero-section.php`)

*   **Objetivo:** Impactar visualmente, transmitir autoridade e convidar à ação.
*   **Componentes:**
    *   **Background:** Imagem de fundo com sobreposição de gradiente dourado escuro (`linear-gradient(135deg, rgba(184,134,11,0.7), rgba(13,27,42,0.7))`).
    *   **Título Principal (H1):** "ENCERRAMENTO DO SEU DIVÓRCIO OU UNIÃO ESTÁVEL EM BRASÍLIA"
        *   **Estilização:** `font-family: 'Cinzel', serif; font-weight: 700; font-size: 3rem; color: #FFFFFF; text-align: center; letter-spacing: 0.5px;`
    *   **Subtítulo (H2):** "Com Transparência, Segurança Jurídica e Empatia Divina"
        *   **Estilização:** `font-family: 'Playfair Display', serif; font-weight: 600; font-size: 1.75rem; color: #F2F1ED; text-align: center;`
    *   **Citação:** `"Imagine atravessar um portal de incertezas..."`
        *   **Estilização:** `font-family: 'Georgia', serif; font-style: italic; font-size: 1rem; color: #F2F1ED; text-align: center;`
    *   **Lista de Benefícios (Por que aqui é diferente?):**
        *   **Estilização:** Ícones minimalistas dourados (`#B8860B`) para os bullet points. Texto em `#FFFFFF` ou `#F2F1ED`.
    *   **Botão CTA Primário:** "AGENDAR CONSULTORIA GRATUITA via WhatsApp"
        *   **Estilização:** Conforme diretrizes de Botões CTA Primário.

### 4.2. Seção 2: Você Não Está Sozinho (`empathy-section.php`)

*   **Objetivo:** Conectar-se emocionalmente com a dor do cliente e apresentar o caminho da superação.
*   **Componentes:**
    *   **Título (H2):** "Você Não Está Sozinho"
        *   **Estilização:** `font-family: 'Cinzel', serif; font-weight: 700; font-size: 2.25rem; color: #0D1B2A; text-align: center;`
    *   **Citação:** `“Sabemos o peso que recai sobre seu peito...”`
        *   **Estilização:** `font-family: 'Georgia', serif; font-style: italic; font-size: 1rem; color: #0D1B2A;`
    *   **Texto de Dor Externa/Medo:**
        *   **Estilização:** `font-family: 'Lato', sans-serif; font-weight: 400; font-size: 1rem; color: #0D1B2A; line-height: 1.5;`
    *   **Lista "O caminho da superação":**
        *   **Estilização:** Ícones minimalistas dourados (`#B8860B`) para os bullet points. Texto em `#0D1B2A`.

### 4.3. Nova Seção 3: A Ponte para a Sua Liberdade (`bridge-to-freedom-section.php`)

*   **Objetivo:** Transmitir empatia, oferecer esperança e posicionar a Dra. Flávia como a solução.
*   **Componentes:**
    *   **Título Principal (H2):** "A Ponte para a Sua Liberdade"
        *   **Estilização:** `font-family: 'Cinzel', serif; font-weight: 700; font-size: 2.25rem; color: #0D1B2A; text-align: center;`
    *   **Citação de Destaque:** `"A incerteza pode ser um fardo pesado..."`
        *   **Estilização:** `font-family: 'Georgia', serif; font-style: italic; font-size: 1rem; color: #0D1B2A; text-align: center;`
    *   **Parágrafos de Texto:**
        *   **Estilização:** `font-family: 'Lato', sans-serif; font-weight: 400; font-size: 1rem; color: #0D1B2A; line-height: 1.5; text-align: center;`
    *   **Chamada para Ação:** Botão para agendar consultoria.
        *   **Estilização:** Conforme diretrizes de Botões CTA Primário.

### 4.4. Seção 4: Sobre a Dra. Flávia Meira (`authority-section.php`)

*   **Objetivo:** Apresentar a credibilidade e a abordagem humana da Dra. Flávia.
*   **Componentes:**
    *   **Título (H2):** "CONHEÇA QUEM GUIARÁ SEU CAMINHO"
        *   **Estilização:** `font-family: 'Cinzel', serif; font-weight: 700; font-size: 2.25rem; color: #0D1B2A; text-align: center;`
    *   **Texto introdutório:**
        *   **Estilização:** `font-family: 'Lato', sans-serif; font-weight: 400; font-size: 1rem; color: #0D1B2A;`
    *   **Listas de Formação, Experiência, Abordagem:**
        *   **Estilização:** Ícones minimalistas dourados (`#B8860B`) para os bullet points. Títulos dos itens em `Playfair Display` (`600`, `1.5rem`), texto em `Lato` (`400`, `1rem`).
    *   **Citação Final:** `"Meu compromisso é oferecer não apenas soluções jurídicas..."`
        *   **Estilização:** `font-family: 'Georgia', serif; font-style: italic; font-size: 1rem; color: #0D1B2A; text-align: center;`

### 4.5. Seção 5: Resultados que Inspiram Confiança (`results-confidence-section.php`)

*   **Objetivo:** Apresentar dados de forma visualmente impactante para construir credibilidade.
*   **Componentes:**
    *   **Título Principal (H2):** "NÚMEROS QUE PROVAM NOSSA EFICIÊNCIA"
        *   **Estilização:** `font-family: 'Cinzel', serif; font-weight: 700; font-size: 2.25rem; color: #0D1B2A; text-align: center;`
    *   **Subtítulo/Introdução:** "Nada fala mais alto do que a combinação entre volume de casos e qualidade de entrega:"
        *   **Estilização:** `font-family: 'Lato', sans-serif; font-weight: 400; font-size: 1rem; color: #0D1B2A; text-align: center;`
    *   **Bloco de Estatísticas (Cards):**
        *   **Estilização do Contêiner:** `display: flex; justify-content: space-around; align-items: center; gap: 24px;` (com responsividade para empilhar em mobile).
        *   **Estilização de Cada Item de Estatística:** `background-color: #F2F1ED; padding: 24px; border-radius: 6px; box-shadow: 0 0 15px rgba(0,0,0,0.07); text-align: center; flex: 1; min-width: 180px;`
            *   **Número:** `font-family: 'Cinzel', serif; font-weight: 700; font-size: 3rem; color: #B8860B;`
            *   **Descrição:** `font-family: 'Lato', sans-serif; font-weight: 400; font-size: 1rem; color: #0D1B2A;`
    *   **Parágrafo Final:**
        *   **Estilização:** `font-family: 'Lato', sans-serif; font-weight: 400; font-size: 1rem; color: #0D1B2A; text-align: center;`

### 4.6. Seção 6: Reconhecimento e Parcerias de Alto Nível (`partnerships-recognition-section.php`)

*   **Objetivo:** Reforçar a autoridade e a segurança através de alianças e certificações.
*   **Componentes:**
    *   **Título Principal (H2):** "ALIANÇAS QUE FORTALECEM SUA SEGURANÇA"
        *   **Estilização:** `font-family: 'Cinzel', serif; font-weight: 700; font-size: 2.25rem; color: #0D1B2A; text-align: center;`
    *   **Subtítulo/Introdução:**
        *   **Estilização:** `font-family: 'Lato', sans-serif; font-weight: 400; font-size: 1rem; color: #0D1B2A; text-align: center;`
    *   **Lista de Parcerias/Certificações:**
        *   **Estilização:** Ícones minimalistas dourados (`#B8860B`) para os bullet points. Títulos dos itens em `Playfair Display` (`600`, `1.5rem`), texto em `Lato` (`400`, `1rem`).
    *   **Logos das Parcerias (Galeria Flexbox):**
        *   **Estilização do Contêiner:** `display: flex; justify-content: center; align-items: center; gap: 32px;`
        *   **Estilização de Cada Imagem:** `height: 64px; object-fit: contain; filter: grayscale(100%) brightness(50%) sepia(100%) hue-rotate(0deg) saturate(500%) brightness(100%);` (para dar um tone dourado aos logos, se forem coloridos, ou apenas tons de cinza com um toque dourado).

### 4.7. Seção 7: Nossa Proposta de Valor (`value-proposition-section.php`)

*   **Objetivo:** Destacar os diferenciais e pilares da atuação da Dra. Flávia Meira.
*   **Componentes:**
    *   **Título Principal (H2):** "O DIFERENCIAL QUE TRANSCENDE O COMUM"
        *   **Estilização:** `font-family: 'Cinzel', serif; font-weight: 700; font-size: 2.25rem; color: #0D1B2A; text-align: center;`
    *   **Subtítulo/Introdução:**
        *   **Estilização:** `font-family: 'Lato', sans-serif; font-weight: 400; font-size: 1rem; color: #0D1B2A; text-align: center;`
    *   **Pilhares da Proposta de Valor (Cards):**
        *   **Estilização do Contêiner:** `display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;`
        *   **Estilização de Cada Pilar (Card):** `background-color: #F2F1ED; padding: 32px; border-radius: 6px; box-shadow: 0 0 15px rgba(0,0,0,0.07); text-align: center;`
            *   **Número/Ícone:** `font-family: 'Cinzel', serif; font-weight: 700; font-size: 3rem; color: #B8860B; margin-bottom: 16px;`
            *   **Título do Pilar:** `font-family: 'Playfair Display', serif; font-weight: 600; font-size: 1.75rem; color: #0D1B2A; margin-bottom: 16px;`
            *   **Lista de Itens do Pilar:** `font-family: 'Lato', sans-serif; font-weight: 400; font-size: 1rem; color: #0D1B2A; line-height: 1.5; text-align: left;`
    *   **Citação Final:**
        *   **Estilização:** `font-family: 'Georgia', serif; font-style: italic; font-size: 1rem; color: #0D1B2A; text-align: center;`

### 4.8. Seção 8: Benefícios que Transformam (`benefits-section.php`)

*   **Objetivo:** Destacar os ganhos reais que o cliente obtém.
*   **Componentes:**
    *   **Título (H2):** "OS RESULTADOS MAIS VALIOSOS NÃO SE MEDem APENAS EM PAPÉIS ASSINADOS"
        *   **Estilização:** `font-family: 'Cinzel', serif; font-weight: 700; font-size: 2.25rem; color: #0D1B2A; text-align: center;`
    *   **Lista de Benefícios:**
        *   **Estilização:** Ícones dourados (`#B8860B`) para os bullet points. Títulos dos benefícios em `Playfair Display` (`600`, `1.5rem`), descrições em `Lato` (`400`, `1rem`).
    *   **Citação Final:** `"Mais do que vencer uma causa..."`
        *   **Estilização:** `font-family: 'Georgia', serif; font-style: italic; font-size: 1rem; color: #0D1B2A; text-align: center;`

### 4.9. Seção 9: Processo em 3 Passos (`process-section.php`)

*   **Objetivo:** Simplificar a jornada do cliente, transmitindo confiança.
*   **Componentes:**
    *   **Título (H2):** "SIMPLICIDADE QUE GERA CONFIANÇA"
        *   **Estilização:** `font-family: 'Cinzel', serif; font-weight: 700; font-size: 2.25rem; color: #0D1B2A; text-align: center;`
    *   **Texto introdutório:**
        *   **Estilização:** `font-family: 'Lato', sans-serif; font-weight: 400; font-size: 1rem; color: #0D1B2A; text-align: center;`
    *   **Passos (Lista Numerada ou Cards):**
        *   **Estilização do Contêiner (se for cards):** `display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;`
        *   **Estilização de Cada Passo (Card):** `background-color: #F2F1ED; padding: 32px; border-radius: 6px; box-shadow: 0 0 15px rgba(0,0,0,0.07); text-align: center;`
            *   **Número do Passo:** `font-family: 'Cinzel', serif; font-weight: 700; font-size: 3rem; color: #B8860B; margin-bottom: 16px;`
            *   **Título do Passo:** `font-family: 'Playfair Display', serif; font-weight: 600; font-size: 1.75rem; color: #0D1B2A; margin-bottom: 16px;`
            *   **Lista de Itens do Passo:** `font-family: 'Lato', sans-serif; font-weight: 400; font-size: 1rem; color: #0D1B2A; line-height: 1.5; text-align: left;`
    *   **Citação Final:** `"Três passos, zero surpresas..."`
        *   **Estilização:** `font-family: 'Georgia', serif; font-style: italic; font-size: 1rem; color: #0D1B2A; text-align: center;`

### 4.10. Seção 10: Vídeo Demonstrativo (`video-demonstration-section.php`)

*   **Objetivo:** Oferecer uma explicação visual e rápida do processo.
*   **Componentes:**
    *   **Título Principal (H2):** "VEJA CADA ETAPA EM 2 MINUTOS"
        *   **Estilização:** `font-family: 'Cinzel', serif; font-weight: 700; font-size: 2.25rem; color: #0D1B2A; text-align: center;`
    *   **Lista de Tópicos do Vídeo:**
        *   **Estilização:** Ícones minimalistas dourados (`#B8860B`) para os bullet points. Texto em `Lato` (`400`, `1rem`).
    *   **Player de Vídeo (Iframe):**
        *   **Estilização do Contêiner:** `text-align: center;`
        *   **Estilização do Iframe:** `width: 100%; max-width: 700px; aspect-ratio: 16/9; border-radius: 6px; box-shadow: 0 0 15px rgba(0,0,0,0.07);`
    *   **Seção "Por que assistir?":**
        *   **Título:** "Por que assistir?" (`font-family: 'Playfair Display', serif; font-weight: 600; font-size: 1.75rem; color: #0D1B2A; text-align: center;`)
        *   **Lista de Benefícios:** Ícones minimalistas dourados (`#B8860B`) para os bullet points. Texto em `Lato` (`400`, `1rem`).

### 4.11. Seção 11: Estudo de Caso – “Recomeço Planejado” (`case-study-section.php`)

*   **Objetivo:** Apresentar um exemplo real de sucesso para gerar confiança e prova social.
*   **Componentes:**
    *   **Título Principal (H2):** "Estudo de Caso – “Recomeço Planejado”"
        *   **Estilização:** `font-family: 'Cinzel', serif; font-weight: 700; font-size: 2.25rem; color: #0D1B2A; text-align: center;`
    *   **Subtítulos para Desafio, Solução, Resultados:** "DESAFIO", "SOLUÇÃO", "RESULTADOS"
        *   **Estilização:** `font-family: 'Playfair Display', serif; font-weight: 600; font-size: 1.75rem; color: #0D1B2A;`
    *   **Parágrafos de Descrição:**
        *   **Estilização:** `font-family: 'Lato', sans-serif; font-weight: 400; font-size: 1rem; color: #0D1B2A; line-height: 1.5;`
    *   **Listas de Itens:**
        *   **Estilização:** Ícones dourados (`#B8860B`) para os bullet points. Texto em `Lato` (`400`, `1rem`).
        *   **Ícones nos Resultados:** `🛡️`, `⏱️`, `⚖️`, `💰`, `😌` com cor dourada (`#B8860B`) e tamanho maior.
    *   **Citação Final:**
        *   **Estilização:** `font-family: 'Georgia', serif; font-style: italic; font-size: 1rem; color: #0D1B2A; text-align: center;`

### 4.12. Seção 12: Guia de Excelência – Isca Digital (`digital-bait-section.php`)

*   **Objetivo:** Capturar leads oferecendo um material de valor.
*   **Componentes:**
    *   **Título Principal (H2):** "O GUIA PRÁTICO PARA SEU DIVÓRCIO EM BRASÍLIA"
        *   **Estilização:** `font-family: 'Cinzel', serif; font-weight: 700; font-size: 2.25rem; color: #0D1B2A; text-align: center;`
    *   **Subtítulo/Introdução:**
        *   **Estilização:** `font-family: 'Lato', sans-serif; font-weight: 400; font-size: 1rem; color: #0D1B2A; text-align: center;`
    *   **Lista de Benefícios do Guia:**
        *   **Estilização:** Lista numerada com números em dourado (`#B8860B`). Texto em `Lato` (`400`, `1rem`).
    *   **Seção "Por que este guia é indispensável?":**
        *   **Título:** "Por que este guia é indispensável?" (`font-family: 'Playfair Display', serif; font-weight: 600; font-size: 1.75rem; color: #0D1B2A; text-align: center;`)
        *   **Lista de Razões:** Ícones minimalistas dourados (`#B8860B`) para os bullet points. Texto em `Lato` (`400`, `1rem`).
    *   **Botão de Download (CTA):** "BAIXAR E-BOOK GRATUITO"
        *   **Estilização:** Conforme diretrizes de Botões CTA Primário.
    *   **Texto Pequeno:** "Receba o PDF em seu e-mail em até 2 minutos"
        *   **Estilização:** `font-family: 'Lato', sans-serif; font-weight: 400; font-size: 0.875rem; color: #0D1B2A; text-align: center;`

### 4.13. Seção 13: Garantia Absoluta & Perguntas Frequentes (`guarantee-faq-section.php`)

*   **Objetivo:** Reduzir objeções e aumentar a confiança através de uma garantia clara e respostas a dúvidas comuns.
*   **Componentes:**
    *   **Título Principal (H2 - Garantia):** "GARANTIA INABALÁVEL DE CONFORTO"
        *   **Estilização:** `font-family: 'Cinzel', serif; font-weight: 700; font-size: 2.25rem; color: #0D1B2A; text-align: center;`
    *   **Introdução da Garantia:**
        *   **Estilização:** `font-family: 'Lato', sans-serif; font-weight: 400; font-size: 1rem; color: #0D1B2A; text-align: center;`
    *   **Citação da Garantia:** `"Se o divórcio extrajudicial não for concluído..."`
        *   **Estilização:** `font-family: 'Georgia', serif; font-style: italic; font-weight: 700; font-size: 1.5rem; color: #B8860B; text-align: center;`
    *   **Lista de Detalhes da Garantia:**
        *   **Estilização:** Ícones minimalistas dourados (`#B8860B`) para os bullet points. Texto em `Lato` (`400`, `1rem`).
    *   **Separador:** Linha fina dourada (`border-top: 1px solid #B8860B;`).
    *   **Título FAQ (H2):** "Perguntas Frequentes (FAQ)"
        *   **Estilização:** `font-family: 'Cinzel', serif; font-weight: 700; font-size: 2.25rem; color: #0D1B2A; text-align: center;`
    *   **Tabela de FAQ (ou Acordeões):**
        *   **Estilização da Tabela:** Bordas finas em `#CCCCCC`. Cabeçalhos em `background-color: #F2F1ED; color: #0D1B2A; font-family: 'Playfair Display', serif; font-weight: 600;`. Conteúdo em `Lato` (`400`, `1rem`).
        *   **Estilização de Acordeões (se for o caso):** Títulos em `Playfair Display` (`600`, `1.5rem`, `#0D1B2A`), com ícone de expansão dourado. Conteúdo em `Lato` (`400`, `1rem`).
    *   **Citação Final FAQ:**
        *   **Estilização:** `font-family: 'Georgia', serif; font-style: italic; font-size: 1rem; color: #0D1B2A; text-align: center;`

### 4.14. Seção 14: Depoimentos dos Eleitos & Chamada para Ação (`testimonials-section.php`)

*   **Objetivo:** Apresentar prova social e uma chamada final para ação.
*   **Componentes:**
    *   **Título (H2):** "VOZES QUE CONCRETIZAM A TRANSFORMAÇÃO"
        *   **Estilização:** `font-family: 'Cinzel', serif; font-weight: 700; font-size: 2.25rem; color: #0D1B2A; text-align: center;`
    *   **Depoimentos (Cards/Carrossel):**
        *   **Estilização de Cada Depoimento (Card):** `background-color: #F2F1ED; padding: 32px; border-radius: 6px; box-shadow: 0 0 15px rgba(0,0,0,0.07); text-align: center;`
            *   **Texto do Depoimento:** `font-family: 'Georgia', serif; font-style: italic; font-size: 1rem; color: #0D1B2A;`
            *   **Nome/Idade:** `font-family: 'Lato', sans-serif; font-weight: 600; font-size: 1rem; color: #0D1B2A;`
            *   **Foto (se houver):** Moldura tipo medalhão, foto em círculo com borda `#B8860B`, sombra suave.
    *   **Botão CTA Primário:** "SIM, EU QUERO RECOMEÇAR COM SEGURANÇA!"
        *   **Estilização:** Conforme diretrizes de Botões CTA Primário.
    *   **Texto Pequeno:** "Vagas mensais limitadas..."
        *   **Estilização:** `font-family: 'Lato', sans-serif; font-weight: 400; font-size: 0.875rem; color: #0D1B2A; text-align: center;`

### 4.15. Formulário de Contato Imediato (`contact-form-section.php`)

*   **Objetivo:** Facilitar o contato direto.
*   **Componentes:**
    *   **Introdução:** "Seu Novo Capítulo Começa Agora." (e parágrafos seguintes)
        *   **Estilização:** `font-family: 'Playfair Display', serif; font-weight: 600; font-size: 1.75rem; color: #0D1B2A; text-align: center;` para o título principal. Parágrafos em `Lato` (`400`, `1rem`, `#0D1B2A`).
    *   **Contêiner do Formulário:** `max-width: 600px; margin: 32px auto; padding: 32px; background-color: #FFFFFF; border-radius: 6px; box-shadow: 0 0 15px rgba(0,0,0,0.07);`
    *   **Labels:** `font-family: 'Lato', sans-serif; font-weight: 600; font-size: 1rem; color: #0D1B2A; display: block; margin-bottom: 8px;`
    *   **Inputs de Texto e Select Box:** `width: 100%; padding: 12px; margin-bottom: 16px; border: 1px solid #CCCCCC; border-radius: 4px; outline: none; font-family: 'Lato', sans-serif; font-size: 1rem; color: #0D1B2A;`
        *   **Foco:** `border-color: #B8860B; box-shadow: 0 0 0 2px rgba(184,134,11,0.2);`
    *   **Botão de Submit:** "Agendar Minha Consultoria"
        *   **Estilização:** Conforme diretrizes de Botões CTA Primário.

## 5. Fluxo do Planejamento (Mantido)

```mermaid
graph TD
    A[Início: Análise do copywriting.md] --> B{Identificar Seções e template-parts Existentes};
    B --> C[Listar Seções Não Implementadas e Nova Seção 3];
    C --> D[Para Cada Seção Não Implementada/Nova:];
    D --> D1[Definir Objetivo e Conteúdo];
    D1 --> D2[Planejar Componentes e Estilização (Modo Lovable)];
    D2 --> D3[Sugerir Nome para template-part];
    D --> E[Revisar Otimização da Chamada para Ação Final];
    E --> F[Criar arquivo planejamento_copywriting_flaviaadv.md com o plano atualizado];
    F --> G[Apresentar Plano ao Usuário para Aprovação];
    G -- Aprovação --> H[Solicitar Mudança para Modo Code para Implementação];
    G -- Revisão Necessária --> D;