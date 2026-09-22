# Guia de Arquitetura, Personalização e Extensão do PlotTwist

> Documentação do protótipo `index.html` para a disciplina de Construção de Aplicação Web.
>
> **Objetivo deste documento:** explicar o código de forma didática, permitindo que alguém que ainda está aprendendo HTML e CSS consiga localizar cada parte, entender como ela funciona, alterar o conteúdo, criar novos componentes e ampliar a interface sem precisar compreender a aplicação final inteira.
>
> **Escopo desta versão:** o protótipo foi construído deliberadamente com **HTML + CSS**, sem JavaScript próprio. A ideia desta etapa é demonstrar visualmente a interface, a navegação e os fluxos previstos para o sistema. A implementação real de API, banco de dados, autenticação, persistência, busca dinâmica e estatísticas calculadas fica para etapas posteriores.

---

## 1. Antes de começar

O arquivo atual foi pensado como um protótipo visual. Por isso, algumas partes parecem interativas, mas não representam ainda uma implementação completa do sistema.

O projeto usa HTML e CSS para criar, entre outras coisas:

- tela de login demonstrativa;
- navegação entre abas;
- sidebar dinâmica;
- filtros do catálogo;
- filtro por tipo audiovisual;
- marcação de episódios como vistos ou pendentes;
- abertura de modais;
- cards de obras;
- indicadores e gráficos;
- layout responsivo.

Esses comportamentos são obtidos com recursos do próprio HTML e CSS, principalmente `radio`, `checkbox`, `label`, `:checked`, `:target`, seletores de irmãos e atributos `data-*`.

O arquivo não contém JavaScript próprio. Também não deve ser interpretado como o sistema final. Os dados exibidos são dados de demonstração usados para mostrar como a interface poderá funcionar.

---

# Índice

