# Guia de Arquitetura, Personalização e Extensão do PlotTwist

> Documentação do protótipo `index.html` para a disciplina de Construção de Aplicação Web.
>
> **Objetivo deste documento:** explicar o código de forma didática, permitindo que alguém que ainda está aprendendo HTML, CSS e JavaScript consiga localizar cada parte, entender como ela funciona, alterar o conteúdo, criar novos componentes e ampliar a interface sem precisar compreender a aplicação final inteira.
>
> **Escopo desta versão:** o protótipo continua sendo predominantemente **HTML + CSS**, mas utiliza um bloco de **JavaScript próprio** em dois pontos importantes: (1) login demonstrativo/diferenciação entre Cliente e Administrador e (2) navegação responsiva em tablet e celular. Esse JavaScript **não implementa autenticação real**: não consulta banco de dados, não valida senha, não cria sessão e não protege rotas. A implementação real de API, banco de dados, autenticação, persistência, busca dinâmica e estatísticas calculadas continua reservada para etapas posteriores.

---

## 1. Antes de começar

O arquivo atual foi pensado como um protótipo visual. Por isso, algumas partes parecem interativas, mas não representam ainda uma implementação completa do sistema.

O projeto usa principalmente HTML e CSS e, em pontos específicos, um pequeno bloco de JavaScript. Entre as partes demonstradas estão:

- tela de login demonstrativa;
- navegação entre abas;
- sidebar dinâmica no desktop e menu contextual em tablet/celular;
- filtros do catálogo;
- filtro por tipo audiovisual;
- marcação de episódios como vistos ou pendentes;
- abertura de modais;
- cards de obras;
- indicadores e gráficos;
- layout responsivo.

A maior parte desses comportamentos é obtida com recursos do próprio HTML e CSS, principalmente `radio`, `checkbox`, `label`, `:checked`, `:target`, seletores de irmãos e atributos `data-*`. O JavaScript foi introduzido onde existe necessidade de comportamento dinâmico que o CSS sozinho não resolve bem: ler o usuário digitado no login, distinguir Cliente de Administrador e controlar a abertura/fechamento do menu contextual de navegação em tablet e celular.