- [1. Antes de começar](#1-antes-de-comecar)
- [2. Mapa rápido do arquivo](#2-mapa-rápido-do-arquivo)
- [3. Como localizar qualquer coisa no código](#3-como-localizar-qualquer-coisa-no-código)
- [4. Estrutura básica do documento HTML](#4-estrutura-básica-do-documento-html)
- [5. O bloco `<style>`](#5-o-bloco-style)
- [6. Variáveis globais com `:root`](#6-variáveis-globais-com-root)
- [7. Reset global](#7-reset-global)
- [8. Estilos gerais de `html` e `body`](#8-estilos-gerais-de-html-e-body)
- [9. O sistema de estados sem JavaScript](#9-o-sistema-de-estados-sem-javascript)
- [10. Por que `radio` precisa do atributo `name`](#10-por-que-radio-precisa-do-atributo-name)
- [11. O seletor `~` é fundamental neste projeto](#11-o-seletor--é-fundamental-neste-projeto)
- [12. Simulação do estado de login](#12-simulação-do-estado-de-login)
- [13. Tela de login](#13-tela-de-login)
- [14. Estrutura da aplicação principal](#14-estrutura-da-aplicação-principal)
- [15. Cabeçalho principal](#15-cabeçalho-principal)
- [16. Usuário e botão de saída](#16-usuário-e-botão-de-saída)
- [17. Sidebar](#17-sidebar)
- [18. Submenus contextuais da sidebar](#18-submenus-contextuais-da-sidebar)
- [19. Sidebar do Perfil](#19-sidebar-do-perfil)
- [20. Sidebar do Catálogo](#20-sidebar-do-catálogo)
- [21. Como os filtros do catálogo funcionam](#21-como-os-filtros-do-catálogo-funcionam)
- [22. O que são os atributos `data-*`](#22-o-que-são-os-atributos-data)
- [23. Reutilizando `data-*` para criar novos filtros](#23-reutilizando-data-para-criar-novos-filtros)
- [24. Conteúdo principal e sistema de abas](#24-conteúdo-principal-e-sistema-de-abas)
- [25. Como adicionar uma nova aba](#25-como-adicionar-uma-nova-aba)
- [26. Perfil](#26-perfil)
- [27. Cartão lateral do perfil](#27-cartão-lateral-do-perfil)
- [28. Conquistas e medalhas](#28-conquistas-e-medalhas)
- [29. Estatísticas do perfil](#29-estatísticas-do-perfil)
- [30. Acesso às Estatísticas para Nerds](#30-acesso-às-estatísticas-para-nerds)
- [31. Catálogo](#31-catálogo)
- [32. Cabeçalho do catálogo](#32-cabeçalho-do-catálogo)
- [33. Estrutura de um card audiovisual](#33-estrutura-de-um-card-audiovisual)
- [34. Como adicionar um novo card](#34-como-adicionar-um-novo-card)
- [35. O conceito de status no protótipo](#35-o-conceito-de-status-no-protótipo)
- [36. Rastreamento de episódios](#36-rastreamento-de-episódios)
- [37. Como o estado do episódio muda visualmente](#37-como-o-estado-do-episódio-muda-visualmente)
- [38. Como adicionar outro episódio](#38-como-adicionar-outro-episódio)
- [39. Filtros da área Audiovisual](#39-filtros-da-área-audiovisual)
- [40. Filtro por filme ou série na área Audiovisual](#40-filtro-por-filme-ou-série-na-área-audiovisual)
- [41. Diferença entre Catálogo e Audiovisual no protótipo](#41-diferença-entre-catálogo-e-audiovisual-no-protótipo)
- [42. Estatísticas](#42-estatísticas)
- [43. KPI](#43-kpi)
- [44. Como adicionar um novo KPI](#44-como-adicionar-um-novo-kpi)
- [45. Gráfico de barras](#45-gráfico-de-barras)
- [46. Como o tamanho da barra é definido](#46-como-o-tamanho-da-barra-é-definido)
- [47. Como adicionar uma nova barra ao gráfico](#47-como-adicionar-uma-nova-barra-ao-gráfico)
- [48. Modais sem JavaScript](#48-modais-sem-javascript)
- [49. Como o modal é aberto](#49-como-o-modal-é-aberto)
- [50. Regra de ouro dos modais](#50-regra-de-ouro-dos-modais)
- [51. Como criar um novo modal de obra](#51-como-criar-um-novo-modal-de-obra)
- [52. Fechamento dos modais](#52-fechamento-dos-modais)
- [53. Modal de Estatísticas para Nerds](#53-modal-de-estatísticas-para-nerds)
- [54. Animações](#54-animações)
- [55. Responsividade](#55-responsividade)
- [56. Como a responsividade do perfil funciona](#56-como-a-responsividade-do-perfil-funciona)
- [57. Como a responsividade dos cards funciona](#57-como-a-responsividade-dos-cards-funciona)
- [58. O que está fora do escopo desta entrega](#58-o-que-está-fora-do-escopo-desta-entrega)
- [59–70. O que ainda falta representar visualmente](#59-o-que-ainda-falta-representar-visualmente-no-protótipo)
- [71. Organização recomendada para futuras extensões](#71-organização-recomendada-para-futuras-extensões)
- [72. Convenções de nomes usadas no projeto](#72-convenções-de-nomes-usadas-no-projeto)
- [73. O papel de `class` e `id`](#73-o-papel-de-class-e-id)
- [74. Regra importante: não duplicar `id`](#74-regra-importante-não-duplicar-id)
- [75. Dependências externas atuais](#75-dependências-externas-atuais)
- [76. Como trocar uma imagem](#76-como-trocar-uma-imagem)
- [77. Como trocar um texto](#77-como-trocar-um-texto)
- [78. Como trocar uma cor específica](#78-como-trocar-uma-cor-específica)
- [79. Como alterar o tamanho de um card](#79-como-alterar-o-tamanho-de-um-card)
- [80. Como aumentar ou diminuir a quantidade de cards por linha](#80-como-aumentar-ou-diminuir-a-quantidade-de-cards-por-linha)
- [81. Como adicionar uma nova classe visual](#81-como-adicionar-uma-nova-classe-visual)
- [82. Como criar um item de sidebar](#82-como-criar-um-item-de-sidebar)
- [83. Como criar uma nova seção interna](#83-como-criar-uma-nova-seção-interna)
- [84. Quando criar uma nova classe e quando reutilizar uma existente](#84-quando-criar-uma-nova-classe-e-quando-reutilizar-uma-existente)
- [85. O que não deve ser feito ao expandir o protótipo](#85-o-que-não-deve-ser-feito-ao-expandir-o-protótipo)
- [86. Sugestão de fluxo para implementar uma nova funcionalidade visual](#86-sugestão-de-fluxo-para-implementar-uma-nova-funcionalidade-visual)
- [87. Relação entre o protótipo atual e os Requisitos Funcionais](#87-relação-entre-o-protótipo-atual-e-os-requisitos-funcionais)
- [88. Relação com os Requisitos Não Funcionais](#88-relação-com-os-requisitos-não-funcionais)
- [89. Relação com as Regras de Negócio](#89-relação-com-as-regras-de-negócio)
- [90. Sugestão de ordem para completar a UI do protótipo](#90-sugestão-de-ordem-para-completar-a-ui-do-protótipo)
- [91. O que pode continuar somente em HTML + CSS](#91-o-que-pode-continuar-somente-em-html--css)
- [92. O que provavelmente exigirá JavaScript futuramente](#92-o-que-provavelmente-exigirá-javascript-futuramente)
- [93. Atualizações futuras com a API do TMDb](#93-atualizações-futuras-com-a-api-do-tmdb)
- [94. Possível evolução da arquitetura](#94-possível-evolução-da-arquitetura)
- [95. Checklist para quem vai modificar o arquivo](#95-checklist-para-quem-vai-modificar-o-arquivo)
- [96. Referência rápida dos principais componentes](#96-referência-rápida-dos-principais-componentes)
- [97. Referência rápida: "quero alterar..."](#97-referência-rápida-quero-alterar)
- [98. Observações importantes sobre o estado atual do protótipo](#98-observações-importantes-sobre-o-estado-atual-do-protótipo)
- [99. Por que manter HTML + CSS neste estágio](#99-por-que-manter-html--css-neste-estágio)
- [100. Resumo final da arquitetura](#100-resumo-final-da-arquitetura)
- [101. Filosofia para quem vai continuar o código](#101-filosofia-para-quem-vai-continuar-o-código)
- [102. Próxima referência durante o desenvolvimento](#102-próxima-referência-durante-o-desenvolvimento)

---

# 2. Mapa rápido do arquivo

O `index.html` possui aproximadamente 2.000 linhas e está organizado em duas grandes partes:

```text
index.html
│
├── <head>
│   ├── metadados
│   ├── título
│   └── <style>
│       ├── variáveis globais
│       ├── estilos gerais
│       ├── login
│       ├── cabeçalho
│       ├── sidebar
│       ├── abas
│       ├── perfil
│       ├── catálogo
│       ├── rastreador de episódios
│       ├── audiovisual
│       ├── estatísticas
│       ├── modais
│       └── responsividade
│
└── <body>
    ├── controles invisíveis de estado
    ├── tela de login
    ├── aplicação principal
    │   ├── cabeçalho
    │   ├── sidebar
    │   └── conteúdo principal
    │       ├── Perfil
    │       ├── Catálogo
    │       ├── Audiovisual
    │       └── Estatísticas
    └── modais
```

### Localização aproximada no código atual

| Parte | Localização no `index.html` |
|---|---:|
| Metadados e `<title>` | linhas 1–8 |
| Variáveis e estilos gerais | linhas 9–42 |
| Estado de login | linhas 43–63 |
| Tela de login | linhas 65–196 e 1207–1241 |
| Estrutura da aplicação | linhas 198–324 e 1243–1363 |
| Sidebar | linhas 330–498 e 1272–1363 |
| Controle de abas | linhas 475–520 e 1191–1194 |
| Perfil | linhas 522–724 e 1366–1455 |
| Cards e catálogo | linhas 725–911 e 1457–1591 |
| Rastreamento de episódios | linhas 911–986 e 1593–1661 |
| Filtros de audiovisual | linhas 987–1028 e 1663–1833 |
| Estatísticas | linhas 1029–1093 e 1834–1926 |
| Modais | linhas 1094–1169 e 1928–2070 |
| Responsividade | linhas 1170–1185 |

> **Importante:** essas linhas correspondem à versão documentada neste momento. Se o HTML crescer ou for reorganizado, os números podem mudar. Por isso, os principais identificadores (`id`, `class` e `name`) também são informados ao longo do documento. Eles são a forma mais segura de localizar um componente depois de modificações.

---

# 3. Como localizar qualquer coisa no código

Antes de aprender a editar, é importante saber procurar.

No editor de código, use `Ctrl + F` e pesquise por:

| Quero encontrar... | Procure por... |
|---|---|
| Cores principais | `:root` |
| Nome PlotTwist | `<title>`, `brand-title` |
| Login | `login-view` |
| Usuário do login | `login-username` |
| Senha demonstrativa | `login-password` |
| Abas | `name="main-tab"` |
| Perfil | `view-perfil` |
| Catálogo | `view-catalogo` |
| Audiovisual | `view-audiovisual` |
| Estatísticas | `view-estatisticas` |
| Sidebar | `sidebar-drawer` |
| Opções do perfil | `sidebar-perfil` |
| Filtros do catálogo | `name="cat-filter"` |
| Filtros audiovisuais | `name="av-filter"` |
| Cards | `media-card` |
| Status | `data-status` |
| Favoritos | `data-fav` |
| Tipo de mídia | `data-format` |
| Episódios | `ep-checkbox-native` |
| Gráficos | `chart-fill` |
| Modais | `css-modal` ou `modal-work-` |
| Responsividade | `@media` |

Essa tabela é a principal referência para quem ainda está aprendendo. Em vez de procurar uma linha específica, procure primeiro pelo nome do componente.

---

# 4. Estrutura básica do documento HTML

O começo do arquivo é:

```html
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PlotTwist</title>
  <style>
```

## 4.1 `<!DOCTYPE html>`

```html
<!DOCTYPE html>
```

Informa ao navegador que o documento usa HTML5.

Não é um elemento visual. É uma declaração que ajuda o navegador a interpretar o documento no modo esperado.

---

## 4.2 `<html lang="pt-BR">`

```html
<html lang="pt-BR">
```

O elemento `<html>` envolve toda a página.

O atributo:

```html
lang="pt-BR"
```

indica que o conteúdo principal está em português do Brasil.

Isso é importante para navegadores e tecnologias assistivas, como leitores de tela.

---

## 4.3 `<meta charset="UTF-8">`

```html
<meta charset="UTF-8">
```

Define a codificação de caracteres utilizada pela página.

O UTF-8 permite representar corretamente letras, acentos e símbolos usados no projeto, como:

```text
ç ã é ô ★ ✓ ❤️ 🤓
```

---

## 4.4 `<meta name="viewport">`

```html
<meta name="viewport" content="width=device-width, initial-scale=1.0">
```

Essa configuração faz o navegador de dispositivos móveis trabalhar com a largura real da tela.

O `viewport` não deixa uma página responsiva sozinho. A responsividade é construída no CSS. Porém, essa configuração é importante para que o CSS responsivo se comporte corretamente em navegadores móveis.

---

## 4.5 `<title>`

```html
<title>PlotTwist</title>
```

Define o título da página exibido na aba do navegador.

Para trocar o nome:

```html
<title>Novo Nome</title>
```

---

# 5. O bloco `<style>`

O CSS inteiro do projeto fica dentro de:

```html
<style>
  /* regras CSS */
</style>
```

Isso significa que, por enquanto, HTML e CSS estão concentrados em um único arquivo.

Para uma disciplina inicial, essa escolha é prática porque basta abrir `index.html` para visualizar tudo.

Em um projeto maior, o CSS poderia futuramente ser separado em `css/style.css`, mas essa separação não é necessária para o protótipo atual.

---

# 6. Variáveis globais com `:root`

O primeiro grande bloco do CSS é:

```css
:root {
  --pt-bg: #121212;
  --pt-surface: #1E1E24;
  --pt-surface-hover: #26262E;
  --pt-sidebar: #141418;
  --pt-sidebar-hover: #181820;
  --pt-primary: #620C8D;
  --pt-primary-hover: #7b11b0;
  --pt-primary-border: #8B24BE;
  --pt-cyan: #00E5FF;
  --pt-orange: #F97316;
  --pt-emerald: #10B981;
  --pt-text: #F3F4F6;
  --pt-text-muted: #9CA3AF;
  --pt-border: #27272A;
  --pt-border-active: #3F3F46;
  --font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}
```

## 6.1 O que é `:root`?

`:root` seleciona o elemento raiz do documento, normalmente o `<html>`.

Ele é usado aqui para armazenar **variáveis CSS globais**, chamadas de propriedades personalizadas.

Por exemplo:

```css
--pt-cyan: #00E5FF;
```

Depois essa variável pode ser usada assim:

```css
color: var(--pt-cyan);
```

Isso evita repetir a mesma cor em vários lugares.

### Exemplo

Se quiser mudar o ciano de toda a interface, em vez de procurar dezenas de ocorrências, basta alterar:

```css
--pt-cyan: #00E5FF;
```

para outra cor:

```css
--pt-cyan: #00FFFF;
```

Todas as regras que utilizam `var(--pt-cyan)` acompanharão a mudança.

---

# 7. Reset global

Logo depois das variáveis existe:

```css
*, *::before, *::after {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}
```

O seletor `*` representa praticamente todos os elementos.

O projeto zera `margin` e `padding` padrão do navegador para ganhar maior controle sobre o layout.

`box-sizing: border-box` faz com que `width` e `height` considerem também `padding` e `border` dentro do tamanho declarado.

Esse comportamento facilita muito o cálculo dos tamanhos dos cards, campos e caixas.

---

# 8. Estilos gerais de `html` e `body`

```css
html, body {
  width: 100%;
  min-height: 100vh;
  background-color: var(--pt-bg);
  color: var(--pt-text);
  font-family: var(--font-family);
  line-height: 1.5;
  -webkit-font-smoothing: antialiased;
}
```

### O que cada parte faz

`width: 100%` ocupa toda a largura disponível.

`min-height: 100vh` faz o documento ter pelo menos a altura da janela.

`background-color` usa a variável do fundo principal.

`color` define a cor padrão do texto.

`font-family` centraliza a escolha de fontes.

`line-height: 1.5` melhora o espaçamento vertical das linhas.

---

# 9. O sistema de estados sem JavaScript

Essa é a parte mais importante do projeto para entender como as interações funcionam sem JavaScript.

O código usa inputs invisíveis:

```html
<input type="checkbox" id="auth-state" class="state-toggle" checked>

<input type="radio" name="main-tab" id="tab-perfil-radio" class="state-toggle" checked>
<input type="radio" name="main-tab" id="tab-catalogo-radio" class="state-toggle">
<input type="radio" name="main-tab" id="tab-audiovisual-radio" class="state-toggle">
<input type="radio" name="main-tab" id="tab-estatisticas-radio" class="state-toggle">
```

O CSS esconde esses inputs:

```css
.state-toggle {
  position: absolute;
  opacity: 0;
  pointer-events: none;
  width: 0;
  height: 0;
  margin: -1px;
}
```

A ideia é usar o estado do próprio HTML como uma espécie de memória visual.

Um `checkbox` pode estar:

```text
marcado
```

ou:

```text
desmarcado
```

Um grupo de `radio` pode ter apenas uma opção selecionada.

O CSS consegue verificar esse estado com:

```css
:checked
```

---

# 10. Por que `radio` precisa do atributo `name`

As abas usam:

```html
name="main-tab"
```

Por exemplo:

```html
<input type="radio" name="main-tab" id="tab-perfil-radio">
<input type="radio" name="main-tab" id="tab-catalogo-radio">
<input type="radio" name="main-tab" id="tab-audiovisual-radio">
<input type="radio" name="main-tab" id="tab-estatisticas-radio">
```

Como possuem o mesmo `name`, fazem parte do mesmo grupo.

Isso significa que apenas uma aba pode ficar selecionada de cada vez.

O projeto possui três grupos principais de `radio`:

```text
main-tab   → abas principais
cat-filter → filtros do catálogo
av-filter  → filtros da área audiovisual
```

### Regra importante para expansão

Se você criar um novo `radio` que deve pertencer ao grupo de abas, use:

```html
name="main-tab"
```

Não coloque um `radio` de filtro dentro desse grupo, porque ele passará a disputar a seleção com as abas.

---

# 11. O seletor `~` é fundamental neste projeto

Um exemplo do código:

```css
#tab-perfil-radio:checked ~ #app-view .app-body .main-content #view-perfil {
  display: block;
}
```

Esse seletor pode parecer complicado no começo. Vamos quebrá-lo.

### Parte 1

```css
#tab-perfil-radio:checked
```

Significa:

> encontre o elemento com `id="tab-perfil-radio"` quando ele estiver marcado.

### Parte 2

```css
~ #app-view
```

O `~` significa **irmão posterior**.

Nesse HTML, os inputs ficam antes de `#app-view`:

```html
<input ... id="tab-perfil-radio">
<input ... id="tab-catalogo-radio">
<input ... id="tab-audiovisual-radio">
<input ... id="tab-estatisticas-radio">

<div id="app-view">
```

Portanto o CSS consegue olhar para um input e estilizar elementos que aparecem depois dele e estão no mesmo nível estrutural.

### Por que isso é importante?

Ao adicionar uma nova aba usando a arquitetura atual, o novo `input` precisa continuar **antes do `#app-view`** para os seletores baseados em `~` continuarem funcionando.

Essa é uma das regras estruturais mais importantes do projeto.

---

# 12. Simulação do estado de login

O primeiro controle do `<body>` é:

```html
<input type="checkbox" id="auth-state" class="state-toggle" checked>
```

O CSS usa esse estado assim:

```css
#auth-state:not(:checked) ~ #login-view {
  display: flex;
}

#auth-state:not(:checked) ~ #app-view {
  display: none;
}

#auth-state:checked ~ #login-view {
  display: none;
}

#auth-state:checked ~ #app-view {
  display: flex;
}
```

Quando `auth-state` está marcado:

```text
login escondido
app visível
```

Quando fica desmarcado:

```text
login visível
app escondido
```

### Importante

Isso representa apenas um **estado visual de autenticação** do protótipo.

Não há, nesta etapa:

- validação real de usuário;
- validação real de senha;
- sessão;
- token;
- banco de dados;
- proteção de páginas;
- autenticação no servidor.

Esse detalhe deve ser lembrado quando o projeto evoluir para a implementação real.

---

# 13. Tela de login

A estrutura começa em:

```html
<div id="login-view" class="login-wrapper">
```

Ela possui três partes principais:

```text
login-wrapper
├── login-backdrop-grid
└── login-card
    ├── logo-badge
    ├── form-group / usuário
    ├── form-group / senha
    ├── botão visual Entrar
    └── login-helper
```

---

## 13.1 Fundo do login

```html
<div class="login-backdrop-grid">
  <img src="..." alt="poster">
  <img src="..." alt="poster">
  <img src="..." alt="poster">
  <img src="..." alt="poster">
  <img src="..." alt="poster">
  <img src="..." alt="poster">
</div>
```

O CSS transforma essas imagens em uma grade de fundo.

Se quiser substituir as imagens, procure exatamente por:

```text
login-backdrop-grid
```

---

## 13.2 Cartão de login

```html
<div class="login-card">
```

Essa caixa central recebe o formulário visual.

O tamanho máximo é definido por:

```css
.login-card {
  width: 100%;
  max-width: 380px;
}
```

Assim o cartão não fica exageradamente largo em telas grandes.

---

## 13.3 Logo

```html
<div class="logo-badge">
  <span class="logo-text">
    <span class="logo-cyan">Plot</span>
    <span class="logo-orange">Twist</span>
  </span>
</div>
```

A divisão em duas `span` permite colorir `Plot` e `Twist` separadamente.

Para alterar o nome visual do aplicativo, altere este trecho e também o título da página:

```html
<title>PlotTwist</title>
```

---

## 13.4 Campo de usuário

```html
<div class="form-group">
  <label class="form-label" for="login-username">Usuário</label>
  <input type="text" id="login-username" class="form-input" value="jobson_frio" autocomplete="username">
</div>
```

O `label` descreve o campo.

O atributo:

```html
for="login-username"
```

aponta para:

```html
id="login-username"
```

Essa relação conecta o rótulo ao campo.

O `value` é apenas um valor de demonstração.

---

## 13.5 Campo de senha

```html
<div class="form-group">
  <label class="form-label" for="login-password">Senha</label>
  <input type="password" id="login-password" class="form-input" value="••••••" autocomplete="current-password">
</div>
```

O `type="password"` faz o navegador tratar o campo como senha.

Ainda assim, neste protótipo, o conteúdo não é validado.

---

## 13.6 O botão "Entrar"

O projeto usa um `label` para alterar o checkbox de autenticação:

```html
<label for="auth-state" class="btn-login">Entrar</label>
```

Como o `label` aponta para `auth-state`, clicar nele altera o checkbox.

É esse clique que faz o CSS trocar a tela de login pela aplicação.

---

# 14. Estrutura da aplicação principal

Depois do login aparece:

```html
<div id="app-view" class="app-wrapper">
```

Dentro dele existem duas áreas principais:

```text
app-view
├── header.top-header
└── app-body
    ├── aside.sidebar-drawer
    └── main.main-content
```

Essa divisão é muito importante porque será reaproveitada para praticamente todas as telas futuras.

---

# 15. Cabeçalho principal

O cabeçalho está em:

```html
<header class="top-header">
```

Ele possui três blocos:

```text
top-header
├── brand-container
├── top-nav
└── user-actions
```

---

## 15.1 Marca

```html
<label for="tab-perfil-radio" class="brand-container">
  <div class="brand-icon">PT</div>
  <div class="brand-title">
    <span class="logo-cyan">Plot</span><span class="logo-orange">Twist</span>
  </div>
</label>
```

Aqui existe outra utilização de `label` como controle sem JavaScript.

Ao clicar na marca, o usuário volta para o rádio do perfil:

```html
for="tab-perfil-radio"
```

---

## 15.2 Abas principais

```html
<nav class="top-nav">
  <label for="tab-perfil-radio" id="label-tab-perfil" class="nav-tab-btn">Perfil</label>
  <label for="tab-catalogo-radio" id="label-tab-catalogo" class="nav-tab-btn">Catálogo</label>
  <label for="tab-audiovisual-radio" id="label-tab-audiovisual" class="nav-tab-btn">Audiovisual</label>
  <label for="tab-estatisticas-radio" id="label-tab-estatisticas" class="nav-tab-btn">Estatísticas</label>
</nav>
```

Esses quatro elementos são os controles visuais das abas.

A regra que pinta a aba ativa é:

```css
#tab-perfil-radio:checked ~ #app-view .top-header #label-tab-perfil,
#tab-catalogo-radio:checked ~ #app-view .top-header #label-tab-catalogo,
#tab-audiovisual-radio:checked ~ #app-view .top-header #label-tab-audiovisual,
#tab-estatisticas-radio:checked ~ #app-view .top-header #label-tab-estatisticas {
  color: #ffffff;
  background-color: var(--pt-surface);
  border-color: var(--pt-primary);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
}
```

Observe o padrão:

```text
radio selecionado
    ↓
label correspondente
    ↓
aparência de aba ativa
```

---

# 16. Usuário e botão de saída

```html
<div class="user-actions">
  <div class="user-badge">
    <img src="..." alt="Avatar" class="user-avatar">
    <span class="user-handle">@jobson_frio</span>
  </div>

  <label for="auth-state" class="btn-logout">Sair</label>
</div>
```

O botão `Sair` aponta novamente para o checkbox:

```html
for="auth-state"
```

Quando o checkbox é desmarcado, as regras CSS exibem `#login-view` e escondem `#app-view`.

---

# 17. Sidebar

A sidebar começa em:

```html
<aside class="sidebar-drawer">
```

O CSS inicialmente usa uma largura pequena:

```css
.sidebar-drawer {
  width: 56px;
}
```

Ao passar o mouse:

```css
.sidebar-drawer:hover {
  width: 250px;
}
```

Isso cria o efeito de sidebar recolhida/expandida.

---

## 17.1 Cabeçalho da sidebar

```html
<div class="sidebar-header">
  <div class="sidebar-dot"></div>
  <span class="sidebar-title">Filtros & Navegação</span>
</div>
```

O título fica invisível enquanto a sidebar está recolhida e aparece quando ela é expandida.

---

# 18. Submenus contextuais da sidebar

As quatro áreas principais possuem containers próprios:

```html
<div id="sidebar-perfil" class="submenu-context">
```

```html
<div id="sidebar-catalogo" class="submenu-context">
```

```html
<div id="sidebar-audiovisual" class="submenu-context">
```

```html
<div id="sidebar-estatisticas" class="submenu-context">
```

Todos começam escondidos:

```css
.submenu-context {
  display: none;
  flex-direction: column;
  gap: 0.35rem;
}
```

Depois o CSS mostra apenas o submenu correspondente à aba escolhida:

```css
#tab-perfil-radio:checked ~ #app-view .app-body .sidebar-drawer #sidebar-perfil {
  display: flex;
}

#tab-catalogo-radio:checked ~ #app-view .app-body .sidebar-drawer #sidebar-catalogo {
  display: flex;
}

#tab-audiovisual-radio:checked ~ #app-view .app-body .sidebar-drawer #sidebar-audiovisual {
  display: flex;
}

#tab-estatisticas-radio:checked ~ #app-view .app-body .sidebar-drawer #sidebar-estatisticas {
  display: flex;
}
```

### Padrão para entender

```text
aba selecionada
    ↓
submenu correspondente
    ↓
sidebar muda seu conteúdo
```

Esse padrão será essencial caso seja criada uma nova aba no futuro.

---

# 19. Sidebar do Perfil

Atualmente:

```html
<div id="sidebar-perfil" class="submenu-context">
  <div class="sidebar-section-header">Opções do Perfil</div>

  <label for="tab-perfil-radio" class="sidebar-item">
    <span class="sidebar-icon">👤</span>
    <span class="sidebar-label">Ver Meu Perfil</span>
  </label>

  <a href="#modal-nerd" class="sidebar-item">
    <span class="sidebar-icon">🤓</span>
    <span class="sidebar-label">Estatísticas Nerds</span>
  </a>
</div>
```

A primeira opção volta para o perfil.

A segunda abre um modal usando:

```html
href="#modal-nerd"
```

Esse valor deve corresponder exatamente ao `id` do modal:

```html
<div id="modal-nerd" class="css-modal">
```

---

# 20. Sidebar do Catálogo

```html
<div id="sidebar-catalogo" class="submenu-context">
```

Os filtros são `radio` do grupo:

```html
name="cat-filter"
```

Exemplo:

```html
<label for="cat-watching" id="sidebar-cat-watching" class="sidebar-item">
  <span class="sidebar-icon">👁️</span>
  <span class="sidebar-label" style="color: var(--pt-cyan);">
    Assistindo <span class="badge-count">3</span>
  </span>
</label>
```

O `for` conecta a opção da sidebar ao input:

```html
<input type="radio" name="cat-filter" id="cat-watching" class="state-toggle">
```

Quando o `radio` é marcado, o CSS também destaca o item da sidebar.

---

# 21. Como os filtros do catálogo funcionam

A regra está nesta região do CSS:

```css
#cat-watching:checked ~ #app-view .app-body .main-content .catalog-cards-grid .media-card:not([data-status="assistindo"]),
#cat-watched:checked ~ #app-view .app-body .main-content .catalog-cards-grid .media-card:not([data-status="assistido"]),
#cat-plan:checked ~ #app-view .app-body .main-content .catalog-cards-grid .media-card:not([data-status="pretendo"]),
#cat-dropped:checked ~ #app-view .app-body .main-content .catalog-cards-grid .media-card:not([data-status="abandonado"]),
#cat-fav:checked ~ #app-view .app-body .main-content .catalog-cards-grid .media-card:not([data-fav="true"]) {
  display: none;
}
```

Vamos entender um caso:

```css
#cat-watching:checked
```

O filtro `Assistindo` está selecionado.

Depois:

```css
.media-card:not([data-status="assistindo"])
```

Isso encontra todos os cards que **não** possuem:

```html
data-status="assistindo"
```

E:

```css
display: none;
```

faz esses cards desaparecerem.

### Resultado visual

Se um card possui:

```html
data-status="assistindo"
```

ele permanece.

Se possui:

```html
data-status="assistido"
```

ou qualquer outro valor, é escondido quando o filtro Assistindo está ativo.

---

# 22. O que são os atributos `data-*`

Essa é uma das melhores partes da arquitetura atual para aprendizado e extensão.

Exemplo:

```html
<div class="media-card" data-status="assistido" data-fav="true">
```

Os atributos:

```text
data-status

data-fav
```

são atributos personalizados de dados do HTML.

Eles guardam informações sobre o elemento.

No projeto:

```text
data-status → estado da obra

data-fav → se é favorita

data-format → tipo da mídia
```

Exemplos existentes:

```html
data-status="assistindo"
data-status="assistido"
data-status="pretendo"
data-status="abandonado"
```

```html
data-fav="true"
data-fav="false"
```

```html
data-format="filme"
data-format="serie"
```

---

# 23. Reutilizando `data-*` para criar novos filtros

Imagine que futuramente você queira um filtro para favoritos.

O HTML já usa:

```html
data-fav="true"
```

Então o CSS pode procurar:

```css
[data-fav="true"]
```

O projeto atual faz isso com:

```css
.media-card:not([data-fav="true"])
```

Essa arquitetura permite acrescentar regras sem mudar a estrutura básica do card.

---

# 24. Conteúdo principal e sistema de abas

O conteúdo começa em:

```html
<main class="main-content">
```

Dentro dele existem quatro seções:

```html
<section id="view-perfil" class="tab-section">
```

```html
<section id="view-catalogo" class="tab-section">
```

```html
<section id="view-audiovisual" class="tab-section">
```

```html
<section id="view-estatisticas" class="tab-section">
```

Todas começam escondidas:

```css
.tab-section {
  display: none;
  animation: fadeIn 0.25s ease forwards;
}
```

Depois cada `radio` mostra a seção correspondente:

```css
#tab-perfil-radio:checked ~ #app-view .app-body .main-content #view-perfil {
  display: block;
}

#tab-catalogo-radio:checked ~ #app-view .app-body .main-content #view-catalogo {
  display: block;
}

#tab-audiovisual-radio:checked ~ #app-view .app-body .main-content #view-audiovisual {
  display: block;
}

#tab-estatisticas-radio:checked ~ #app-view .app-body .main-content #view-estatisticas {
  display: block;
}
```

O sistema de abas, portanto, possui duas partes que precisam ser mantidas sincronizadas:

```text
1. input radio
2. seção de conteúdo
```

E uma terceira parte controla a aparência da navegação:

```text
3. label da aba ativa
```

---

# 25. Como adicionar uma nova aba

Esta é uma das operações mais importantes para quem vai estender o projeto.

Suponha que a equipe queira criar uma aba chamada `Comunidade`.

## Passo 1 — criar o radio

Na região dos controles de estado, antes de `#app-view`:

```html
<input type="radio" name="main-tab" id="tab-comunidade-radio" class="state-toggle">
```

O `name` precisa ser:

```html
name="main-tab"
```

porque esse é o grupo das abas principais.

---

## Passo 2 — criar a opção visual no cabeçalho

Dentro de `.top-nav`:

```html
<label for="tab-comunidade-radio" id="label-tab-comunidade" class="nav-tab-btn">
  Comunidade
</label>
```

O `for` precisa ser exatamente igual ao `id` do radio.

---

## Passo 3 — criar a área de conteúdo

Dentro de `.main-content`:

```html
<section id="view-comunidade" class="tab-section">
  <div class="section-header-row">
    <div>
      <span class="tag-badge">Nova área</span>
      <h2 class="section-title">Comunidade</h2>
      <p class="section-desc">Conteúdo da nova aba.</p>
    </div>
  </div>
</section>
```

---

## Passo 4 — fazer o CSS mostrar a aba

Adicionar:

```css
#tab-comunidade-radio:checked ~ #app-view .app-body .main-content #view-comunidade {
  display: block;
}
```

---

## Passo 5 — destacar a aba ativa

Adicionar ao conjunto existente:

```css
#tab-comunidade-radio:checked ~ #app-view .top-header #label-tab-comunidade {
  color: #ffffff;
  background-color: var(--pt-surface);
  border-color: var(--pt-primary);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
}
```

---

## Passo 6 — criar a área da sidebar

Na sidebar:

```html
<div id="sidebar-comunidade" class="submenu-context">
  <div class="sidebar-section-header">Comunidade</div>

  <label for="tab-comunidade-radio" class="sidebar-item">
    <span class="sidebar-icon">👥</span>
    <span class="sidebar-label">Visão Geral</span>
  </label>
</div>
```

E adicionar:

```css
#tab-comunidade-radio:checked ~ #app-view .app-body .sidebar-drawer #sidebar-comunidade {
  display: flex;
}
```

### Resumo da regra

Para criar uma nova aba completa, é necessário conectar:

```text
radio
 ↓
label da aba
 ↓
seção view-*
 ↓
regra display
 ↓
sidebar correspondente
```

---

# 26. Perfil

A seção começa em:

```html
<section id="view-perfil" class="tab-section">
```

Ela possui dois grandes blocos:

```text
profile-grid-layout
├── profile-sidebar-card
└── profile-cards-grid
```

O layout utiliza CSS Grid:

```css
.profile-grid-layout {
  display: grid;
  grid-template-columns: 340px 1fr;
  gap: 1.75rem;
  align-items: start;
}
```

Isso cria:

```text
┌──────────────┬──────────────────────────┐
│ perfil       │ cartões de estatísticas  │
│ 340px        │ restante do espaço       │
└──────────────┴──────────────────────────┘
```

---

# 27. Cartão lateral do perfil

```html
<div class="profile-sidebar-card">
```

Ele contém:

```text
profile-sidebar-card
├── profile-banner
└── profile-body
    ├── avatar
    ├── nome
    ├── status
    ├── badges
    └── quote
```

---

## 27.1 Banner

```html
<div class="profile-banner">
  <img src="..." alt="Banner">
</div>
```

O tamanho visual é definido por:

```css
.profile-banner {
  height: 130px;
}
```

Para trocar o banner, altere a URL da imagem dentro dessa área.

---

## 27.2 Avatar

```html
<div class="avatar-wrapper">
  <img src="..." alt="Foto Perfil" class="profile-avatar-img">
</div>
```

A imagem recebe formato circular por:

```css
border-radius: 9999px;
```

---

## 27.3 Nome e status

```html
<h2 class="profile-name">Jobson</h2>
<p class="profile-status">O vazio me consome</p>
```

Para trocar os dados demonstrativos, altere diretamente o texto.

---

# 28. Conquistas e medalhas

A área de conquistas usa:

```html
<div class="badges-box">
  <div class="badges-title">Insígnias Conquistadas (RF09)</div>
  <div class="badges-flex">
    <div class="badge-pill badge-yellow">💡 Maratonista</div>
    <div class="badge-pill badge-cyan">💡 Lobo Sci-Fi</div>
    <div class="badge-pill badge-purple">💡 Crítico Cult</div>
  </div>
</div>
```

O sistema visual possui classes específicas para cores:

```css
.badge-yellow { color: #fde047; }
.badge-cyan { color: var(--pt-cyan); }
.badge-purple { color: #d8b4fe; }
```

### Para adicionar outra conquista

Basta copiar uma estrutura:

```html
<div class="badge-pill badge-cyan">🏆 Nova Conquista</div>
```

Se quiser outra cor, crie uma nova classe CSS.

---

# 29. Estatísticas do perfil

Os cartões usam:

```html
<div class="profile-stat-card">
```

Cada cartão normalmente possui:

```text
imagem ou ícone
     ↓
card-info
     ├── card-title
     ├── card-value
     └── card-footnote
```

Exemplo atual:

```html
<div class="profile-stat-card">
  <img src="..." alt="Thumb" class="card-thumb">
  <div class="card-info">
    <h3 class="card-title">Tempo total</h3>
    <div class="card-value">12 anos</div>
    <div class="card-footnote">RN02 / RN03 computado</div>
  </div>
</div>
```

### Para adicionar um novo indicador

Copie o bloco e altere:

```html
<h3 class="card-title">Novo indicador</h3>
<div class="card-value">123</div>
<div class="card-footnote">Descrição</div>
```

---

# 30. Acesso às Estatísticas para Nerds

O último cartão do perfil usa:

```html
<div class="card-nerd-icon">🤓</div>
<div class="card-info">
  <h3 class="card-title">Estatísticas<br>para nerds</h3>
  <a href="#modal-nerd" class="btn-ir">ir</a>
</div>
```

O link:

```html
href="#modal-nerd"
```

abre:

```html
<div id="modal-nerd" class="css-modal">
```

Esse mecanismo é explicado com mais detalhes na seção de modais.

---

# 31. Catálogo

A seção começa em:

```html
<section id="view-catalogo" class="tab-section">
```

Ela possui:

```text
cabeçalho
↓
grade de cards
↓
rastreador de episódios
```

---

# 32. Cabeçalho do catálogo

```html
<div class="section-header-row">
  <div>
    <span class="tag-badge">Requisito RF03</span>
    <h2 class="section-title">Catálogo de Listas Pessoais</h2>
    <p class="section-desc">Classificação pessoal das suas obras. Filtre através do submenu lateral esquerdo.</p>
  </div>

  <label for="tab-audiovisual-radio" class="btn-ir" ...>
    + Adicionar Obras (Audiovisual)
  </label>
</div>
```

O botão `+ Adicionar Obras` leva para a aba audiovisual usando o mesmo mecanismo das abas.

---

# 33. Estrutura de um card audiovisual

Um card atual possui esta estrutura básica:

```html
<div class="media-card" data-status="assistido" data-fav="true">
  <div class="media-thumb-box">
    <img src="..." alt="Interestelar" class="media-thumb-img">
    <span class="media-badge-top-left">FILME • +10</span>
    <span class="media-badge-top-right">★ 9.4</span>
  </div>

  <div class="media-card-body">
    <div>
      <h3 class="media-card-title">Interestelar</h3>
      <div class="media-card-meta">2014 • Sci-Fi • 169 min</div>
      <span class="status-indicator-tag status-assistido">✓ Assistido</span>
    </div>

    <div class="media-card-actions">
      <a href="#modal-work-1" class="btn-card-detail">Ver Detalhes</a>
    </div>
  </div>
</div>
```

---

## 33.1 `media-card`

```html
<div class="media-card">
```

É o contêiner principal da obra.

Se quiser mudar aparência de **todos os cards**, procure:

```css
.media-card {
```

---

## 33.2 `data-status`

```html
data-status="assistido"
```

Guarda o status usado pelo filtro do catálogo.

Valores presentes atualmente:

```text
assistindo
assistido
pretendo
abandonado
```

### Atenção ao requisito

O RF03 também prevê:

```text
Reassistido
```

Esse estado ainda não está representado nos cards atuais. Ele deve ser tratado como uma pendência visual do protótipo, não como algo já implementado.

---

## 33.3 `data-fav`

```html
data-fav="true"
```

Representa visualmente se a obra é favorita.

Para um card não favorito:

```html
data-fav="false"
```

---

## 33.4 Imagem do card

```html
<img src="..." alt="Interestelar" class="media-thumb-img">
```

`src` define a imagem.

`alt` descreve a imagem.

`class` conecta a imagem às regras visuais.

---

## 33.5 Selo do tipo e classificação

```html
<span class="media-badge-top-left">FILME • +10</span>
```

Mostra informações sobre a mídia.

---

## 33.6 Nota

```html
<span class="media-badge-top-right">★ 9.4</span>
```

É apenas um valor visual nesta etapa.

No futuro, a nota deverá vir dos dados reais do usuário e/ou da plataforma.

---

## 33.7 Status visual

```html
<span class="status-indicator-tag status-assistido">✓ Assistido</span>
```

A classe geral:

```text
status-indicator-tag
```

define a forma do selo.

A classe específica define sua aparência:

```text
status-assistindo
status-assistido
status-pretendo
status-abandonado
```

---

# 34. Como adicionar um novo card

Para criar uma obra nova, copie um card existente:

```html
<div class="media-card" data-status="assistindo" data-fav="false">
  <div class="media-thumb-box">
    <img src="URL_DA_IMAGEM" alt="Título" class="media-thumb-img">
    <span class="media-badge-top-left">FILME • +14</span>
    <span class="media-badge-top-right">★ 8.5</span>
  </div>

  <div class="media-card-body">
    <div>
      <h3 class="media-card-title">Novo Título</h3>
      <div class="media-card-meta">2026 • Sci-Fi • 120 min</div>
      <span class="status-indicator-tag status-assistindo">👁️ Assistindo</span>
    </div>

    <div class="media-card-actions">
      <a href="#modal-work-7" class="btn-card-detail">Ver Detalhes</a>
    </div>
  </div>
</div>
```

No futuro, quando a API do TMDb estiver sendo usada, essa estrutura deverá ser preenchida dinamicamente em vez de ser escrita manualmente para cada obra.

---

# 35. O conceito de status no protótipo

Atualmente o catálogo demonstra quatro estados:

```text
Assistindo
Assistido
Pretendo Assistir
Abandonado
```

Esses estados aparecem tanto como:

```html
data-status="..."
```

quanto como classes visuais:

```text
status-assistindo
status-assistido
status-pretendo
status-abandonado
```

A separação é importante:

```text
data-status
→ dado usado pela lógica visual do filtro

status-*
→ aparência visual do selo
```

Esse padrão facilita futuras extensões.

---

# 36. Rastreamento de episódios

O protótipo também demonstra a regra de acompanhamento granular de episódios.

A estrutura atual usa:

```html
<div class="ep-checkbox-item">
  <input type="checkbox" id="ep1" class="ep-checkbox-native" checked>

  <label for="ep1" class="ep-label-card">
    <div>
      <div style="font-size: 0.85rem; font-weight: 800;">1. Segredos</div>
      <div style="font-size: 0.7rem; color: var(--pt-text-muted);">51 minutos</div>
    </div>
    <span class="ep-badge-status"></span>
  </label>
</div>
```

O checkbox controla o estado do episódio.

A label é o cartão clicável.

---

# 37. Como o estado do episódio muda visualmente

O CSS usa:

```css
.ep-checkbox-native:checked + .ep-label-card {
  background-color: rgba(6, 78, 59, 0.4);
  border-color: rgba(16, 185, 129, 0.5);
  color: #ffffff;
}
```

Isso significa:

```text
checkbox marcado
   ↓
label imediatamente seguinte
   ↓
cartão fica com aparência de concluído
```

Para o status textual, o projeto utiliza pseudo-elemento:

```css
.ep-checkbox-native:not(:checked) + .ep-label-card .ep-badge-status::before {
  content: "Pendente";
}
```

E quando está marcado:

```css
.ep-checkbox-native:checked + .ep-label-card .ep-badge-status::before {
  content: "✓ Visto";
}
```

---

# 38. Como adicionar outro episódio

Copie:

```html
<div class="ep-checkbox-item">
  <input type="checkbox" id="ep7" class="ep-checkbox-native">
  <label for="ep7" class="ep-label-card">
    <div>
      <div style="font-size: 0.85rem; font-weight: 800;">7. Novo Episódio</div>
      <div style="font-size: 0.7rem; color: var(--pt-text-muted);">50 minutos</div>
    </div>
    <span class="ep-badge-status"></span>
  </label>
</div>
```

A regra mais importante é:

```html
id="ep7"
```

deve corresponder a:

```html
for="ep7"
```

Além disso, cada `id` precisa ser único no documento.

---

# 39. Filtros da área Audiovisual

A seção começa em:

```html
<section id="view-audiovisual" class="tab-section">
```

O filtro visual utiliza:

```html
<div class="filter-panel">
  <div class="filter-grid-row">
    <input type="text" placeholder="Buscar por título, diretor ou elenco..." class="filter-input-text">

    <select class="filter-select">
      ...
    </select>

    <select class="filter-select">
      ...
    </select>
  </div>
</div>
```

---

## 39.1 Campo de busca

```html
<input type="text" placeholder="Buscar por título, diretor ou elenco..." class="filter-input-text">
```

Esse campo é visual e está pronto para receber texto.

Nesta versão, ele **não executa uma busca real** porque não existe JavaScript ou outra camada de processamento conectada a ele.

Isso é intencional dentro do escopo do protótipo.

---

## 39.2 `select` de gênero

Um dos campos é:

```html
<select class="filter-select">
  <option>Todos os Gêneros</option>
  <option>Sci-Fi</option>
  <option>Drama</option>
  <option>Ação</option>
</select>
```

Ele apresenta visualmente a existência do filtro.

Nesta etapa, a escolha não filtra automaticamente os cards.

---

## 39.3 `select` de minutagem

O outro `select` representa a faixa de duração.

Assim como o campo de gênero, ele é uma demonstração visual da futura ferramenta de filtros avançados.

---

# 40. Filtro por filme ou série na área Audiovisual

O grupo de estado usa:

```html
<input type="radio" name="av-filter" id="av-all" class="state-toggle" checked>
<input type="radio" name="av-filter" id="av-movie" class="state-toggle">
<input type="radio" name="av-filter" id="av-series" class="state-toggle">
```

Os cards possuem:

```html
data-format="filme"
```

ou:

```html
data-format="serie"
```

O CSS faz a filtragem assim:

```css
#av-movie:checked ~ #app-view .app-body .main-content .audiovisual-cards-grid .media-card:not([data-format="filme"]),
#av-series:checked ~ #app-view .app-body .main-content .audiovisual-cards-grid .media-card:not([data-format="serie"]) {
  display: none;
}
```

O funcionamento é praticamente o mesmo do catálogo.

---

# 41. Diferença entre Catálogo e Audiovisual no protótipo

Essa distinção é importante:

```text
Catálogo
→ obras que pertencem às listas pessoais do usuário

Audiovisual
→ acervo geral visualizado como origem para descobrir/adicionar obras
```

Por isso o catálogo usa:

```text
data-status
```

e:

```text
data-fav
```

Enquanto o audiovisual usa principalmente:

```text
data-format
```

---

# 42. Estatísticas

A seção começa em:

```html
<section id="view-estatisticas" class="tab-section">
```

Ela representa as estatísticas gerais da rede social.

A estrutura é:

```text
view-estatisticas
├── cabeçalho
├── stats-kpi-grid
│   ├── stat-kpi-card
│   ├── stat-kpi-card
│   ├── stat-kpi-card
│   └── stat-kpi-card
└── bar-chart-container
    ├── chart-bar-item
    ├── chart-bar-item
    ├── chart-bar-item
    ├── chart-bar-item
    └── chart-bar-item
```

---

# 43. KPI

Exemplo:

```html
<div class="stat-kpi-card">
  <div class="kpi-label">Gênero Mais Assistido</div>
  <div class="kpi-value">Sci-Fi</div>
  <div class="kpi-sub">38.4% das reproduções</div>
</div>
```

Os três níveis têm funções diferentes:

```text
kpi-label → o que está sendo medido
kpi-value → valor principal
kpi-sub   → informação complementar
```

---

# 44. Como adicionar um novo KPI

Copie:

```html
<div class="stat-kpi-card">
  <div class="kpi-label">Nova Métrica</div>
  <div class="kpi-value">123</div>
  <div class="kpi-sub">Informação complementar</div>
</div>
```

A grade se adapta automaticamente porque usa:

```css
.stats-kpi-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 1.25rem;
}
```

---

# 45. Gráfico de barras

A estrutura principal é:

```html
<div class="chart-bar-item">
  <div class="chart-bar-label">
    <span>1. Ficção Científica (Sci-Fi)</span>
    <span style="color: var(--pt-cyan);">38.4%</span>
  </div>

  <div class="chart-track">
    <div class="chart-fill" style="width: 38.4%; background-color: var(--pt-cyan);"></div>
  </div>
</div>
```

A hierarquia é:

```text
chart-bar-item
├── chart-bar-label
└── chart-track
    └── chart-fill
```

---

# 46. Como o tamanho da barra é definido

Observe:

```html
style="width: 38.4%;"
```

Esse `width` define quanto da trilha será preenchido.

Por exemplo:

```html
style="width: 75%;"
```

produz uma barra aproximadamente três quartos cheia.

Para alterar um valor demonstrativo, basta trocar o percentual.

---

# 47. Como adicionar uma nova barra ao gráfico

Copie:

```html
<div class="chart-bar-item">
  <div class="chart-bar-label">
    <span>6. Terror</span>
    <span style="color: var(--pt-orange);">5.0%</span>
  </div>

  <div class="chart-track">
    <div class="chart-fill" style="width: 5%; background-color: var(--pt-orange);"></div>
  </div>
</div>
```

Não é necessário criar uma nova classe para cada barra.

A estrutura é reutilizável.

---

# 48. Modais sem JavaScript

Os modais são uma das maiores demonstrações do uso de CSS no projeto.

A estrutura é:

```html
<div id="modal-work-1" class="css-modal">
  <div class="modal-box">
    ...
  </div>
</div>
```

O CSS base é:

```css
.css-modal {
  position: fixed;
  inset: 0;
  background-color: rgba(0, 0, 0, 0.85);
  z-index: 100;
  display: none;
  align-items: center;
  justify-content: center;
  padding: 1.5rem;
  backdrop-filter: blur(4px);
}
```

Mas o modal só aparece quando ele é o alvo da URL:

```css
.css-modal:target {
  display: flex;
  animation: modalFade 0.2s ease forwards;
}
```

---

# 49. Como o modal é aberto

O card possui:

```html
<a href="#modal-work-1" class="btn-card-detail">Ver Detalhes</a>
```

E o modal possui:

```html
<div id="modal-work-1" class="css-modal">
```

A relação é:

```text
href="#modal-work-1"
        ↓
 id="modal-work-1"
```

Quando o link é clicado, `modal-work-1` vira o `target` atual e a regra:

```css
.css-modal:target
```

é ativada.

---

# 50. Regra de ouro dos modais

Ao criar um novo modal, o identificador precisa ser único.

Exemplo:

```html
<a href="#modal-work-7">Ver Detalhes</a>
```

precisa abrir:

```html
<div id="modal-work-7" class="css-modal">
```

Não faça:

```html
<a href="#modal-work-7">...</a>
<div id="modal-work-8">...</div>
```

porque o `href` e o `id` não correspondem.

---

# 51. Como criar um novo modal de obra

Uma estrutura mínima pode ser:

```html
<div id="modal-work-7" class="css-modal">
  <div class="modal-box">
    <a href="#" class="modal-close-btn">✕</a>

    <div style="aspect-ratio: 16/9; overflow: hidden; border-radius: 0.75rem; margin-bottom: 1rem;">
      <img src="URL_DA_IMAGEM" alt="Nova Obra" style="width: 100%; height: 100%; object-fit: cover;">
    </div>

    <h3 style="font-size: 1.5rem; font-weight: 900;">Nova Obra (2026)</h3>

    <div style="font-size: 0.8rem; color: var(--pt-text-muted); margin: 0.25rem 0 1rem 0;">
      Diretor • 120 min • Sci-Fi • Classificação +14
    </div>

    <p style="font-size: 0.85rem; line-height: 1.6; color: #d1d5db; margin-bottom: 1.25rem;">
      Sinopse demonstrativa.
    </p>
  </div>
</div>
```

Depois coloque:

```html
<a href="#modal-work-7" class="btn-card-detail">Ver Detalhes</a>
```

no card correspondente.

---

# 52. Fechamento dos modais

Os modais atuais usam:

```html
<a href="#" class="modal-close-btn">✕</a>
```

Como não existe JavaScript, o projeto usa o fragmento vazio `#` para retirar o `target` do modal.

É uma solução simples para o protótipo.

---

# 53. Modal de Estatísticas para Nerds

O modal:

```html
<div id="modal-nerd" class="css-modal">
```

mostra:

- tempo acumulado;
- sintonia cultural;
- distribuição das notas.

Ele usa componentes reaproveitáveis como:

```text
nerd-kpi-row
nerd-kpi-card
kpi-label
```

Essa estrutura pode ser reutilizada para qualquer dashboard visual.

---

# 54. Animações

Há duas animações definidas.

## `fadeIn`

```css
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(4px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}
```

Ela é usada em:

```css
.tab-section {
  animation: fadeIn 0.25s ease forwards;
}
```

## `modalFade`

```css
@keyframes modalFade {
  from {
    opacity: 0;
    transform: scale(0.96);
  }

  to {
    opacity: 1;
    transform: scale(1);
  }
}
```

É usada quando o modal entra em cena.

---

# 55. Responsividade

No fim do CSS existe:

```css
@media (max-width: 900px) {
  .profile-grid-layout {
    grid-template-columns: 1fr;
  }

  .profile-cards-grid {
    grid-template-columns: 1fr;
  }

  .filter-grid-row {
    grid-template-columns: 1fr;
  }

  .main-content {
    padding-left: 4.5rem;
    padding-right: 1rem;
  }
}
```

`@media` permite aplicar CSS condicionalmente conforme as características da janela.

Neste caso:

```css
(max-width: 900px)
```

significa:

> quando a largura do viewport for 900px ou menor.

Isso pode acontecer em celulares, tablets, janelas de navegador estreitas e outros cenários. Não significa exclusivamente "celular em modo retrato".

---

# 56. Como a responsividade do perfil funciona

No desktop:

```css
grid-template-columns: 340px 1fr;
```

No máximo de 900px:

```css
grid-template-columns: 1fr;
```

Então o layout deixa de ser lado a lado e passa a ser empilhado.

---

# 57. Como a responsividade dos cards funciona

A grade de cards usa:

```css
.catalog-cards-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
  gap: 1.5rem;
}
```

Esse recurso permite que o navegador crie automaticamente a quantidade de colunas que cabe na largura disponível.

Em uma tela maior, cabem mais cards por linha.

Em uma tela menor, eles quebram para novas linhas.

---

# 58. O que está fora do escopo desta entrega

As seguintes partes aparecem nos requisitos e fazem parte do sistema planejado, mas não precisam estar funcionando nesta etapa de HTML + CSS:

- consumo real da API do TMDb;
- armazenamento de dados;
- autenticação real;
- sessão de usuário;
- criação e exclusão de contas;
- redefinição de senha;
- confirmação de e-mail;
- persistência do catálogo;
- cálculo real de tempo de tela;
- cálculo real de sintonia;
- busca dinâmica;
- paginação real;
- cache no cliente;
- moderação real;
- denúncias reais;
- auditoria;
- regras de acesso;
- validação de idade;
- bloqueios de conteúdo;
- recomendações calculadas;
- estatísticas calculadas a partir de dados reais.

Esses itens não devem ser tratados como defeitos do HTML atual. Eles pertencem à implementação futura.

---

# 59. O que ainda falta representar visualmente no protótipo

Aqui está a parte mais importante para comparar o código com os requisitos.

## 59.1 Perfil

Os requisitos do perfil preveem visualmente:

```text
Visão Geral
Estatísticas para Nerds
Favoritos
Amigos
Conquistas
```

O código atual demonstra claramente:

```text
Visão do Perfil
Estatísticas para Nerds
Conquistas
```

Mas ainda não possui telas/subseções visuais próprias para:

```text
Favoritos
Amigos
```

### Sugestão de implementação visual

Criar novos estados de navegação dentro da aba Perfil, seguindo o mesmo padrão de `radio + label + section` utilizado pelas abas principais.

Local recomendado:

```text
após os inputs principais de estado
+ dentro de #view-perfil
+ dentro de #sidebar-perfil
```

---

## 59.2 Minhas Listas

Os requisitos preveem listas personalizadas e listas independentes.

A sidebar do catálogo atual possui filtros de status, mas ainda não apresenta uma opção visual explícita:

```text
Minhas Listas
```

### Sugestão

Adicionar uma opção na área:

```html
<div id="sidebar-catalogo" class="submenu-context">
```

e criar uma seção visual no catálogo para mostrar, por exemplo:

```text
Minhas Listas

+ Criar nova lista

Favoritos
Filmes para Assistir
Séries de Ficção Científica
Documentários
```

Isso ajuda a representar RF03, RF16 e RF17.

---

## 59.3 Explorar

Existe uma diferença de nomenclatura importante entre o requisito e o código atual.

Nos requisitos, a aba principal é chamada de:

```text
Explorar
```

No HTML atual, ela está representada como:

```text
Audiovisual
```

Por enquanto o documento mantém o nome existente no código.

A equipe deve decidir posteriormente se:

```text
Audiovisual
```

será renomeado para:

```text
Explorar
```

ou se os dois conceitos serão separados.

Essa decisão deve ocorrer antes da implementação final.

---

# 60. Resultados unificados da busca

O RF05 prevê uma busca que possa localizar:

```text
obras
atores
filmes
séries
diretores
usuários
```

O código atual possui o campo:

```html
<input type="text" placeholder="Buscar por título, diretor ou elenco..." class="filter-input-text">
```

mas ainda não mostra visualmente categorias de resultados de:

```text
Pessoas
Usuários
Diretores
Atores
```

### Sugestão de UI futura

No bloco de resultados da área de exploração:

```text
OBRAS
────────────────────
[card] Interestelar
[card] Matrix

ATORES E DIRETORES
────────────────────
[foto] Nome da pessoa
[foto] Nome da pessoa

USUÁRIOS
────────────────────
[avatar] @usuario
[avatar] @usuario
```

Local recomendado:

```text
#view-audiovisual
```

ou, caso a equipe renomeie a aba:

```text
#view-explorar
```

---

# 61. Página visual de detalhes da obra

Atualmente os modais mostram informações básicas da obra.

Os requisitos também preveem que a página de detalhes permita representar visualmente:

- sinopse;
- formato;
- classificação;
- duração;
- temporadas e episódios;
- nota do usuário;
- opinião;
- favorito;
- elenco;
- direção;
- acesso aos perfis dos profissionais.

### Sugestão

Expandir os modais atuais `modal-work-*` ou criar uma tela específica de detalhes.

Local atual:

```text
#modal-work-1
#modal-work-2
#modal-work-3
#modal-work-4
#modal-work-5
#modal-work-6
```

Essa é a região mais natural para prototipar a experiência de uma obra individual antes da integração com a API do TMDb.

---

# 62. Avaliação e opinião

O card atual mostra a nota geral da obra:

```html
<span class="media-badge-top-right">★ 9.4</span>
```

Mas o RF04 prevê também uma área para o usuário:

```text
Minha nota: 9/10
Minha opinião: ...
[Favorito]
[Contém Spoiler]
```

### Sugestão visual

Dentro do detalhe da obra:

```text
Minha avaliação

Nota
[ 9 / 10 ]

Minha opinião
[ texto da avaliação... ]

☐ Contém Spoiler

☑ Favorito

[ Salvar avaliação ]
```

Nada disso precisa ser funcional nesta etapa.

---

# 63. Amigos e sintonia

O RF06 e a RN05 exigem uma experiência visual de amizade e compatibilidade.

O código atual ainda não possui uma tela para:

```text
solicitações
amigos
perfis de amigos
sintonia
```

### Sugestão

Criar uma seção de Amigos contendo:

```text
Solicitações

[avatar] @usuario
[ Aceitar ] [ Recusar ]

Amigos

[avatar] @amigo
[ Ver Perfil ]

Sintonia
94%
```

Local sugerido:

```text
#view-perfil
```

com uma navegação adicional no:

```text
#sidebar-perfil
```

---

# 64. Elenco e Direção

O requisito RF10 prevê páginas dedicadas para profissionais.

O código atual apenas mostra textos de direção, por exemplo:

```html
<div class="media-card-meta">2014 • Dir: Christopher Nolan</div>
```

### Sugestão visual

Transformar futuramente o nome do profissional em um elemento visual clicável:

```html
<a href="#modal-profissional-1">Christopher Nolan</a>
```

E criar uma estrutura:

```text
Foto
Nome
Nacionalidade
Biografia
Filmografia
★ Adicionar aos favoritos
```

Isso pode ser prototipado em modais antes de qualquer integração com API.

---

# 65. Conquistas e personalização

O código atual já demonstra medalhas, o que representa bem RF09.

Ainda falta demonstrar visualmente a possibilidade de personalizar a vitrine do perfil, prevista em RF15.

### Sugestão

Criar uma área:

```text
Editar Perfil

Foto
Banner
Nome de exibição

Exibir no perfil:
☑ Tempo assistido
☑ Gêneros favoritos
☐ Atores favoritos
☑ Medalhas
```

Essa tela pode ser apenas um protótipo visual.

---

# 66. Painel do Administrador

Essa é a maior área que ainda não está representada no HTML atual.

Os requisitos preveem uma aba condicional para Administrador com:

```text
Painel Admin
├── Moderação
│   ├── Denúncias
│   ├── Revisões
│   ├── Contas
│   └── Auditar Histórico
└── Administração
    └── Dashboard Analítico
```

O código atual não contém uma aba de administrador.

### Sugestão visual

Adicionar futuramente uma nova aba usando o mesmo padrão de:

```text
main-tab
view-*
sidebar-*
```

O local mais natural para essa expansão é:

```text
região dos radios principais
.top-nav
.sidebar-drawer
.main-content
```

---

# 67. Dashboard administrativo

O RNF12 e o RF12 preveem métricas operacionais como:

```text
Total de usuários
Novos usuários
Usuários ativos
Interações diárias
```

O código atual possui estatísticas gerais da comunidade, mas não o dashboard administrativo específico.

### Sugestão visual

Criar KPIs adicionais no novo painel:

```text
┌────────────────┐ ┌────────────────┐
│ Usuários       │ │ Novos usuários │
│ 48.000         │ │ +142           │
└────────────────┘ └────────────────┘

┌────────────────┐ ┌────────────────┐
│ Ativos         │ │ Interações     │
│ 32.500         │ │ 18.231         │
└────────────────┘ └────────────────┘
```

A própria classe `stat-kpi-card` existente pode ser reaproveitada.

---

# 68. Moderação, denúncias e auditoria

Também faltam representações visuais para:

```text
Denúncias
Revisões
Contas
Auditar Histórico
```

### Sugestão

Criar tabelas ou cartões administrativos usando componentes já existentes como:

```text
section-header-row
stat-kpi-card
btn-ir
media-card
```

Não é necessário criar uma lógica de moderação nesta etapa.

A interface apenas precisa mostrar o fluxo.

---

# 69. Status `Reassistido`

O requisito RF03 menciona explicitamente:

```text
Assistindo
Assistido
Pretendo Assistir
Reassistido
Abandonado
```

Porém o HTML atual possui apenas:

```text
Assistindo
Assistido
Pretendo Assistir
Abandonado
```

### Sugestão para a UI

Adicionar posteriormente:

```html
<input type="radio" name="cat-filter" id="cat-rewatched" class="state-toggle">
```

e um item correspondente na sidebar:

```html
<label for="cat-rewatched" id="sidebar-cat-rewatched" class="sidebar-item">
  <span class="sidebar-icon">↻</span>
  <span class="sidebar-label">Reassistidos</span>
</label>
```

Também seria necessário criar a regra CSS de filtro:

```css
#cat-rewatched:checked ~ #app-view .app-body .main-content .catalog-cards-grid .media-card:not([data-status="reassistido"]) {
  display: none;
}
```

E definir uma classe visual, por exemplo:

```css
.status-reassistido {
  /* aparência definida pela equipe */
}
```

---

# 70. Agrupamento de listas por formato

O RNF15 prevê que listas internas sejam visualmente agrupadas em:

```text
Filmes
Séries
Animações
Documentários
```

O catálogo atual ainda apresenta uma grade única.

### Sugestão visual

Em vez de:

```text
Todos os cards
```

criar futuramente:

```text
FILMES
────────────────────
[card] [card] [card]

SÉRIES
────────────────────
[card] [card]

ANIMAÇÕES
────────────────────
[card]

DOCUMENTÁRIOS
────────────────────
[card]
```

O atributo `data-format` já oferece um ponto de partida para representar essa separação.

---

# 71. Organização recomendada para futuras extensões

Enquanto o projeto continuar em HTML + CSS, uma boa regra é organizar novos componentes de forma semelhante ao padrão já existente.

Exemplo:

```text
Componente
├── HTML
│   ├── estrutura
│   ├── classes
│   └── ids
└── CSS
    ├── aparência base
    ├── estado
    ├── interação
    └── responsividade
```

Isso facilita a leitura porque o desenvolvedor sabe que o HTML e o CSS de uma funcionalidade possuem uma correspondência direta.

---

# 72. Convenções de nomes usadas no projeto

A nomenclatura atual segue padrões que vale preservar.

| Prefixo/Padrão | Significado |
|---|---|
| `pt-` | variáveis globais do PlotTwist |
| `tab-` | estado de aba |
| `view-` | área principal de uma aba |
| `sidebar-` | componente da sidebar |
| `cat-` | filtro do catálogo |
| `av-` | filtro da área audiovisual |
| `modal-` | janela/modal |
| `data-status` | estado da obra |
| `data-fav` | favorito |
| `data-format` | formato da mídia |
| `btn-` | elemento visual de ação |
| `card-` | componentes de cartão |
| `kpi-` | indicadores resumidos |
| `chart-` | componentes de gráfico |
| `ep-` | rastreamento de episódios |

Ao criar novos elementos, mantenha o padrão. Isso evita uma mistura de nomes difíceis de localizar depois.

---

# 73. O papel de `class` e `id`

Para quem está aprendendo HTML, esta diferença é fundamental.

## `class`

Exemplo:

```html
<div class="media-card">
```

Uma `class` normalmente identifica um tipo de componente que pode aparecer várias vezes.

No projeto existem muitos:

```html
<div class="media-card">
```

porque vários cards compartilham o mesmo estilo.

## `id`

Exemplo:

```html
<div id="view-catalogo">
```

Um `id` deve identificar um elemento específico dentro da página.

Ele é muito usado neste projeto para conectar estados:

```text
radio → id
label → for
modal → id
link → href="#id"
```

---

# 74. Regra importante: não duplicar `id`

Nunca faça:

```html
<div id="modal-work-1">...</div>
<div id="modal-work-1">...</div>
```

O HTML ficaria ambíguo.

Sempre use identificadores únicos:

```text
modal-work-1
modal-work-2
modal-work-3
...
```

O mesmo vale para:

```text
radio
input
ep-checkbox
view
sidebar
```

---

# 75. Dependências externas atuais

O HTML não possui dependência externa de JavaScript nesta versão.

Porém as imagens são carregadas externamente, principalmente do domínio:

```text
images.unsplash.com
```

Isso significa que a interface pode precisar de conexão com a internet para carregar algumas imagens.

### Futuramente

Quando o projeto passar a consumir o TMDb, a tendência é substituir gradualmente essas imagens de demonstração pelas imagens fornecidas pelo catálogo da aplicação.

---

# 76. Como trocar uma imagem

Procure um trecho como:

```html
<img src="https://images.unsplash.com/..." alt="Interestelar" class="media-thumb-img">
```

Substitua somente o `src`:

```html
<img src="NOVA_URL" alt="Interestelar" class="media-thumb-img">
```

Mantenha a classe se quiser conservar o mesmo estilo.

---

# 77. Como trocar um texto

Exemplo:

```html
<h3 class="media-card-title">Interestelar</h3>
```

Troque apenas o conteúdo:

```html
<h3 class="media-card-title">Nova Obra</h3>
```

A classe continua igual porque o visual não mudou.

Essa separação entre conteúdo e estilo é uma das ideias mais importantes para aprender HTML/CSS.

---

# 78. Como trocar uma cor específica

Se a cor estiver baseada em uma variável, prefira alterar a variável:

```css
--pt-primary: #620C8D;
```

Se a cor estiver escrita diretamente:

```css
color: #34d399;
```

você pode substituí-la por outra cor.

Quando uma cor for usada em vários lugares, é melhor transformá-la em uma variável global para manter o tema consistente.

---

# 79. Como alterar o tamanho de um card

Para os cards de obras, procure:

```css
.media-thumb-box {
  width: 100%;
  aspect-ratio: 16 / 10;
}
```

O `aspect-ratio` controla a proporção da área da imagem.

Exemplo:

```css
aspect-ratio: 16 / 9;
```

mudaria para uma proporção mais próxima de uma tela widescreen.

---

# 80. Como aumentar ou diminuir a quantidade de cards por linha

Procure:

```css
.catalog-cards-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
}
```

O trecho:

```css
minmax(240px, 1fr)
```

indica que cada coluna tenta ter pelo menos 240px, mas pode crescer para ocupar o espaço disponível.

Para cards menores:

```css
minmax(200px, 1fr)
```

Para cards maiores:

```css
minmax(300px, 1fr)
```

---

# 81. Como adicionar uma nova classe visual

Suponha que a equipe queira criar um status `status-reassistido`.

Pode-se criar:

```css
.status-reassistido {
  background: rgba(98, 12, 141, 0.15);
  color: #d8b4fe;
  border: 1px solid rgba(98, 12, 141, 0.3);
}
```

E usar no HTML:

```html
<span class="status-indicator-tag status-reassistido">
  ↻ Reassistido
</span>
```

A ideia é separar:

```text
classe geral
+
classe específica
```

Assim o componente continua reutilizável.

---

# 82. Como criar um item de sidebar

Estrutura atual:

```html
<label for="cat-watched" id="sidebar-cat-watched" class="sidebar-item">
  <span class="sidebar-icon">✓</span>
  <span class="sidebar-label">
    Assistidos <span class="badge-count">2</span>
  </span>
</label>
```

O padrão é:

```text
sidebar-item
├── sidebar-icon
└── sidebar-label
    └── badge-count opcional
```

Para um item que apenas aponta para uma aba ou estado, conecte-o com `for`.

---

# 83. Como criar uma nova seção interna

Um padrão simples já usado é:

```html
<div class="section-header-row">
  <div>
    <span class="tag-badge">Identificação</span>
    <h2 class="section-title">Título</h2>
    <p class="section-desc">Descrição.</p>
  </div>
</div>
```

Essa estrutura pode ser usada para começar qualquer nova área visual do sistema.

---

# 84. Quando criar uma nova classe e quando reutilizar uma existente

Prefira reutilizar classes quando o componente possui a mesma função visual.

Exemplo:

```html
<div class="stat-kpi-card">
```

pode ser usado tanto no dashboard geral quanto no futuro dashboard administrativo.

Crie uma nova classe quando a aparência ou a função visual realmente for diferente.

Isso evita CSS duplicado.

---

# 85. O que não deve ser feito ao expandir o protótipo

Evite:

### Misturar nomes de padrão diferentes sem necessidade

Não faça uma nova classe chamada:

```text
cardDeFilmeLegal
```

quando o projeto usa:

```text
media-card
```

### Criar `id` repetido

Cada `id` deve ser único.

### Alterar a ordem dos inputs de estado sem entender os seletores

Os seletores com `~` dependem da posição estrutural dos inputs antes do `#app-view`.

### Criar várias cópias do mesmo CSS

Antes de escrever uma regra nova, procure se já existe uma classe que faça algo parecido.

---

# 86. Sugestão de fluxo para implementar uma nova funcionalidade visual

Quando alguém da equipe receber uma nova tarefa, pode seguir esta sequência:

```text
1. Identificar a área da aplicação
        ↓
2. Encontrar o #view correspondente
        ↓
3. Encontrar o #sidebar correspondente
        ↓
4. Procurar componentes semelhantes
        ↓
5. Reutilizar classes existentes
        ↓
6. Criar HTML da nova funcionalidade
        ↓
7. Criar estado com radio/checkbox, se necessário
        ↓
8. Criar CSS do estado
        ↓
9. Testar desktop
        ↓
10. Testar até 900px
```

Essa sequência é especialmente adequada para o estágio atual do projeto.

---

# 87. Relação entre o protótipo atual e os Requisitos Funcionais

A tabela abaixo não significa que os requisitos estejam implementados. Ela mostra **o quanto do requisito já possui alguma representação visual no protótipo**.

| Requisito | Representação atual no protótipo | Situação visual |
|---|---|---|
| RF01 Gestão de Usuários | Tela de login demonstrativa | Parcial |
| RF02 Catálogo/API/cache | Área Audiovisual e cards | Parcial, sem API |
| RF03 Listas e máquina de estados | Catálogo, filtros e status | Parcial |
| RF04 Avaliações | Notas e favoritos visuais | Parcial |
| RF05 Filtros e Exploração | Busca visual, selects e filtro por tipo | Parcial |
| RF06 Interação Social | Não representado | Falta UI |
| RF07 Estatísticas Pessoais | Perfil + Estatísticas para Nerds | Representado parcialmente |
| RF08 Gestão e Moderação | Não representado | Falta UI |
| RF09 Gamificação | Medalhas no perfil | Representado |
| RF10 Elenco/Direção | Nome de diretor nos cards | Muito parcial |
| RF11 Denúncias | Não representado | Falta UI |
| RF12 Dashboard Analítico | Estatísticas gerais, mas não painel admin | Parcial |
| RF13 Ativação de e-mail | Não representado | Falta UI |
| RF14 Redefinição de senha | Não representado | Falta UI |
| RF15 Edição e personalização de perfil | Não representado | Falta UI |
| RF16 Cópia/compartilhamento de listas | Não representado | Falta UI |
| RF17 Agrupamento por formato | `data-format` existe no audiovisual | Parcial |
| RF18 Gestão de Episódios | Checkboxes de episódios | Representado visualmente |
| RF19 Abandonado e reativação | Status Abandonado representado | Parcial |

---

# 88. Relação com os Requisitos Não Funcionais

| Requisito | Relação com o HTML/CSS atual |
|---|---|
| RNF01 Usabilidade e Responsividade | Há layout responsivo até 900px |
| RNF02 Busca ágil | Campo visual existe, lógica ainda não |
| RNF03 Segurança e integridade | Fora do escopo visual |
| RNF04 Autenticação e acesso | Estado visual de login, sem autenticação real |
| RNF05 Exceções e resiliência | Não representado |
| RNF06 Paginação/carregamento progressivo | Não representado |
| RNF07 API/cache | Não representado, conforme escopo atual |
| RNF08 Navegação e estrutura | Navegação principal e sidebar já existem, mas nem todos os submenus previstos |
| RNF09 Submenu de Catálogo | Parcial, filtros existentes; Minhas Listas ainda não |
| RNF10 Submenu de Perfil | Parcial, faltam Favoritos e Amigos |
| RNF11 Submenu de Explorar | Parcial, atualmente representado pela área Audiovisual |
| RNF12 Submenu Admin | Não representado |
| RNF13 Submenu de Estatísticas | Parcial, faltam Avaliações e Elenco e Direção |
| RNF14 Validação de nomes | Não representado |
| RNF15 Layout interno das listas | Ainda precisa de representação visual mais clara |
| RNF16 Complexidade de senha | Não representado nesta etapa |

---

# 89. Relação com as Regras de Negócio

As regras de negócio são principalmente comportamentais e de processamento. Por isso, muitas delas não precisam ser implementadas agora.

Ainda assim, algumas podem e devem ser **representadas visualmente** quando a UI for ampliada.

| Regra | Representação visual futura sugerida |
|---|---|
| RN01 Restrição etária | estado visual de conteúdo restrito / acesso bloqueado |
| RN02 Tempo de tela | KPI de tempo total |
| RN03 Lógica do tempo de tela | detalhe por episódios e minutagem |
| RN04 Exclusividade do catálogo | interface que deixa claro o catálogo externo e listas pessoais |
| RN05 Sintonia | indicador percentual no perfil de amigo |
| RN06 Avaliação única | área de edição da própria avaliação |
| RN07 Conquistas automatizadas | medalhas e banners no perfil |
| RN08 LGPD | tela visual de exclusão/anonymização da conta |
| RN09 Bloqueio social para menores | estados visuais de funcionalidades indisponíveis |
| RN10 Restrição de nomes | mensagens visuais de validação de cadastro |
| RN11 Limite de denúncias | mensagem de bloqueio/limite no formulário de denúncia |
| RN12 Cópia de lista | botão `Seguir` e indicação de cópia independente |
| RN13 Verificação de idade | fluxo visual de cadastro/verificação |
| RN14 Hierarquia administrativa | painel admin condicionado ao perfil |

---

# 90. Sugestão de ordem para completar a UI do protótipo

Como o objetivo atual é apresentação visual, uma sequência razoável é:

## Etapa 1 — consolidar o que já existe

- manter o HTML + CSS sem JavaScript;
- revisar textos;
- revisar contadores demonstrativos;
- manter os componentes reutilizáveis;
- testar desktop e telas menores.

## Etapa 2 — completar a navegação prevista

- decidir `Audiovisual` × `Explorar`;
- representar `Minhas Listas`;
- representar `Favoritos`;
- representar `Amigos`;
- representar `Conquistas` como área própria;
- representar `Avaliações`;
- representar `Elenco e Direção`.

## Etapa 3 — completar as telas de interação

- detalhe completo da obra;
- avaliação e opinião;
- spoiler;
- perfil público;
- profissional de elenco/direção;
- listas;
- solicitações de amizade.

## Etapa 4 — completar a área administrativa

- Painel Admin;
- Dashboard Analítico;
- Denúncias;
- Revisões;
- Contas;
- Auditoria.

## Etapa 5 — somente depois implementar comportamento real

- TMDb;
- banco de dados;
- autenticação;
- persistência;
- estatísticas reais;
- busca dinâmica;
- API e cache;
- regras de negócio.

---

# 91. O que pode continuar somente em HTML + CSS

Durante esta fase, não há necessidade de adicionar JavaScript para:

```text
abas
menus visuais
filtros baseados em estado simples
cards
modais
checkboxes de episódios
animações
layout responsivo
indicadores visuais
```

Esses recursos já são demonstrados pela arquitetura atual.

---

# 92. O que provavelmente exigirá JavaScript futuramente

Quando a equipe sair do protótipo visual e começar a implementar o sistema real, JavaScript será útil ou necessário para:

```text
buscar no TMDb
processar resultados da API
criar cards dinamicamente
aplicar busca textual real
combinar filtros avançados
persistir interações
atualizar estatísticas
manter estado complexo
consumir backend
realizar autenticação
trabalhar com cache
```

Esse JavaScript deve entrar **na etapa em que a aplicação realmente precisar dele**, não simplesmente para substituir comportamentos que o CSS já consegue demonstrar no protótipo.

---

# 93. Atualizações futuras com a API do TMDb

Quando o catálogo passar a ser populado pela API do TMDb, os dados que hoje estão escritos manualmente nos cards poderão passar a vir de dados externos.

Hoje temos algo como:

```html
<h3 class="media-card-title">Interestelar</h3>
<div class="media-card-meta">2014 • Sci-Fi • 169 min</div>
```

Em uma implementação futura, esses valores deverão ser fornecidos por dados da aplicação.

A estrutura visual do card pode continuar praticamente igual.

Isso é uma vantagem da separação entre:

```text
estrutura HTML
+
aparência CSS
```

e os dados que posteriormente alimentarão essa estrutura.

---

# 94. Possível evolução da arquitetura

### Protótipo atual

```text
HTML
+
CSS
↓
UI demonstrativa
```

### Futuro sistema

```text
TMDb / Backend / Banco
        ↓
      dados
        ↓
 lógica da aplicação
        ↓
      HTML
        ↓
       CSS
        ↓
        UI
```

A interface atual pode ser vista como uma base visual para a futura aplicação.

---


# 94.1. Onde implementar funcionalidades futuras

Esta seção é uma orientação de arquitetura, não uma exigência para a entrega atual. O protótipo deve continuar somente com HTML + CSS enquanto essa for a etapa do projeto.

Quando a equipe começar a implementar o comportamento real, uma organização possível seria: `js/` para comportamento do front-end e módulos separados para API, estado e renderização. A estrutura abaixo é uma sugestão para evitar colocar toda a lógica futura em um único arquivo.

```text
projeto/
├── index.html
├── css/
│   └── style.css
├── js/
│   ├── app.js
│   ├── state.js
│   ├── ui.js
│   ├── api/
│   │   └── tmdb.js
│   └── features/
│       ├── catalogo.js
│       ├── avaliacoes.js
│       ├── listas.js
│       ├── amigos.js
│       ├── estatisticas.js
│       └── moderacao.js
└── assets/
    ├── images/
    └── icons/
```

### Onde cada futura funcionalidade poderia ficar

| Funcionalidade | Local sugerido | Relação com a UI atual |
|---|---|---|
| Dados do TMDb | `js/api/tmdb.js` | alimentaria `.media-card` e os detalhes da obra |
| Estado do usuário | `js/state.js` | substituiria gradualmente o estado visual demonstrativo |
| Renderização de cards | `js/ui.js` | reaproveitaria a estrutura atual de `.media-card` |
| Listas pessoais | `js/features/listas.js` | trabalharia com `#view-catalogo` |
| Avaliações | `js/features/avaliacoes.js` | trabalharia com os detalhes das obras |
| Amigos | `js/features/amigos.js` | alimentaria uma futura seção de Perfil |
| Estatísticas | `js/features/estatisticas.js` | alimentaria os componentes `kpi-*` e `chart-*` |
| Moderação | `js/features/moderacao.js` | alimentaria uma futura área Admin |
| Imagens locais | `assets/images/` | substituiria gradualmente URLs externas |

Esses nomes não são obrigatórios. O importante é separar responsabilidades quando a lógica real começar a aparecer.

---

# 95. Checklist para quem vai modificar o arquivo

Antes de salvar uma alteração, confira:

```text
[ ] O novo id é único?
[ ] O for do label aponta para o id correto?
[ ] O radio está no grupo name correto?
[ ] O componente está na seção certa?
[ ] Se criei um estado, criei também a regra CSS?
[ ] Se criei uma aba, atualizei header, view e sidebar?
[ ] Se criei um modal, href e id são iguais?
[ ] Se criei um card, data-status/data-fav/data-format estão corretos?
[ ] A alteração continua funcionando em telas menores?
[ ] Aproveitei classes existentes antes de criar novas?
```

---

# 96. Referência rápida dos principais componentes

| Componente | Classe/ID principal | Função |
|---|---|---|
| Estado geral de login | `#auth-state` | alterna visualmente login/app |
| Grupo de abas | `name="main-tab"` | controla aba principal |
| Grupo de filtro catálogo | `name="cat-filter"` | controla filtros pessoais |
| Grupo audiovisual | `name="av-filter"` | controla filtro por formato |
| Aplicação | `#app-view` | contêiner principal |
| Cabeçalho | `.top-header` | navegação superior |
| Sidebar | `.sidebar-drawer` | menu lateral |
| Perfil | `#view-perfil` | tela de perfil |
| Catálogo | `#view-catalogo` | listas pessoais |
| Audiovisual | `#view-audiovisual` | acervo geral |
| Estatísticas | `#view-estatisticas` | dashboard geral |
| Card | `.media-card` | obra audiovisual |
| Status do card | `data-status` | estado da obra |
| Favorito | `data-fav` | favorito sim/não |
| Formato | `data-format` | filme/série |
| Episódio | `.ep-checkbox-native` | visto/pendente |
| Modal | `.css-modal` | janela sobreposta |
| KPI | `.stat-kpi-card` | indicador resumido |
| Gráfico | `.chart-fill` | barra preenchida |
| Responsividade | `@media (max-width: 900px)` | layout em telas menores |

---

# 97. Referência rápida: "quero alterar..."

| Quero alterar... | Procure por... |
|---|---|
| Cor do tema | `:root` |
| Cor ciano | `--pt-cyan` |
| Cor roxa principal | `--pt-primary` |
| Fundo | `--pt-bg` |
| Nome do aplicativo | `<title>`, `.brand-title` |
| Logo | `.brand-icon`, `.brand-title` |
| Login | `#login-view` |
| Campo de usuário | `#login-username` |
| Campo de senha | `#login-password` |
| Abas | `name="main-tab"` |
| Perfil | `#view-perfil` |
| Catálogo | `#view-catalogo` |
| Audiovisual | `#view-audiovisual` |
| Estatísticas | `#view-estatisticas` |
| Menu lateral | `.sidebar-drawer` |
| Filtros do catálogo | `name="cat-filter"` |
| Filtros audiovisuais | `name="av-filter"` |
| Obras | `.media-card` |
| Status | `data-status` |
| Favoritos | `data-fav` |
| Formato | `data-format` |
| Episódios | `.ep-checkbox-native` |
| Gráficos | `.chart-*` |
| Modal | `.css-modal` / `#modal-*` |
| Responsividade | `@media` |

---

# 98. Observações importantes sobre o estado atual do protótipo

## 98.1 A aba `Audiovisual` precisa ser discutida pela equipe

Nos requisitos, a aba principal prevista é `Explorar`.

No HTML atual, ela se chama `Audiovisual`.

Este documento preserva o código existente e registra a diferença para que a equipe decida depois.

## 98.2 O status `Reassistido` ainda não está visualmente representado

Ele aparece no RF03, mas não existe no conjunto atual de filtros/cards.

## 98.3 O submenu de Perfil ainda está incompleto em relação ao requisito

Ainda faltam visualmente:

```text
Favoritos
Amigos
```

## 98.4 O submenu de Catálogo ainda não possui "Minhas Listas" como opção própria

Os filtros de status estão presentes, mas o conceito de listas personalizadas ainda precisa de uma representação mais completa.

## 98.5 O painel administrativo ainda não foi prototipado

Essa é uma das grandes áreas futuras da UI.

## 98.6 Busca avançada ainda é demonstrativa

O campo de busca e os `select` existem, mas o comportamento completo ainda não está implementado.

---

# 99. Por que manter HTML + CSS neste estágio

O objetivo desta fase é mostrar a solução visual.

A arquitetura atual permite demonstrar muitos dos comportamentos necessários sem depender de JavaScript.

Isso traz algumas vantagens para o trabalho atual:

```text
menos dependências
maior facilidade para estudar HTML/CSS
arquivo simples de abrir
interações visuais suficientes para um protótipo
base visual próxima da aplicação futura
```

Quando o sistema começar a depender de dados externos e processamento, a equipe poderá introduzir JavaScript de forma direcionada.

---

# 100. Resumo final da arquitetura

O PlotTwist atual pode ser entendido como uma coleção de componentes HTML controlados por CSS.

A lógica visual principal segue este padrão:

```text
INPUT
  ↓
estado (:checked)
  ↓
seletores CSS
  ↓
componentes visuais
```

Os principais mecanismos são:

```text
radio
→ abas e filtros

checkbox
→ login visual e episódios

label
→ controle dos inputs sem JavaScript

:checked
→ estado visual

~
→ ligação entre os inputs e o conteúdo posterior

:target
→ abertura dos modais

data-*
→ informação utilizada pelos filtros

CSS Grid / Flexbox
→ layout

@media
→ responsividade
```

A melhor forma de expandir o arquivo é preservar esses padrões em vez de criar uma solução completamente diferente para cada nova funcionalidade.

---

# 101. Filosofia para quem vai continuar o código

Ao adicionar algo novo, pense em quatro perguntas:

```text
1. O que é esse componente?
2. Em qual tela ele pertence?
3. Qual estado visual ele precisa representar?
4. Existe algum componente já existente que posso reutilizar?
```

Se a resposta for clara, o código tende a ficar mais fácil de manter.

A ideia deste arquivo não é fazer o protótipo parecer uma aplicação pronta. A ideia é fazer a interface **explicar visualmente a futura aplicação**, enquanto mantém uma estrutura que qualquer integrante da equipe possa estudar, modificar e expandir.

---

# 102. Próxima referência durante o desenvolvimento

Quando uma nova tarefa surgir no Planka, este documento pode ser usado como ponto de entrada.

Exemplos:

```text
"Adicionar uma aba"
→ seção 25

"Adicionar uma obra"
→ seção 34

"Adicionar um episódio"
→ seção 38

"Adicionar um modal"
→ seção 51

"Criar um filtro"
→ seções 21, 23 e 40

"Criar uma nova sidebar"
→ seções 18, 19, 20 e 82

"Mudar cores"
→ seção 6

"Melhorar responsividade"
→ seção 55

"Completar requisitos que ainda não aparecem"
→ seções 59 a 70

"Entender o que ainda falta implementar"
→ seções 58 a 70 e 87 a 89
```

Dessa forma, a documentação acompanha o próprio código e pode ser ampliada junto com o projeto.