O arquivo contém JavaScript próprio, ainda de caráter demonstrativo. Ele controla o login visual das contas `Fernando` e `adm`, troca nome/foto/status, libera recursos de Administrador e também participa da navegação responsiva: em tablet/celular ele abre e fecha o menu contextual que reutiliza as opções da sidebar. O arquivo ainda não deve ser interpretado como o sistema final: os dados exibidos são de demonstração e não existe autenticação segura no navegador.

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
- [9. O sistema de estados com HTML, CSS e JavaScript mínimo](#9-o-sistema-de-estados-com-html-css-e-javascript-mínimo)
- [10. Por que `radio` precisa do atributo `name`](#10-por-que-radio-precisa-do-atributo-name)
- [11. O seletor `~` é fundamental neste projeto](#11-o-seletor--é-fundamental-neste-projeto)
- [12. Como funciona o login demonstrativo](#12-como-funciona-o-login-demonstrativo)
- [13. Tela de login](#13-tela-de-login)
- [14. Estrutura da aplicação principal](#14-estrutura-da-aplicação-principal)
- [15. Cabeçalho principal](#15-cabeçalho-principal)
- [16. Usuário, perfil e botão de saída](#16-usuário-perfil-e-botão-de-saída)
- [16.1. JavaScript do protótipo explicado do zero](#161-javascript-do-protótipo-explicado-do-zero)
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
- [55. Responsividade: visão geral](#55-responsividade-visão-geral)
- [56. Responsividade em tablet e celular: menu contextual](#56-responsividade-em-tablet-e-celular-menu-contextual)
- [57. Responsividade dos conteúdos, grids e modais](#57-responsividade-dos-conteúdos-grids-e-modais)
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

O `index.html` atual cresceu bastante em relação à primeira versão. A versão documentada aqui possui aproximadamente **8488 linhas** e está organizada em três grandes camadas:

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
│       ├── sidebar / menu contextual
│       ├── Perfil
│       ├── Catálogo
│       │   └── Minhas Listas
│       ├── Explorar
│       ├── Estatísticas
│       ├── Gerenciar / Administração
│       ├── modais
│       └── responsividade
│
├── <body>
│   ├── controles invisíveis de estado
│   ├── tela de login
│   ├── aplicação principal
│   │   ├── cabeçalho e menu horizontal
│   │   ├── menu da foto do usuário
│   │   ├── sidebar (desktop)
│   │   └── conteúdo principal
│   │       ├── Perfil
│   │       ├── Catálogo
│   │       ├── Explorar
│   │       ├── Estatísticas
│   │       └── Gerenciar
│   └── modais
│
└── <script>
    ├── referências ao DOM
    ├── contas demonstrativas
    ├── funções de login
    ├── diferenciação Cliente/Admin
    ├── navegação contextual responsiva
    └── eventos de clique, teclado e resize
```

## 2.1 Como localizar as partes na versão atual

Como o arquivo já possui milhares de linhas e continua evoluindo, **não é recomendado depender de números de linha**. Eles ficam desatualizados toda vez que alguém insere um bloco novo.

Use `Ctrl + F` e procure pelos identificadores:

| Parte | Procure por |
|---|---|
| Variáveis globais | `:root` |
| Login | `login-view` ou `function login()` |
| Papel Cliente/Admin | `admin-role-state` |
| Menu horizontal | `top-nav` |
| Menu da foto | `menu-perfil` |
| Sidebar do desktop | `sidebar-drawer` |
| Menu contextual touch | `touch-context-open` |
| Detecção de tablet/touch | `isContextNavigationMode()` |
| Perfil | `view-perfil` |
| Catálogo | `view-catalogo` |
| Minhas Listas | `custom-lists-grid` |
| Explorar | `view-explorar` |
| Estatísticas | `view-estatisticas` |
| Gerenciar | `view-gerenciar` |
| Auditoria | `moderation-auditoria` |
| Responsividade principal | `RESPONSIVIDADE FINAL` |
| Breakpoint tablet/touch | `@media (max-width: 1200px)` |
| Breakpoint celular | `@media (max-width: 720px)` |
| JavaScript responsivo | `Navegação contextual para tablet e celular` |

> **Regra prática:** procure primeiro por `id`, `class`, nome de função ou comentário estrutural. É mais confiável do que procurar por uma linha específica.

---
# 3. Como localizar qualquer coisa no código

Antes de aprender a editar, é importante saber procurar.

No editor de código, use `Ctrl + F` e pesquise por:

| Quero encontrar... | Procure por... |
|---|---|
| Cores principais | `:root` |
| Nome PlotTwist | `<title>`, `brand-title` |
| Login | `login-view`, `login-submit`, `function login()` |
| Usuário do login | `login-username` |
| Senha demonstrativa | `login-password` |
| Abas | `name="main-tab"` |
| Perfil | `view-perfil` |
| Catálogo | `view-catalogo` |
| Explorar | `view-explorar` |
| Estatísticas | `view-estatisticas` |
| Sidebar | `sidebar-drawer` |
| Opções do perfil | `sidebar-perfil` |
| Filtros do catálogo | `name="cat-filter"` |
| Seções de Explorar | `name="explore-section"` |
| Cards | `media-card` |
| Status | `data-status` |
| Favoritos | `data-fav` |
| Tipo de mídia | `data-format` |
| Episódios | `ep-checkbox-native` |
| Gráficos | `chart-fill` |
| Modais | `css-modal` ou `modal-work-` |
| Responsividade | `RESPONSIVIDADE FINAL`, `@media` |
| Menu contextual touch | `touch-context-open` |
| Detecção do modo responsivo | `isContextNavigationMode()` |
| Gerenciar no menu do Admin touch | `menu-admin-manage` |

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

# 9. O sistema de estados com HTML, CSS e JavaScript mínimo

Essa é uma das partes mais importantes para entender a arquitetura atual.

O projeto **não virou uma aplicação JavaScript**. A maior parte da navegação continua usando estados do próprio HTML, principalmente `radio` e `checkbox`, e o CSS continua decidindo o que aparece ou desaparece.

O JavaScript entrou apenas em pontos em que precisamos ler ou alterar informações de maneira que CSS sozinho não consegue fazer.

Os principais controles invisíveis do começo do `<body>` incluem:

```html
<input type="checkbox" id="auth-state" class="state-toggle">
<input type="checkbox" id="admin-role-state" class="state-toggle">

<input type="radio" name="main-tab" id="tab-perfil-radio" class="state-toggle" checked>
<input type="radio" name="main-tab" id="tab-catalogo-radio" class="state-toggle">
<input type="radio" name="main-tab" id="tab-explorar-radio" class="state-toggle">
<input type="radio" name="main-tab" id="tab-estatisticas-radio" class="state-toggle">
<input type="radio" name="main-tab" id="tab-gerenciar-radio" class="state-toggle">
```

O CSS esconde esses controles:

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

Mesmo invisíveis, eles continuam possuindo estado.

Um `checkbox` pode estar:

```text
marcado
```

ou:

```text
desmarcado
```

Um grupo de `radio` permite apenas uma opção selecionada por vez.

O CSS consegue testar esse estado com:

```css
:checked
```

## 9.1 Onde o JavaScript entra

O JavaScript atual altera alguns desses estados programaticamente.

Por exemplo:

```javascript
authState.checked = true;
```

significa:

> marque o checkbox `auth-state`.

Depois disso, o JavaScript não precisa esconder manualmente a tela de login. O CSS já possui regras que reagem ao `:checked`.

Da mesma forma:

```javascript
adminRoleState.checked = true;
```

marca o estado de Administrador. O CSS percebe esse estado e libera a aba `Gerenciar`.

Portanto, a arquitetura pode ser resumida assim:

```text
JavaScript
    ↓
lê o usuário e altera estados

checkbox / radio
    ↓
guardam o estado visual

CSS :checked
    ↓
mostra ou esconde componentes
```

Essa separação é proposital. O JavaScript decide **quem está entrando**. O CSS continua decidindo **como a interface deve reagir ao estado**.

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

# 12. Como funciona o login demonstrativo

O login atual usa dois estados diferentes:

```html
<input type="checkbox" id="auth-state" class="state-toggle">
<input type="checkbox" id="admin-role-state" class="state-toggle">
```

Eles não significam a mesma coisa.

## 12.1 `auth-state`: o usuário está dentro ou fora?

`auth-state` representa apenas se a interface está no estado de usuário autenticado.

Quando está desmarcado:

```text
auth-state = false
```

o CSS mostra a tela de login e esconde a aplicação:

```css
#auth-state:not(:checked) ~ #login-view {
  display: flex;
}

#auth-state:not(:checked) ~ #app-view {
  display: none;
}
```

Quando está marcado:

```text
auth-state = true
```

acontece o contrário:

```css
#auth-state:checked ~ #login-view {
  display: none;
}

#auth-state:checked ~ #app-view {
  display: flex;
}
```

Então:

```text
auth-state desmarcado
        ↓
login aparece
app desaparece

auth-state marcado
        ↓
login desaparece
app aparece
```

## 12.2 `admin-role-state`: o usuário é Administrador?

O segundo checkbox representa o papel da conta demonstrativa:

```html
<input type="checkbox" id="admin-role-state" class="state-toggle">
```

Quando ele está desmarcado, o usuário é tratado visualmente como Cliente.

Quando está marcado, a interface é tratada como Administrador.

A aba administrativa começa escondida:

```css
#label-tab-gerenciar {
  display: none;
}
```

Ela só aparece quando o estado administrativo está marcado:

```css
#admin-role-state:checked ~ #app-view .top-header #label-tab-gerenciar {
  display: inline-block;
}
```

Também existe uma proteção visual adicional:

```css
#admin-role-state:not(:checked) ~ #app-view #view-gerenciar,
#admin-role-state:not(:checked) ~ #app-view #sidebar-gerenciar {
  display: none !important;
}
```

Isso impede que a tela e a sidebar administrativas permaneçam visíveis para a conta Cliente por causa de algum estado anterior da interface.

## 12.3 Os dois estados juntos

Para `Fernando`:

```text
auth-state       = marcado
admin-role-state = desmarcado
```

Resultado:

```text
aplicação aberta
Gerenciar escondido
@Fernando no cabeçalho
perfil de Fernando
```

Para `adm`:

```text
auth-state       = marcado
admin-role-state = marcado
```

Resultado:

```text
aplicação aberta
Gerenciar visível
@adm no cabeçalho
perfil demonstrativo do Administrador
```

Isso é importante: **estar logado não significa automaticamente ser Administrador**.

São duas decisões diferentes.

## 12.4 Por que o login precisou de JavaScript?

Na versão antiga, clicar em `Entrar` apenas alternava um checkbox usando `<label for="auth-state">`.

Isso permitia trocar de tela, mas não permitia verificar o conteúdo digitado no campo de usuário.

CSS consegue saber coisas como:

```css
input:checked
input:focus
```

mas não é apropriado para fazer uma lógica como:

```text
se o texto digitado for "Fernando", entre como Cliente;
se o texto digitado for "adm", entre como Administrador.
```

Para isso, o JavaScript lê:

```javascript
usernameInput.value
```

procura a conta correspondente e então configura os estados da interface.

## 12.5 Importante: isso não é autenticação real

Apesar de chamarmos essa parte de "login", tecnicamente ela ainda é uma **simulação de autenticação para o protótipo**.

Não existe nesta etapa:

- consulta ao banco de dados;
- comparação segura de senha;
- hash de senha;
- token de sessão;
- cookie de autenticação;
- proteção de rotas no servidor;
- autorização real;
- bloqueio contra alguém alterar o HTML pelo DevTools.

A senha digitada **não é validada**.

As duas contas demonstrativas são:

```text
Fernando → Cliente
adm      → Administrador
```

O objetivo é mostrar visualmente como a interface muda de acordo com o perfil do usuário.

Na aplicação real, quem decide se uma conta é Cliente ou Administrador deve ser o backend, e não o JavaScript que roda no navegador.

---

# 13. Tela de login

A tela começa em:

```html
<div id="login-view" class="login-wrapper">
```

Ela possui, de maneira simplificada:

```text
login-wrapper
├── login-backdrop-grid
└── login-card
    ├── logo-badge
    ├── campo de usuário
    ├── campo de senha
    ├── botão Entrar
    ├── Criar conta
    ├── Esqueci minha senha
    ├── mensagem de erro
    └── contas de demonstração
```

## 13.1 Fundo do login

```html
<div class="login-backdrop-grid">
  <img src="..." alt="poster">
  ...
</div>
```

O CSS transforma essas imagens em uma grade de fundo.

Para localizar essa área:

```text
login-backdrop-grid
```

## 13.2 Cartão de login

```html
<div class="login-card">
```

É a caixa central que contém os campos e ações.

## 13.3 Campo de usuário

O campo atual é:

```html
<label class="form-label" for="login-username">Usuário</label>
<input
  type="text"
  id="login-username"
  class="form-input"
  value="Fernando"
  autocomplete="username"
>
```

O `id` é muito importante porque o JavaScript procura exatamente:

```javascript
document.getElementById('login-username')
```

Depois pode acessar o conteúdo digitado usando:

```javascript
usernameInput.value
```

## 13.4 Campo de senha

```html
<label class="form-label" for="login-password">Senha</label>
<input
  type="password"
  id="login-password"
  class="form-input"
  value="••••••"
  autocomplete="current-password"
>
```

`type="password"` esconde visualmente os caracteres.

No protótipo atual, porém, a senha **não é comparada com nenhum valor**.

O JavaScript guarda uma referência ao campo porque também permite pressionar `Enter` dentro dele para iniciar o fluxo demonstrativo.

## 13.5 O botão `Entrar`

Agora o controle é um botão HTML real:

```html
<button type="button" id="login-submit" class="btn-login">
  Entrar
</button>
```

Na versão antiga ele era um `label`.

Agora ele precisa ser um botão porque o JavaScript escuta o clique:

```javascript
loginButton.addEventListener('click', login);
```

Tradução:

> quando o botão `loginButton` receber um clique, execute a função `login`.

## 13.6 Mensagem de erro

O HTML possui:

```html
<div id="login-error" class="login-error">
  Usuário de demonstração inválido. Use Fernando ou adm.
</div>
```

Por padrão o CSS esconde:

```css
.login-error {
  display: none;
}
```

Quando o JavaScript adiciona a classe `visible`:

```javascript
loginError.classList.add('visible');
```

o CSS passa a exibir:

```css
.login-error.visible {
  display: block;
}
```

Observe a divisão de responsabilidades:

```text
JavaScript → adiciona/remove a classe
CSS        → decide como a classe aparece
```

## 13.7 Criar conta e recuperar senha

A tela também possui:

```html
<a href="#modal-signup" class="auth-secondary-link">Criar conta</a>
<a href="#modal-forgot-password" class="auth-secondary-link">Esqueci minha senha</a>
```

Esses fluxos continuam sendo representações visuais através dos modais do protótipo.

O cadastro, confirmação de e-mail e redefinição de senha não conversam com um servidor real nesta etapa.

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
  <label for="tab-explorar-radio" id="label-tab-explorar" class="nav-tab-btn">Explorar</label>
  <label for="tab-estatisticas-radio" id="label-tab-estatisticas" class="nav-tab-btn">Estatísticas</label>
  <label for="tab-gerenciar-radio" id="label-tab-gerenciar" class="nav-tab-btn">Gerenciar</label>
</nav>
```

Esses cinco elementos são os controles visuais das abas. `Gerenciar` existe no HTML, mas só é exibido quando o estado de Administrador está ativo.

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

# 16. Usuário, perfil e botão de saída

O cabeçalho atual usa elementos com `id` para permitir que o JavaScript troque os dados de acordo com a conta que entrou:

```html
<div class="user-badge">
  <img
    id="header-user-avatar"
    src="..."
    alt="Avatar"
    class="user-avatar"
  >
  <span id="header-user-handle" class="user-handle">@Fernando</span>
</div>
```

Por que os `id` são importantes?

Porque o JavaScript faz:

```javascript
const headerAvatar = document.getElementById('header-user-avatar');
const headerHandle = document.getElementById('header-user-handle');
```

Depois consegue alterar:

```javascript
headerHandle.textContent = account.handle;
headerAvatar.src = account.avatar;
```

Assim não precisamos criar um cabeçalho inteiro para Fernando e outro cabeçalho inteiro para `adm`.

Existe apenas um cabeçalho, e os dados são substituídos.

## 16.1 O botão `Sair`

O item é:

```html
<label
  for="auth-state"
  id="logout-action"
  onclick="this.closest('details').removeAttribute('open')"
>
  Sair
</label>
```

Ele ainda aproveita o mecanismo do checkbox.

Como aponta para:

```html
for="auth-state"
```

o clique desmarca `auth-state`.

O CSS então volta a mostrar o login e esconder a aplicação.

O pequeno `onclick`:

```javascript
this.closest('details').removeAttribute('open')
```

fecha o menu `<details>` do usuário.

Além disso, no bloco JavaScript principal existe um evento para limpar estados visuais relacionados à saída:

```javascript
logoutAction.addEventListener('click', function () {
  profileTab.checked = true;
  loginError.classList.remove('visible');
});
```

Ele:

1. deixa a aba Perfil preparada como tela principal para a próxima entrada;
2. remove uma eventual mensagem de erro visível.

---

# 16.1. JavaScript do protótipo explicado do zero

Esta seção foi escrita pensando em quem **nunca estudou JavaScript**.

O JavaScript atual fica perto do final do arquivo, antes de:

```html
</body>
</html>
```

Isso é vantajoso porque, quando o navegador chega ao `<script>`, os elementos HTML que o código procura já foram lidos e criados.

O bloco atual é:

```javascript
(function () {
  const authState = document.getElementById('auth-state');
  const adminRoleState = document.getElementById('admin-role-state');
  const usernameInput = document.getElementById('login-username');
  const passwordInput = document.getElementById('login-password');
  const loginButton = document.getElementById('login-submit');
  const loginError = document.getElementById('login-error');
  const logoutAction = document.getElementById('logout-action');
  const profileTab = document.getElementById('tab-perfil-radio');

  const headerAvatar = document.getElementById('header-user-avatar');
  const headerHandle = document.getElementById('header-user-handle');
  const profileAvatar = document.getElementById('profile-user-avatar');
  const profileName = document.getElementById('profile-user-name');
  const profileStatus = document.getElementById('profile-user-status');
  const profileEdit = document.getElementById('profile-section-edit');
  const menuEditProfile = document.getElementById('menu-edit-profile');
  const editDisplayName = document.getElementById('edit-display-name');
  const editAvatarPreview = document.getElementById('edit-profile-avatar-preview');

  const accounts = {
    fernando: {
      isAdmin: false,
      handle: '@Fernando',
      name: 'Fernando',
      avatar: '...',
      status: 'Amante da sétima arte'
    },
    adm: {
      isAdmin: true,
      handle: '@adm',
      name: 'adm',
      avatar: '...',
      status: 'Administrador da plataforma'
    }
  };

  function normalizeUsername(value) {
    return value.trim().replace(/^@/, '').toLowerCase();
  }

  function applyAccount(account) {
    adminRoleState.checked = account.isAdmin;
    headerHandle.textContent = account.handle;
    headerAvatar.src = account.avatar;
    headerAvatar.alt = 'Avatar de ' + account.name;

    profileName.textContent = account.name;
    profileAvatar.src = account.avatar;
    profileAvatar.alt = 'Foto de perfil de ' + account.name;
    profileStatus.textContent = account.status;

    editDisplayName.value = account.name;
    editAvatarPreview.src = account.avatar;
    editAvatarPreview.alt = 'Prévia da foto de perfil de ' + account.name;

    profileTab.checked = true;
  }

  function login() {
    const username = normalizeUsername(usernameInput.value);
    const account = accounts[username];

    if (!account) {
      loginError.classList.add('visible');
      authState.checked = false;
      return;
    }

    loginError.classList.remove('visible');
    applyAccount(account);
    authState.checked = true;
  }

  loginButton.addEventListener('click', login);

  usernameInput.addEventListener('keydown', function (event) {
    if (event.key === 'Enter') login();
  });

  passwordInput.addEventListener('keydown', function (event) {
    if (event.key === 'Enter') login();
  });

  menuEditProfile.addEventListener('click', function () {
    profileTab.checked = true;
    profileEdit.checked = true;
    const menu = this.closest('details');
    if (menu) menu.removeAttribute('open');
  });

  logoutAction.addEventListener('click', function () {
    profileTab.checked = true;
    loginError.classList.remove('visible');
  });
})();
```

Agora vamos desmontar absolutamente cada parte.

## 16.1.1 O que é `<script>`?

JavaScript dentro de uma página HTML é colocado entre:

```html
<script>
  // JavaScript
</script>
```

HTML descreve a estrutura.

CSS descreve a aparência.

JavaScript executa instruções.

Uma comparação simples:

```text
HTML       → quais peças existem
CSS        → como as peças parecem
JavaScript → o que acontece quando alguma coisa ocorre
```

No protótipo, JavaScript não constrói a aplicação inteira. Ele apenas complementa a estrutura HTML/CSS.

## 16.1.2 O que é o DOM?

Quando o navegador lê o HTML, ele cria uma representação da página chamada **DOM**, de *Document Object Model*.

Podemos imaginar:

```html
<body>
  <input id="login-username">
  <button id="login-submit">Entrar</button>
</body>
```

como uma árvore:

```text
document
└── body
    ├── input#login-username
    └── button#login-submit
```

JavaScript consegue procurar elementos nessa árvore e modificá-los.

A palavra:

```javascript
document
```

representa o documento HTML carregado.

## 16.1.3 O que significa `const`?

Exemplo:

```javascript
const authState = document.getElementById('auth-state');
```

`const` cria uma variável cujo vínculo não será substituído depois.

Podemos ler como:

> crie uma referência chamada `authState` e guarde nela o elemento HTML de id `auth-state`.

Não confunda:

```javascript
authState
```

com:

```html
id="auth-state"
```

`authState` é o nome da variável JavaScript.

`auth-state` é o `id` do elemento HTML.

Poderíamos escrever:

```javascript
const qualquerNome = document.getElementById('auth-state');
```

e funcionaria.

Usamos `authState` porque o nome explica o que a variável representa.

## 16.1.4 `document.getElementById()`

Esta função:

```javascript
document.getElementById('login-username')
```

significa:

> procure no documento o elemento cujo `id` é `login-username`.

Se o HTML contém:

```html
<input id="login-username">
```

a função devolve uma referência para esse elemento.

Então:

```javascript
const usernameInput = document.getElementById('login-username');
```

permite que linhas posteriores usem:

```javascript
usernameInput.value
```

em vez de procurar o elemento novamente.

## 16.1.5 Todas as referências iniciais

Este grupo:

```javascript
const authState = document.getElementById('auth-state');
const adminRoleState = document.getElementById('admin-role-state');
const usernameInput = document.getElementById('login-username');
const passwordInput = document.getElementById('login-password');
const loginButton = document.getElementById('login-submit');
const loginError = document.getElementById('login-error');
const logoutAction = document.getElementById('logout-action');
const profileTab = document.getElementById('tab-perfil-radio');
```

guarda referências para:

| Variável JavaScript | Elemento HTML | Para que é usada |
|---|---|---|
| `authState` | `#auth-state` | saber/controlar se o app está aberto |
| `adminRoleState` | `#admin-role-state` | controlar a permissão visual de Admin |
| `usernameInput` | `#login-username` | ler o nome digitado |
| `passwordInput` | `#login-password` | detectar `Enter` no campo de senha |
| `loginButton` | `#login-submit` | detectar clique em Entrar |
| `loginError` | `#login-error` | mostrar/esconder erro |
| `logoutAction` | `#logout-action` | reagir ao clique em Sair |
| `profileTab` | `#tab-perfil-radio` | voltar a navegação principal para Perfil |

Depois temos:

```javascript
const headerAvatar = document.getElementById('header-user-avatar');
const headerHandle = document.getElementById('header-user-handle');
const profileAvatar = document.getElementById('profile-user-avatar');
const profileName = document.getElementById('profile-user-name');
const profileStatus = document.getElementById('profile-user-status');
const profileEdit = document.getElementById('profile-section-edit');
const menuEditProfile = document.getElementById('menu-edit-profile');
const editDisplayName = document.getElementById('edit-display-name');
const editAvatarPreview = document.getElementById('edit-profile-avatar-preview');
```

Essas referências permitem trocar os dados visuais do usuário e abrir a área de edição de perfil.

## 16.1.6 O objeto `accounts`

O código possui:

```javascript
const accounts = {
  fernando: {
    isAdmin: false,
    handle: '@Fernando',
    name: 'Fernando',
    avatar: '...',
    status: 'Amante da sétima arte'
  },
  adm: {
    isAdmin: true,
    handle: '@adm',
    name: 'adm',
    avatar: '...',
    status: 'Administrador da plataforma'
  }
};
```

Isso é um **objeto JavaScript**.

Para quem está começando, pense nele como uma pequena tabela de dados escrita diretamente no código.

Estrutura mental:

```text
accounts
│
├── fernando
│   ├── isAdmin = false
│   ├── handle  = @Fernando
│   ├── name    = Fernando
│   ├── avatar  = ...
│   └── status  = Amante da sétima arte
│
└── adm
    ├── isAdmin = true
    ├── handle  = @adm
    ├── name    = adm
    ├── avatar  = ...
    └── status  = Administrador da plataforma
```

`false` e `true` são valores booleanos.

Booleano significa que só existem duas possibilidades principais:

```text
true  → verdadeiro
false → falso
```

Então:

```javascript
isAdmin: false
```

significa que Fernando não é Administrador.

E:

```javascript
isAdmin: true
```

significa que `adm` é Administrador.

Isso **não é um banco de dados**.

As contas estão escritas no próprio arquivo e qualquer pessoa pode vê-las abrindo o código.

Por isso elas servem somente para demonstração.

## 16.1.7 A função `normalizeUsername`

```javascript
function normalizeUsername(value) {
  return value.trim().replace(/^@/, '').toLowerCase();
}
```

Primeiro, o formato de uma função:

```javascript
function nomeDaFuncao(parametro) {
  // instruções
}
```

Aqui:

```javascript
function normalizeUsername(value)
```

cria uma função chamada `normalizeUsername`.

`value` é o parâmetro: o valor que será entregue à função.

Quando fazemos:

```javascript
normalizeUsername(usernameInput.value)
```

o texto digitado pelo usuário entra na função como `value`.

### `trim()`

```javascript
value.trim()
```

remove espaços do começo e do fim.

Exemplo:

```text
"   Fernando   "
```

vira:

```text
"Fernando"
```

### `replace(/^@/, '')`

Depois:

```javascript
.replace(/^@/, '')
```

remove um `@` caso ele esteja no início.

A parte:

```javascript
/^@/
```

é uma **expressão regular**, ou regex.

Não é preciso dominar regex para entender este caso.

Aqui:

```text
^  → começo do texto
@  → caractere @
```

Portanto:

```text
@Fernando
```

vira:

```text
Fernando
```

### `toLowerCase()`

Por último:

```javascript
.toLowerCase()
```

transforma tudo em letras minúsculas.

Então:

```text
Fernando
FERNANDO
fernando
FeRnAnDo
```

todos viram:

```text
fernando
```

A função inteira:

```javascript
return value.trim().replace(/^@/, '').toLowerCase();
```

pode ser lida como:

> pegue o texto, retire espaços externos, retire `@` inicial, converta para minúsculas e devolva o resultado.

`return` significa:

> devolva este resultado para quem chamou a função.

## 16.1.8 Por que encadear funções com ponto?

Observe:

```javascript
value.trim().replace(/^@/, '').toLowerCase()
```

Cada etapa devolve uma nova string e a etapa seguinte continua trabalhando sobre ela.

Podemos imaginar:

```text
"  @Fernando  "
        ↓ trim()
"@Fernando"
        ↓ replace()
"Fernando"
        ↓ toLowerCase()
"fernando"
```

## 16.1.9 A função `applyAccount`

```javascript
function applyAccount(account) {
```

Essa função recebe um objeto de conta.

Se recebeu a conta de `adm`, `account` representa:

```javascript
{
  isAdmin: true,
  handle: '@adm',
  name: 'adm',
  ...
}
```

Então podemos acessar propriedades com ponto:

```javascript
account.isAdmin
account.handle
account.name
account.avatar
account.status
```

### Definindo se é Admin

```javascript
adminRoleState.checked = account.isAdmin;
```

Se:

```javascript
account.isAdmin === true
```

o checkbox administrativo fica marcado.

Se:

```javascript
account.isAdmin === false
```

fica desmarcado.

Essa é a linha que conecta a conta escolhida à permissão visual da interface.

### Alterando texto

```javascript
headerHandle.textContent = account.handle;
```

`textContent` representa o texto dentro de um elemento HTML.

Se:

```javascript
account.handle === '@adm'
```

o conteúdo:

```html
<span id="header-user-handle">@Fernando</span>
```

passa visualmente a ser:

```html
<span id="header-user-handle">@adm</span>
```

O HTML original não é reescrito no arquivo em disco.

A mudança acontece apenas na página carregada no navegador.

### Alterando uma imagem

```javascript
headerAvatar.src = account.avatar;
```

`src` é o mesmo atributo que usamos no HTML:

```html
<img src="imagem.jpg">
```

JavaScript consegue alterá-lo diretamente.

### Alterando o texto alternativo

```javascript
headerAvatar.alt = 'Avatar de ' + account.name;
```

O operador:

```javascript
+
```

aqui concatena textos.

Se:

```javascript
account.name === 'Fernando'
```

o resultado é:

```text
Avatar de Fernando
```

### Atualizando o Perfil

```javascript
profileName.textContent = account.name;
profileAvatar.src = account.avatar;
profileAvatar.alt = 'Foto de perfil de ' + account.name;
profileStatus.textContent = account.status;
```

Isso garante que o cabeçalho e a página de Perfil representem a mesma conta.

### Atualizando a tela Editar Perfil

```javascript
editDisplayName.value = account.name;
editAvatarPreview.src = account.avatar;
editAvatarPreview.alt = 'Prévia da foto de perfil de ' + account.name;
```

Aqui aparece uma diferença importante:

```javascript
textContent
```

é usado para o texto de elementos como `<span>`, `<p>` e `<h2>`.

Já:

```javascript
value
```

é usado para o conteúdo de um campo `<input>`.

### Voltando para Perfil

```javascript
profileTab.checked = true;
```

Marca o radio principal do Perfil.

Assim cada novo login começa em Perfil, em vez de reaproveitar alguma aba que tenha ficado selecionada anteriormente.

## 16.1.10 A função `login`

A função principal é:

```javascript
function login() {
  const username = normalizeUsername(usernameInput.value);
  const account = accounts[username];

  if (!account) {
    loginError.classList.add('visible');
    authState.checked = false;
    return;
  }

  loginError.classList.remove('visible');
  applyAccount(account);
  authState.checked = true;
}
```

Vamos por partes.

### Lendo e normalizando o usuário

```javascript
const username = normalizeUsername(usernameInput.value);
```

Se foi digitado:

```text
  @FERNANDO
```

`usernameInput.value` contém esse texto.

`normalizeUsername()` transforma em:

```text
fernando
```

E o resultado é guardado na variável:

```javascript
username
```

### Procurando a conta

```javascript
const account = accounts[username];
```

Esta sintaxe usa colchetes para acessar uma propriedade pelo valor de uma variável.

Se:

```javascript
username === 'fernando'
```

então:

```javascript
accounts[username]
```

equivale a:

```javascript
accounts['fernando']
```

e encontra a conta de Fernando.

Se:

```javascript
username === 'adm'
```

encontra a conta administrativa.

Se o usuário digitou algo que não existe:

```text
joao
```

então:

```javascript
accounts['joao']
```

não encontra nada.

O resultado será `undefined`.

`undefined` significa, de forma simplificada:

> não existe um valor definido aqui.

## 16.1.11 O `if (!account)`

```javascript
if (!account) {
```

`if` significa:

> se esta condição for verdadeira, execute o bloco.

O símbolo:

```javascript
!
```

é uma negação.

Então:

```javascript
!account
```

pode ser entendido aqui como:

> se não existe uma conta válida.

Quando isso acontece:

```javascript
loginError.classList.add('visible');
```

adiciona a classe:

```text
visible
```

à mensagem de erro.

Depois:

```javascript
authState.checked = false;
```

garante que a aplicação continue fechada.

E:

```javascript
return;
```

interrompe a função naquele ponto.

Isso é importante.

Sem `return`, o código continuaria executando as linhas abaixo e poderia tentar entrar mesmo após detectar uma conta inválida.

Fluxo:

```text
usuário inválido
     ↓
mostra erro
     ↓
mantém app fechado
     ↓
return
     ↓
função termina
```

## 16.1.12 Quando a conta existe

Se a conta foi encontrada, o `if` é ignorado e chegamos a:

```javascript
loginError.classList.remove('visible');
```

Isso remove a mensagem de erro, caso ela estivesse visível.

Depois:

```javascript
applyAccount(account);
```

chama a função que configura:

- papel Cliente/Admin;
- nome;
- handle;
- avatar;
- status;
- dados da tela Editar Perfil;
- aba inicial.

Por último:

```javascript
authState.checked = true;
```

marca o estado de autenticação visual.

O CSS percebe:

```css
#auth-state:checked
```

e troca a tela de login pela aplicação.

## 16.1.13 `addEventListener`: como o JavaScript espera uma ação

Esta linha:

```javascript
loginButton.addEventListener('click', login);
```

pode ser lida como:

> fique observando o botão; quando ocorrer um `click`, execute `login`.

`addEventListener` registra um **ouvinte de evento**.

Evento é algo que acontece na página.

Exemplos:

```text
click
keydown
mouseover
submit
change
```

No protótipo usamos principalmente `click` e `keydown`.

## 16.1.14 Entrar pressionando Enter

```javascript
usernameInput.addEventListener('keydown', function (event) {
  if (event.key === 'Enter') login();
});
```

O evento:

```text
keydown
```

acontece quando uma tecla é pressionada.

A função recebe:

```javascript
event
```

que contém informações sobre o que aconteceu.

Então:

```javascript
event.key
```

indica qual tecla foi pressionada.

A condição:

```javascript
event.key === 'Enter'
```

pergunta:

> a tecla pressionada foi Enter?

O operador:

```javascript
===
```

faz uma comparação estrita.

Para quem está começando, podemos ler simplesmente como:

> é exatamente igual a?

Se for Enter:

```javascript
login();
```

executa a função de login.

A mesma lógica existe no campo de senha:

```javascript
passwordInput.addEventListener('keydown', function (event) {
  if (event.key === 'Enter') login();
});
```

Assim o usuário pode clicar em Entrar ou pressionar Enter.

## 16.1.15 O que é `function (event) { ... }` sem nome?

Neste trecho:

```javascript
function (event) {
  if (event.key === 'Enter') login();
}
```

a função não possui nome.

É uma **função anônima**.

Ela foi criada porque só precisamos dela naquele evento específico.

Podemos ler:

> quando ocorrer o evento, execute este pequeno bloco de código.

## 16.1.16 Abrindo Editar Perfil

```javascript
menuEditProfile.addEventListener('click', function () {
  profileTab.checked = true;
  profileEdit.checked = true;
  const menu = this.closest('details');
  if (menu) menu.removeAttribute('open');
});
```

Quando o usuário clica em `Editar`:

```javascript
profileTab.checked = true;
```

garante que a aba principal seja Perfil.

Depois:

```javascript
profileEdit.checked = true;
```

marca o radio da subseção Editar Perfil.

O CSS correspondente mostra essa área.

### O que é `this`?

Dentro dessa função tradicional:

```javascript
function () { ... }
```

`this` representa o elemento que recebeu o evento.

Neste caso:

```text
this → menuEditProfile
```

### O que é `closest()`?

```javascript
this.closest('details')
```

começa no elemento atual e procura o ancestral `<details>` mais próximo.

O menu de usuário foi construído com:

```html
<details>
  ...
</details>
```

Então:

```javascript
const menu = this.closest('details');
```

guarda esse `<details>` na variável `menu`.

### Por que `if (menu)`?

```javascript
if (menu)
```

significa:

> se realmente encontramos esse elemento.

Só então executamos:

```javascript
menu.removeAttribute('open');
```

O atributo `open` mantém um `<details>` aberto.

Removê-lo fecha o menu.

## 16.1.17 O evento de logout

```javascript
logoutAction.addEventListener('click', function () {
  profileTab.checked = true;
  loginError.classList.remove('visible');
});
```

Esse evento não é o responsável principal por sair.

A saída propriamente dita ainda acontece porque o `<label>` está associado a:

```html
for="auth-state"
```

e desmarca o checkbox.

O JavaScript apenas faz limpeza de interface:

```javascript
profileTab.checked = true;
```

prepara Perfil para a próxima entrada.

E:

```javascript
loginError.classList.remove('visible');
```

garante que uma mensagem de erro anterior não fique aberta.

## 16.1.18 A função autoexecutável `(function () { ... })();`

O JavaScript inteiro está envolvido por:

```javascript
(function () {
  // código
})();
```

Essa construção é conhecida como IIFE (*Immediately Invoked Function Expression*), ou função executada imediatamente.

Podemos entender assim:

```text
cria uma função
      ↓
executa imediatamente
      ↓
todo o código de configuração roda uma vez
```

O `()` final é o que executa a função.

Uma vantagem é evitar espalhar variáveis como:

```javascript
authState
accounts
loginButton
```

diretamente no escopo global da página.

Para quem está começando, basta guardar a ideia:

> esse bloco serve como uma caixa que organiza o JavaScript do protótipo e é executada assim que o navegador chega ao `<script>`.

## 16.1.19 Fluxo completo de Fernando

Se o usuário digita:

```text
Fernando
```

acontece:

```text
1. Clique em Entrar
        ↓
2. evento click chama login()
        ↓
3. usernameInput.value
        ↓
4. normalizeUsername("Fernando")
        ↓
5. "fernando"
        ↓
6. accounts["fernando"]
        ↓
7. conta encontrada
        ↓
8. applyAccount(conta)
        ↓
9. adminRoleState.checked = false
        ↓
10. cabeçalho/perfil recebem Fernando
        ↓
11. authState.checked = true
        ↓
12. CSS mostra o app
        ↓
13. CSS mantém Gerenciar escondido
```

## 16.1.20 Fluxo completo de `adm`

```text
1. Digita adm
        ↓
2. login()
        ↓
3. normalizeUsername("adm")
        ↓
4. accounts["adm"]
        ↓
5. conta encontrada
        ↓
6. applyAccount(conta)
        ↓
7. adminRoleState.checked = true
        ↓
8. cabeçalho muda para @adm
        ↓
9. foto/status do Admin são aplicados
        ↓
10. authState.checked = true
        ↓
11. CSS mostra o app
        ↓
12. CSS mostra Gerenciar
```

## 16.1.21 Fluxo de um usuário inválido

Se for digitado:

```text
banana
```

acontece:

```text
accounts["banana"]
        ↓
undefined
        ↓
!account é verdadeiro
        ↓
mensagem de erro aparece
        ↓
authState permanece false
        ↓
return encerra a função
        ↓
usuário continua no login
```

## 16.1.22 E a senha?

É importante não interpretar o código errado.

Embora exista:

```javascript
const passwordInput = document.getElementById('login-password');
```

não existe:

```javascript
if (password === ...)
```

nem qualquer consulta a banco.

O campo de senha é usado apenas para permitir:

```text
pressionar Enter
      ↓
executar login()
```

Logo:

```text
Fernando + qualquer senha → entra como Cliente
adm + qualquer senha      → entra como Administrador
```

Isso é aceitável apenas porque esta etapa é um protótipo visual.

## 16.1.23 Por que nunca fazer autenticação real assim?

Em um sistema real, alguém pode abrir as ferramentas do navegador e enxergar o JavaScript.

A pessoa poderia encontrar:

```javascript
accounts
```

ou até executar manualmente:

```javascript
adminRoleState.checked = true;
```

Isso prova que o estado atual é **apenas visual**.

A arquitetura real deverá ser aproximadamente:

```text
Frontend
   │
   │ usuário + senha
   ↓
Backend
   │
   ├── procura conta
   ├── verifica hash da senha
   ├── verifica permissões
   └── cria sessão/token
            │
            ↓
Frontend recebe apenas o resultado necessário
```

E, principalmente, o backend deve validar novamente a permissão em cada operação administrativa.

Esconder o botão `Gerenciar` no navegador **não é segurança**.

Segurança real significa também impedir que um Cliente chame diretamente uma rota administrativa no servidor.

## 16.1.24 Resumo dos conceitos JavaScript usados

| Conceito | Exemplo no projeto | Significado simplificado |
|---|---|---|
| variável constante | `const usernameInput = ...` | guarda uma referência/valor |
| DOM | `document` | representação da página no navegador |
| buscar elemento | `getElementById()` | encontra HTML pelo `id` |
| objeto | `accounts` | agrupa dados relacionados |
| propriedade | `account.name` | acessa um dado do objeto |
| função | `function login()` | bloco reutilizável de instruções |
| parâmetro | `account` | valor recebido pela função |
| retorno | `return ...` | devolve valor ou encerra função |
| condição | `if (...)` | executa algo somente se a condição for verdadeira |
| negação | `!account` | inverte/testa ausência do valor |
| comparação | `===` | verifica igualdade estrita |
| evento | `click`, `keydown` | algo que aconteceu na página |
| listener | `addEventListener()` | espera um evento acontecer |
| texto do elemento | `.textContent` | lê/altera texto de tags |
| valor de input | `.value` | lê/altera conteúdo de campo |
| checkbox/radio | `.checked` | lê/altera marcado/desmarcado |
| classes CSS | `.classList.add/remove` | adiciona/remove classe |
| atributo | `.src`, `.alt` | lê/altera atributo do elemento |
| função anônima | `function (event) {}` | função usada diretamente em um evento |
| IIFE | `(function(){...})();` | função executada imediatamente |
| media query via JS | `window.matchMedia()` | testa características do dispositivo |
| largura da janela | `window.innerWidth` | lê a largura útil atual |
| cancelar ação padrão | `event.preventDefault()` | impede o comportamento automático de um elemento |
| parar propagação | `event.stopPropagation()` | impede o evento de continuar subindo |
| testar classe | `classList.contains()` | verifica se um estado CSS está ativo |
| medir elemento | `getBoundingClientRect()` | obtém dimensões atuais de um elemento |
| variável CSS via JS | `style.setProperty()` | altera uma custom property do CSS |


## 16.1.25 A ideia mais importante para memorizar

Não tentem decorar o JavaScript inteiro.

Memorizem o fluxo:

```text
1. localizar elementos HTML
2. guardar referências em const
3. guardar os dados das contas
4. ler o username
5. normalizar o texto
6. procurar a conta
7. alterar os elementos visuais
8. alterar os checkboxes de estado
9. deixar o CSS reagir a esses estados
```

Se esse fluxo estiver claro, o código deixa de parecer um bloco misterioso e passa a ser apenas uma sequência de pequenas ações.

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


## 17.2 A mesma estrutura muda de papel em tablet e celular

Na versão atual, `.sidebar-drawer` **não significa mais necessariamente uma barra lateral visível**.

No desktop, ela continua sendo realmente uma sidebar lateral.

Em tablet e celular, o mesmo HTML é reaproveitado como um **menu contextual suspenso**, aberto a partir das opções do menu horizontal.

Isso é importante porque evita duplicar todos os itens de navegação em dois lugares diferentes.

A arquitetura pode ser entendida assim:

```text
mesmo HTML da .sidebar-drawer
        │
        ├── desktop → barra lateral
        │
        └── tablet/celular → menu contextual suspenso
```

Portanto, se alguém adicionar uma nova opção dentro de um `submenu-context`, essa opção poderá aparecer tanto na sidebar do desktop quanto no menu contextual touch, desde que as regras de estado da seção também sejam atualizadas.

A transformação é feita principalmente dentro do bloco:

```css
@media (max-width: 1200px), (hover: none) and (pointer: coarse) {
  ...
}
```

e o estado de abertura é representado pela classe:

```text
touch-context-open
```

no elemento:

```html
<div id="app-view" class="app-wrapper">
```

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

# 55. Responsividade: visão geral

A responsividade atual é mais sofisticada do que nas primeiras versões do protótipo.

Ela não consiste apenas em reduzir colunas. O sistema muda também **a forma de navegação** conforme o tipo de tela.

A ideia geral é:

```text
DESKTOP AMPLO / COM MOUSE
        ↓
menu horizontal
+
sidebar lateral contextual

TABLET OU DISPOSITIVO TOUCH
        ↓
menu horizontal
+
menu contextual suspenso
(sem sidebar lateral)

CELULAR
        ↓
menu horizontal rolável
+
menu contextual suspenso
+
conteúdo em uma coluna
```

## 55.1 O `viewport` continua sendo essencial

No `<head>` existe:

```html
<meta name="viewport" content="width=device-width, initial-scale=1.0">
```

Sem essa linha, navegadores móveis podem trabalhar com uma largura virtual maior do que a tela física.

Isso faria os breakpoints se comportarem de maneira inesperada.

É importante entender:

```text
viewport
≠
responsividade pronta
```

O `viewport` apenas cria as condições corretas.

A responsividade real é construída com CSS e, no caso do menu contextual, também com JavaScript.

---

## 55.2 O breakpoint principal não olha apenas a largura

O bloco principal da versão atual usa:

```css
@media (max-width: 1200px), (hover: none) and (pointer: coarse) {
  ...
}
```

Essa regra tem **duas condições separadas por vírgula**.

Em uma media query, a vírgula funciona aproximadamente como um `OU`.

Assim:

```text
largura <= 1200px
OU
dispositivo sem hover e com ponteiro coarse
        ↓
ativar modo de navegação para tablet/touch
```

### `max-width: 1200px`

Significa que o bloco é ativado quando a área disponível do navegador possui no máximo 1200 pixels CSS de largura.

Isso pode incluir:

- tablets;
- celulares;
- janelas estreitas em computadores;
- alguns notebooks com janela reduzida.

### `(hover: none)`

Indica que o mecanismo principal de interação não possui um comportamento real de `hover`.

Isso é comum em telas touch.

### `(pointer: coarse)`

`coarse` significa que o dispositivo apontador possui baixa precisão quando comparado a um mouse.

O exemplo clássico é o dedo em uma tela touch.

Portanto, o código não tenta adivinhar o aparelho pelo nome. Ele observa características da interação.

---

## 55.3 Por que não usar somente largura?

Um tablet grande pode possuir uma resolução relativamente alta e ainda assim ser operado por toque.

Se o projeto verificasse apenas:

```css
max-width
```

alguns dispositivos touch poderiam acabar recebendo uma interface pensada para mouse e `hover`.

Por isso existe a segunda condição:

```css
(hover: none) and (pointer: coarse)
```

Esse detalhe é importante para entender a arquitetura atual.

---

## 55.4 Desktop: sidebar tradicional

Fora do modo touch/compacto, a navegação mantém a ideia original:

```text
menu horizontal
       +
sidebar lateral
```

A sidebar pode ficar compacta e aumentar quando o usuário passa o mouse.

Esse comportamento faz sentido em desktop porque o mouse possui `hover`.

A regra visual original continua baseada em:

```css
.sidebar-drawer {
  ...
}

.sidebar-drawer:hover {
  ...
}
```

O menu lateral mostra apenas o submenu correspondente à área selecionada.

Por exemplo:

```text
Perfil       → opções de Perfil
Catálogo     → opções de Catálogo
Explorar     → opções de Explorar
Estatísticas → opções de Estatísticas
Gerenciar    → opções administrativas
```

---

## 55.5 `min-width: 0`: uma regra pequena que evita vários bugs

Antes dos breakpoints, o código aplica:

```css
.main-content,
.tab-section,
.profile-grid-layout > *,
.community-grid-2 > *,
.community-grid-3 > *,
.admin-content-grid > *,
.admin-metrics-grid > *,
.edit-profile-grid > *,
.professional-profile > * {
  min-width: 0;
}
```

Esse detalhe é especialmente importante em elementos que são filhos de `grid` ou `flex`.

Por padrão, alguns filhos podem tentar manter a largura mínima necessária para seu conteúdo.

Isso pode provocar:

```text
card muito largo
        ↓
grid não consegue encolher
        ↓
conteúdo vaza horizontalmente
```

Com:

```css
min-width: 0;
```

o navegador recebe permissão para encolher esses elementos dentro da coluna disponível.

---

## 55.6 Imagens e outros elementos de mídia

O código também utiliza:

```css
img,
video,
svg,
canvas {
  max-width: 100%;
}
```

Isso impede que uma imagem ou outro elemento gráfico ultrapasse a largura máxima de seu contêiner.

Não significa que todas as imagens terão `width: 100%`.

Significa apenas:

> se a mídia for maior do que o espaço disponível, ela pode encolher até caber.

---

# 56. Responsividade em tablet e celular: menu contextual

Essa é a mudança mais importante da responsividade atual.

Em tablet/celular, a sidebar lateral é **abolida visualmente**.

O usuário continua usando o menu horizontal principal:

```text
Perfil | Catálogo | Explorar | Estatísticas
```

Ao tocar em uma dessas áreas, aparece um menu suspenso contendo as opções que, no desktop, ficariam na sidebar.

Exemplo:

```text
tocar em Catálogo
       ↓
selecionar a aba Catálogo
       ↓
abrir menu contextual
       ↓
Todas as obras
Assistindo
Assistidos
Pretendo assistir
Abandonados
Meus favoritos
Minhas Listas
```

---

## 56.1 A sidebar não é duplicada

O projeto não cria um segundo conjunto completo de links para mobile.

Ele reaproveita:

```html
<aside class="sidebar-drawer">
```

e muda sua apresentação usando CSS.

Dentro do breakpoint touch:

```css
.sidebar-drawer,
.sidebar-drawer:hover {
  display: none;
  position: fixed;
  top: var(--touch-header-height, 68px);
  left: 0;
  right: 0;
  width: 100%;
  ...
}
```

O ponto principal é:

```css
position: fixed;
left: 0;
right: 0;
width: 100%;
```

A antiga sidebar passa a se comportar como um painel horizontal suspenso abaixo do cabeçalho.

Inicialmente:

```css
display: none;
```

Portanto, ela fica escondida.

---

## 56.2 Como o menu é aberto

Quando o JavaScript adiciona:

```text
touch-context-open
```

ao `#app-view`, esta regra passa a valer:

```css
#app-view.touch-context-open .sidebar-drawer {
  display: block;
  animation: touchMenuOpen 0.18s ease-out both;
}
```

Então temos:

```text
#app-view
sem classe touch-context-open
        ↓
menu escondido

#app-view.touch-context-open
        ↓
menu visível
```

A classe funciona como um **estado da interface**.

É a mesma ideia geral usada em outros lugares do projeto com `radio` e `checkbox`, mas aqui o estado é mantido por uma classe adicionada/removida com JavaScript.

---

## 56.3 O fundo escuro atrás do menu

Quando o menu está aberto:

```css
#app-view.touch-context-open .app-body::before {
  content: "";
  position: fixed;
  ...
  background: rgba(0, 0, 0, 0.48);
}
```

Esse pseudo-elemento cria uma camada escura sobre o restante da aplicação.

Visualmente:

```text
cabeçalho
──────────────
menu contextual
──────────────
fundo escurecido
conteúdo da página
```

Isso ajuda o usuário a perceber que o menu está temporariamente sobre o conteúdo.

---

## 56.4 A altura do cabeçalho não é fixa

Em celular, o cabeçalho pode ocupar mais de uma linha.

Por isso seria frágil escrever algo como:

```css
top: 60px;
```

e assumir que o cabeçalho sempre terá 60 pixels.

O JavaScript mede a altura real:

```javascript
const headerHeight = topHeader.getBoundingClientRect().height;
```

Depois grava o valor em uma variável CSS:

```javascript
appView.style.setProperty(
  '--touch-header-height',
  headerHeight + 'px'
);
```

Finalmente, o CSS usa:

```css
top: var(--touch-header-height, 68px);
```

### Fluxo

```text
JavaScript mede o header
        ↓
obtém, por exemplo, 92px
        ↓
cria --touch-header-height: 92px
        ↓
CSS posiciona o menu em top: 92px
```

Isso evita que o menu fique por cima do cabeçalho.

---

## 56.5 Como o JavaScript decide usar esse modo

Existe:

```javascript
function isContextNavigationMode() {
  return window.innerWidth <= 1200 ||
         window.matchMedia('(hover: none) and (pointer: coarse)').matches;
}
```

Vamos separar.

### `window.innerWidth`

```javascript
window.innerWidth
```

representa a largura interna atual da janela do navegador, em pixels CSS.

Então:

```javascript
window.innerWidth <= 1200
```

produz:

```text
true  → janela com até 1200px
false → janela maior que 1200px
```

### `window.matchMedia(...)`

```javascript
window.matchMedia(
  '(hover: none) and (pointer: coarse)'
).matches
```

pergunta ao navegador:

> as características do dispositivo correspondem a essa media query?

`.matches` devolve `true` ou `false`.

### Operador `||`

```javascript
condicaoA || condicaoB
```

significa `OU`.

Portanto:

```javascript
return window.innerWidth <= 1200 ||
       window.matchMedia(...).matches;
```

significa:

> use o menu contextual se a tela estiver compacta **ou** se o dispositivo principal for touch.

---

## 56.6 Como cada botão do menu horizontal recebe o clique

O código encontra todos os botões:

```javascript
const topNavButtons =
  document.querySelectorAll('.top-nav .nav-tab-btn');
```

`querySelectorAll()` devolve uma coleção de elementos que correspondem ao seletor CSS informado.

Depois:

```javascript
topNavButtons.forEach(function (button) {
  button.addEventListener('click', function (event) {
    ...
  });
});
```

Isso significa:

```text
para cada botão
       ↓
adicione um listener
       ↓
espere um click
```

---

## 56.7 Por que existe `preventDefault()`?

No HTML, as abas principais são `label` associados a `radio`.

Exemplo:

```html
<label for="tab-catalogo-radio" class="nav-tab-btn">
  Catálogo
</label>
```

Normalmente clicar nesse `label` já marcaria automaticamente o `radio`.

No modo contextual, porém, o JavaScript precisa controlar a sequência de ações.

Por isso usa:

```javascript
event.preventDefault();
```

Isso significa:

> impeça o comportamento padrão que este clique teria.

Em seguida o próprio JavaScript marca o radio:

```javascript
control.checked = true;
```

Assim o fluxo fica previsível:

```text
clique
 ↓
JavaScript assume o controle
 ↓
marca a aba correta
 ↓
abre/fecha o menu contextual
```

---

## 56.8 E `stopPropagation()`?

Também existe:

```javascript
event.stopPropagation();
```

Eventos no navegador normalmente podem subir pela árvore do documento.

Isso é chamado de **propagação** ou **bubbling**.

Sem essa linha, o mesmo clique que abre o menu poderia chegar ao listener global usado para detectar cliques fora do menu.

O resultado poderia ser:

```text
abre menu
 ↓
mesmo clique chega no document
 ↓
document interpreta como clique externo
 ↓
fecha menu
```

`stopPropagation()` ajuda a impedir esse conflito.

---

## 56.9 Abrir o menu

A função:

```javascript
function openTouchContextMenu(button) {
  if (!appView) return;

  updateTouchMenuOffset();

  if (touchContextTitle) {
    touchContextTitle.textContent =
      'Opções de ' + button.textContent.trim();
  }

  appView.classList.add('touch-context-open');
  updateTouchMenuAria();
}
```

faz quatro coisas.

### 1. Confere se `appView` existe

```javascript
if (!appView) return;
```

Se o elemento não existir, a função termina.

### 2. Atualiza a posição

```javascript
updateTouchMenuOffset();
```

Mede o cabeçalho e atualiza `--touch-header-height`.

### 3. Atualiza o título

Se o usuário tocou em:

```text
Catálogo
```

o título pode ficar:

```text
Opções de Catálogo
```

### 4. Adiciona a classe

```javascript
appView.classList.add('touch-context-open');
```

Essa é a ação que faz o CSS mostrar o painel.

---

## 56.10 Fechar o menu

A função inversa é:

```javascript
function closeTouchContextMenu() {
  if (!appView) return;

  appView.classList.remove('touch-context-open');
  updateTouchMenuAria();
}
```

A linha:

```javascript
classList.remove(...)
```

remove o estado visual.

Assim:

```text
add    → abre
remove → fecha
```

---

## 56.11 Tocar novamente na mesma aba

O código guarda dois estados:

```javascript
const wasAlreadySelected = control.checked;
const menuWasOpen =
  appView.classList.contains('touch-context-open');
```

`classList.contains()` pergunta:

> esta classe existe no elemento?

Se a aba já estava selecionada **e** o menu estava aberto:

```javascript
if (wasAlreadySelected && menuWasOpen) {
  closeTouchContextMenu();
  return;
}
```

Ou seja, tocar novamente funciona como um toggle:

```text
Catálogo + menu fechado
        ↓ toque
Catálogo + menu aberto
        ↓ toque novamente
Catálogo + menu fechado
```

---

## 56.12 Escolher uma opção fecha o menu

Todos os itens contextuais recebem:

```javascript
contextualMenuItems.forEach(function (item) {
  item.addEventListener('click', function () {
    if (isContextNavigationMode()) {
      closeTouchContextMenu();
    }
  });
});
```

Isso significa que, depois de escolher:

```text
Assistindo
Minhas Listas
Amigos
Conquistas
...
```

o painel é fechado automaticamente.

---

## 56.13 Tocar fora também fecha

Existe um listener no documento:

```javascript
document.addEventListener('click', function (event) {
  ...
});
```

Ele verifica se o clique aconteceu:

```text
dentro do menu horizontal?
dentro do menu contextual?
```

Se a resposta for `não` para ambos:

```javascript
closeTouchContextMenu();
```

Esse comportamento é comum em dropdowns e menus suspensos.

---

## 56.14 O botão `×`

O cabeçalho reutilizado da sidebar possui:

```html
<button
  type="button"
  id="touch-context-close"
  class="touch-context-close"
  aria-label="Fechar menu de opções">
  ×
</button>
```

No desktop ele fica escondido.

No modo touch:

```css
.touch-context-close {
  display: inline-flex;
}
```

e seu evento chama:

```javascript
closeTouchContextMenu();
```

---

## 56.15 `aria-expanded` e `aria-haspopup`

O JavaScript também atualiza:

```javascript
button.setAttribute('aria-haspopup', 'true');
button.setAttribute(
  'aria-expanded',
  expanded ? 'true' : 'false'
);
```

Esses atributos não existem para mudar a aparência.

Eles ajudam tecnologias assistivas a entender que aquele controle abre um conteúdo adicional e se esse conteúdo está aberto ou fechado.

Isso é uma melhoria de semântica/acessibilidade.

---

## 56.16 O evento `resize`

Existe:

```javascript
window.addEventListener('resize', function () {
  updateTouchMenuOffset();

  if (!isContextNavigationMode()) {
    closeTouchContextMenu();
  }
});
```

Quando a janela muda de tamanho:

1. a posição do menu é recalculada;
2. se a interface deixou de estar no modo contextual, o menu é fechado.

Isso evita um estado estranho como:

```text
menu mobile aberto
      ↓
usuário aumenta a janela
      ↓
desktop aparece
      ↓
menu mobile continua marcado como aberto
```

---

## 56.17 Gerenciar é especial no Admin

Em tablet/celular, a área `Gerenciar` não fica no menu horizontal.

O CSS usa:

```css
#admin-role-state:checked
~ #app-view
.top-header
#label-tab-gerenciar {
  display: none;
}
```

Portanto, quando a conta é Administrador e a interface está no breakpoint touch, a opção horizontal `Gerenciar` desaparece.

Ao mesmo tempo:

```css
#admin-role-state:checked
~ #app-view
.menu-perfil
.menu-admin-manage {
  display: list-item;
}
```

faz `Gerenciar` aparecer no menu da foto do usuário.

Então o Admin vê:

```text
Ver perfil
Editar
Gerenciar
Sair
```

Já o Cliente continua vendo:

```text
Ver perfil
Editar
Sair
```

### Por que isso foi feito?

A área administrativa é maior e possui mais opções.

Mantê-la no menu horizontal de telas menores fazia a navegação ultrapassar o espaço disponível.

Mover `Gerenciar` para o menu da foto resolve isso sem alterar o desktop.

---

## 56.18 O menu da foto usa `<details>`

A estrutura é:

```html
<details class="menu-perfil">
  <summary>
    ...
  </summary>

  <ul>
    <li><a href="#">Ver perfil</a></li>
    <li><label id="menu-edit-profile">Editar</label></li>
    <li class="menu-admin-manage">
      <label for="tab-gerenciar-radio" id="menu-manage">
        Gerenciar
      </label>
    </li>
    <li>
      <label for="auth-state" id="logout-action">
        Sair
      </label>
    </li>
  </ul>
</details>
```

`<details>` possui comportamento nativo de abrir/fechar.

`<summary>` é a parte clicável.

No caso atual, a foto do usuário fica dentro do `summary`.

---

# 57. Responsividade dos conteúdos, grids e modais

Além da navegação, o conteúdo também se reorganiza.

O objetivo não é apenas “diminuir tudo”.

O objetivo é preservar:

- leitura;
- hierarquia;
- áreas de toque;
- cards;
- formulários;
- gráficos;
- tabelas;
- modais.

---

## 57.1 Tablet/compacto: várias grades passam para duas colunas

No modo de até 1200px/touch, várias áreas usam:

```css
grid-template-columns:
  repeat(2, minmax(0, 1fr));
```

Exemplos incluem:

```text
cards do Perfil
KPIs da comunidade
métricas administrativas
Minhas Listas
cards do Catálogo
obras dentro de listas
Em alta
Recomendações
filmografia
conquistas
filtros
denúncias
```

A estrutura:

```css
repeat(2, minmax(0, 1fr))
```

significa:

```text
crie 2 colunas
cada uma pode encolher até 0
e crescer igualmente até 1fr
```

---

## 57.2 Áreas complexas viram uma coluna antes do celular

Algumas áreas são mais difíceis de comprimir.

Por isso passam diretamente para:

```css
grid-template-columns: 1fr;
```

Exemplos:

```text
profile-grid-layout
professional-profile
edit-profile-grid
community-grid-2
community-grid-3
nerd-section-grid
admin-content-grid
```

Isso reduz o risco de conteúdo espremido.

---

## 57.3 Tabelas administrativas viram blocos

Cabeçalhos como:

```css
.account-list-header,
.audit-list-header {
  display: none;
}
```

são escondidos em telas compactas.

As linhas passam a:

```css
.account-row,
.audit-row {
  grid-template-columns: 1fr;
}
```

Em vez de tentar manter uma tabela larga:

```text
Conta | Última atividade | IP | Ações
```

o conteúdo passa a se empilhar verticalmente dentro de cada registro.

Esse padrão funciona melhor em telas estreitas.

---

## 57.4 Filtros da auditoria

No modo intermediário:

```css
.audit-filter-grid {
  grid-template-columns:
    repeat(2, minmax(0, 1fr));
}
```

No celular, a grade passa para uma coluna.

Assim os campos de:

```text
data inicial
data final
usuário
tipo de ação
```

não precisam ficar espremidos.

---

## 57.5 Breakpoint específico do celular

Além do modo touch existe:

```css
@media (max-width: 720px) {
  ...
}
```

Esse breakpoint trata telas realmente estreitas.

A diferença é importante:

```text
modo touch/compacto <= 1200px
        ↓
muda a navegação e vários layouts

celular <= 720px
        ↓
faz uma segunda compactação
```

---

## 57.6 Cabeçalho no celular

No celular:

```css
.top-header {
  height: auto;
  display: flex;
  flex-wrap: wrap;
}
```

`flex-wrap: wrap` permite que os elementos pulem para outra linha quando não houver espaço.

O menu principal recebe:

```css
.top-nav {
  order: 3;
  width: 100%;
}
```

Então ele ocupa uma linha própria.

Ele também pode rolar horizontalmente quando necessário.

---

## 57.7 Grades no celular

Muitas grades recebem:

```css
grid-template-columns: 1fr;
```

Isso significa:

```text
desktop/tablet
┌─────────┐ ┌─────────┐
│ card    │ │ card    │
└─────────┘ └─────────┘

celular
┌───────────────────┐
│ card              │
└───────────────────┘
┌───────────────────┐
│ card              │
└───────────────────┘
```

O conteúdo passa a aproveitar a largura disponível sem ficar ilegível.

---

## 57.8 Botões podem ocupar toda a largura

Alguns botões recebem:

```css
width: 100%;
```

em telas pequenas.

Isso cria alvos de toque maiores.

Exemplos:

```text
Criar nova lista
Compartilhar lista
Voltar para Minhas Listas
ações de autenticação
```

Esse tipo de adaptação é importante porque um botão confortável para mouse pode ser pequeno demais para o dedo.

---

## 57.9 Modais no celular

O código adapta `.css-modal` e `.modal-box`.

A caixa principal passa a usar praticamente toda a largura:

```css
.modal-box {
  width: 100%;
  max-width: none;
}
```

Também existe limite vertical:

```css
max-height: calc(100dvh - 2.3rem);
```

### Por que `dvh`?

`dvh` significa **dynamic viewport height**.

Em navegadores móveis, barras do navegador podem aparecer e desaparecer, alterando a área realmente disponível.

`dvh` tenta acompanhar essa altura dinâmica melhor do que um valor rígido.

---

## 57.10 Rolagem horizontal somente onde faz sentido

Alguns componentes muito densos, como:

```text
heatmaps
tabelas administrativas
menu horizontal superior
```

podem preservar rolagem horizontal.

Isso é diferente de deixar a página inteira vazar para o lado.

A regra geral é:

```text
página principal
→ deve caber na tela

componente naturalmente largo
→ pode possuir sua própria rolagem
```

---

## 57.11 Celulares muito estreitos

Existe ainda:

```css
@media (max-width: 420px) {
  ...
}
```

Esse bloco faz pequenos refinamentos finais, como:

- reduzir padding lateral;
- reduzir padding das abas;
- permitir quebra de títulos muito longos.

Não é uma nova arquitetura de navegação.

É apenas um ajuste fino sobre o comportamento mobile já existente.

---

## 57.12 Resumo dos breakpoints atuais

| Situação | Comportamento principal |
|---|---|
| Tela ampla com mouse | sidebar lateral + menu horizontal |
| Até 1200px | menu contextual em vez da sidebar |
| Dispositivo touch (`hover: none` + `pointer: coarse`) | menu contextual mesmo que a tela seja grande |
| Até 720px | cabeçalho quebra linhas e grids passam majoritariamente para uma coluna |
| Até 420px | ajustes finos de espaçamento e quebra de texto |

> **Importante:** a responsividade real não deve ser interpretada somente por “desktop/tablet/celular”. O código também verifica a capacidade de `hover` e a precisão do ponteiro.

---

## 57.13 Como testar a responsividade

No navegador, abra as ferramentas de desenvolvedor.

Normalmente:

```text
F12
```

ou:

```text
Ctrl + Shift + I
```

Depois ative o modo de dispositivo responsivo.

Uma sequência simples de teste é:

```text
1440px → desktop amplo
900px  → tablet
390px  → celular
```

Em cada tamanho, confira:

### Desktop

- sidebar aparece;
- hover expande a sidebar;
- Gerenciar aparece no menu horizontal para Admin.

### Tablet

- sidebar lateral não ocupa espaço;
- tocar em Perfil/Catálogo/Explorar/Estatísticas abre o menu contextual;
- escolher um item fecha o menu;
- tocar fora fecha o menu;
- grids principais permanecem legíveis.

### Celular

- menu horizontal continua acessível;
- menu contextual ocupa a largura disponível;
- cards ficam em uma coluna quando necessário;
- formulários não vazam;
- modais cabem na tela;
- não existe rolagem horizontal indesejada na página inteira.

### Admin em tablet/celular

- `Gerenciar` não aparece no menu horizontal;
- tocar na foto abre:
  - Ver perfil;
  - Editar;
  - Gerenciar;
  - Sair.

### Cliente em tablet/celular

- tocar na foto abre:
  - Ver perfil;
  - Editar;
  - Sair;
- `Gerenciar` não aparece.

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
| RNF01 Usabilidade e Responsividade | Há estratégia responsiva para desktop, tablet e celular, incluindo navegação contextual em dispositivos touch |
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

# 91. O que continua principalmente em HTML + CSS

Mesmo com a introdução de JavaScript, a maior parte dos componentes visuais continua baseada em HTML + CSS:

```text
abas e estados com radio/checkbox
filtros simples
cards
modais com :target
checkboxes de episódios
animações
grids responsivos
indicadores visuais
estrutura dos submenus
```

Entretanto, dois comportamentos atuais dependem de JavaScript:

```text
1. login demonstrativo e diferenciação Cliente/Admin
2. abertura/fechamento do menu contextual em tablet/celular
```

O CSS continua responsável pela aparência responsiva. O JavaScript apenas coordena o estado do menu contextual, mede a altura do cabeçalho e reage aos eventos de clique e `resize`.

---

# 92. O JavaScript atual e o que ainda exigirá JavaScript futuramente

O protótipo **já possui JavaScript próprio** e ele possui hoje dois grupos principais de responsabilidade.

## 92.1 Login demonstrativo

O JavaScript:

```text
lê o username digitado
identifica Fernando ou adm
configura Cliente/Admin
troca avatar, nome, handle e status
mostra mensagem de login inválido
permite Enter no login
abre Editar Perfil a partir do menu
limpa alguns estados ao sair
```

## 92.2 Navegação responsiva

Em tablet/celular, o JavaScript:

```text
detecta largura e características touch
intercepta o clique nas abas principais
marca explicitamente o radio correspondente
abre o menu contextual
fecha ao tocar novamente
fecha ao escolher uma opção
fecha ao tocar fora
fecha pelo botão ×
mede a altura real do cabeçalho
atualiza a variável CSS --touch-header-height
atualiza aria-expanded
reage ao resize da janela
```

As principais APIs/conceitos utilizados nessa parte são:

| Recurso | Uso |
|---|---|
| `window.innerWidth` | lê a largura atual |
| `window.matchMedia()` | verifica características da mídia/dispositivo |
| `querySelectorAll()` | encontra vários botões/itens |
| `forEach()` | percorre a coleção |
| `addEventListener()` | reage a eventos |
| `preventDefault()` | impede o comportamento padrão do label |
| `stopPropagation()` | impede que o mesmo clique continue subindo |
| `classList.add()` | abre o menu por estado CSS |
| `classList.remove()` | fecha o menu |
| `classList.contains()` | consulta se o menu está aberto |
| `getBoundingClientRect()` | mede o cabeçalho |
| `style.setProperty()` | grava uma variável CSS dinamicamente |
| `setAttribute()` | atualiza atributos ARIA |
| evento `resize` | recalcula o layout após mudança de tamanho |

## 92.3 O que ainda exigirá JavaScript/backend no sistema real

Quando a equipe sair do protótipo visual e começar a implementar o sistema real, JavaScript será útil ou necessário para:

```text
buscar no TMDb
processar resultados da API
criar cards dinamicamente
aplicar busca textual real
combinar filtros avançados
persistir interações através do backend
atualizar estatísticas
manter estados complexos
consumir APIs
enviar formulários
lidar com respostas do backend
```

A autenticação real não deve ser feita somente pelo JavaScript do navegador.

O frontend poderá enviar as credenciais, mas quem deve verificar senha, papel e autorização é o backend.

A ideia continua sendo usar JavaScript quando existe uma necessidade real, e não substituir por JavaScript tudo que HTML e CSS já resolvem de forma simples.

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
+
JavaScript mínimo
        ↓
UI demonstrativa com estados visuais
```

A divisão atual pode ser entendida assim:

```text
HTML
→ estrutura e controles

CSS
→ aparência, layout e grande parte dos estados visuais

JavaScript
→ login demonstrativo, troca de identidade e pequenos controles
```

### Futuro sistema

```text
TMDb / Backend / Banco
        ↓
       dados
        ↓
regras e autenticação reais
        ↓
JavaScript do frontend
        ↓
       HTML
        ↓
       CSS
        ↓
        UI
```

A interface atual continua servindo como base visual para a futura aplicação.

O JavaScript demonstrativo do login não deve ser confundido com a arquitetura final de autenticação.

---

# 94.1. Onde implementar funcionalidades futuras

Esta seção é uma orientação de arquitetura, não uma exigência para a entrega atual. O protótipo continua majoritariamente em HTML + CSS, com JavaScript mínimo para os comportamentos que realmente precisam dele.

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
[ ] Se o JavaScript usa getElementById(), o id realmente existe no HTML?
[ ] Se alterei o login, testei Fernando, adm e um usuário inválido?
[ ] Se alterei permissões visuais, testei Cliente e Administrador?
```

---

# 96. Referência rápida dos principais componentes

| Componente | Classe/ID principal | Função |
|---|---|---|
| Estado geral de login | `#auth-state` | alterna visualmente login/app |
| Estado administrativo | `#admin-role-state` | controla visualmente acesso à área Gerenciar |
| Campo de usuário | `#login-username` | fornece o username para o JavaScript |
| Campo de senha | `#login-password` | campo visual e captura de Enter |
| Botão Entrar | `#login-submit` | dispara `login()` |
| Mensagem de erro | `#login-error` | informa conta demonstrativa inválida |
| JavaScript principal | `<script>` no final do `<body>` | controla login demonstrativo, Cliente/Admin e navegação contextual responsiva |
| Grupo de abas | `name="main-tab"` | controla aba principal |
| Grupo de filtro catálogo | `name="cat-filter"` | controla filtros pessoais |
| Aplicação | `#app-view` | contêiner principal |
| Cabeçalho | `.top-header` | navegação superior |
| Sidebar | `.sidebar-drawer` | menu lateral |
| Perfil | `#view-perfil` | tela de perfil |
| Catálogo | `#view-catalogo` | listas pessoais |
| Explorar | `#view-explorar` | descoberta, recomendações e busca |
| Estatísticas | `#view-estatisticas` | dashboard geral |
| Gerenciar | `#view-gerenciar` | área exclusiva do Admin no protótipo |
| Card | `.media-card` | obra audiovisual |
| Status do card | `data-status` | estado da obra |
| Favorito | `data-fav` | favorito sim/não |
| Formato | `data-format` | tipo de mídia |
| Episódio | `.ep-checkbox-native` | visto/pendente |
| Modal | `.css-modal` | janela sobreposta |
| Responsividade | `@media` | adapta o layout |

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
| Tela de login | `#login-view` |
| Campo de usuário | `#login-username` |
| Campo de senha | `#login-password` |
| Lógica do login | `function login()` |
| Contas demonstrativas | `const accounts` |
| Cliente/Admin | `adminRoleState` |
| Normalização de username | `normalizeUsername` |
| Aplicação da conta | `applyAccount` |
| JavaScript completo | `<script>` próximo ao final do arquivo |
| Abas | `name="main-tab"` |
| Perfil | `#view-perfil` |
| Catálogo | `#view-catalogo` |
| Explorar | `#view-explorar` |
| Estatísticas | `#view-estatisticas` |
| Gerenciar | `#view-gerenciar` |
| Menu lateral | `.sidebar-drawer` |
| Filtros do catálogo | `name="cat-filter"` |
| Obras | `.media-card` |
| Status | `data-status` |
| Favoritos | `data-fav` |
| Formato | `data-format` |
| Episódios | `.ep-checkbox-native` |
| Modal | `.css-modal` / `#modal-*` |
| Responsividade | `@media` |

---

# 98. Observações importantes sobre o estado atual do protótipo

## 98.1 O protótipo agora contém JavaScript

A documentação antiga dizia que o arquivo não possuía JavaScript próprio.

Isso não é mais verdade.

Existe um bloco JavaScript pequeno, localizado no final do `<body>`, usado principalmente para:

- diferenciar `Fernando` e `adm`;
- configurar Cliente/Admin;
- atualizar dados visuais do usuário;
- controlar erro de login;
- aceitar Enter;
- abrir a edição do perfil a partir do menu.

## 98.2 O login ainda é apenas demonstrativo

Mesmo usando JavaScript, não existe autenticação real.

A senha não é validada e as contas estão escritas no próprio código.

## 98.3 Explorar substituiu a antiga estrutura chamada Audiovisual

O protótipo evoluiu e a navegação principal agora utiliza `Explorar`.

Algumas explicações históricas deste guia podem citar a antiga área Audiovisual ao explicar padrões genéricos de cards e filtros. Para localizar o código atual de descoberta, procure:

```text
view-explorar
explore-section
sidebar-explorar
```

## 98.4 O Painel Administrativo já existe

A área administrativa passou a ser representada no protótipo.

Ela só deve aparecer visualmente quando:

```text
admin-role-state = checked
```

## 98.5 Perfil e Estatísticas cresceram

O protótipo atual contém subseções adicionais de Perfil, Estatísticas para Nerds, Amigos, Conquistas, Editar Perfil e áreas analíticas mais amplas.

Portanto, números de linha antigos deste documento podem deixar de corresponder exatamente ao arquivo atual.

A recomendação continua a mesma: procure componentes por `id`, `class`, `name` e textos identificadores, e não apenas por números de linha.

---

# 99. Por que manter a maior parte em HTML + CSS neste estágio

O objetivo desta fase continua sendo mostrar a solução visual.

A introdução de um pequeno JavaScript não muda essa estratégia.

A maior parte da arquitetura continua usando HTML + CSS porque isso traz:

```text
menos complexidade
maior facilidade para estudar a estrutura
interações visuais suficientes para o protótipo
reutilização dos estados :checked e :target
base visual próxima da aplicação futura
```

JavaScript foi utilizado apenas quando trouxe uma vantagem concreta, principalmente no login demonstrativo e na navegação responsiva de tablet/celular.

Isso também serve como um bom exemplo para a equipe:

> não é necessário escolher entre "tudo em CSS" e "tudo em JavaScript".

Cada tecnologia pode cuidar da responsabilidade para a qual é mais adequada.

---

# 100. Resumo final da arquitetura

O PlotTwist atual pode ser entendido como uma interface predominantemente declarativa, com HTML + CSS, complementada por JavaScript mínimo.

A lógica visual principal ainda segue:

```text
INPUT
  ↓
estado (:checked)
  ↓
seletores CSS
  ↓
componentes visuais
```

No login, existe uma etapa anterior:

```text
campo de usuário
      ↓
JavaScript lê o valor
      ↓
identifica Fernando/adm
      ↓
altera checked e dados visuais
      ↓
CSS reage aos estados
```

Os principais mecanismos são:

```text
radio
→ abas e filtros

checkbox
→ estados visuais, incluindo login e papel de Admin

label
→ vários controles associados aos inputs

:checked
→ estado visual

~
→ ligação entre os inputs e o conteúdo posterior

:target
→ abertura de diversos modais

data-*
→ informação utilizada por filtros e cards

CSS Grid / Flexbox
→ layout

@media
→ responsividade

JavaScript
→ leitura do username, seleção da conta,
  atualização do perfil e pequenos controles
```

A ideia para futuras extensões é preservar essa separação de responsabilidades.

Não coloque JavaScript em um componente apenas porque ele existe.

Use JavaScript quando for necessário ler dados, executar lógica ou reagir a eventos que HTML/CSS sozinhos não representam adequadamente.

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

"Entender o login"
→ seções 12, 13, 16 e 16.1

"Entender o JavaScript"
→ seção 16.1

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
