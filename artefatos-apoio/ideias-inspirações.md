# Mural de Ideias e Inspirações
Para evitar a dispersão de insights visuais, referências e debates conceituais realizados em canais outros de comunicação, a equipe institui o repositório do Git como o "Mural de Ideias e Inspirações" do PlotTwist. Todo o material de referência (prints do Figma, conceitos de design, rascunhos de lógica de negócio e debates abertos) será centralizado nesta pasta, garantindo rastreabilidade contínua, histórico de colaboração democrática e alinhamento contínuo entre os membros antes da codificação.

- **Alguns prints do Figma IA:**
![Esboço da tela de perfil](https://github.com/user-attachments/assets/2640ab12-f99c-49fd-b4b7-7119856e740d) <img width="993" height="254" alt="captura de tela_7-9-2026_21431_www figma com" src="https://github.com/user-attachments/assets/61edaa6c-9e8e-4c91-978b-f520a347f170" />

# 🎨 Diretrizes de UI/UX, Psicologia das Cores e Identidade Visual - PlotTwist

## 1. O Conceito Base e o Contexto de Uso
Nosso foco principal é uma experiência imersiva de "sala de cinema" no escuro. Como o **Dark Mode (`#121212`)** é o nosso padrão absoluto, a seleção cromática não é apenas estética: ela precisa gerenciar a fadiga ocular em sessões longas de navegação, direcionar o foco do usuário para os pôsteres das obras e transmitir a essência de narrativa e mistério do nome "PlotTwist".

## 2. Psicologia e Teoria das Cores Aplicadas

* **Background Principal (`#121212`)**

  * ![Background Principal](https://img.shields.io/badge/Background-%23121212-121212?style=for-the-badge)
  * *Psicologia:* O preto absoluto (`#000000`) gera um contraste agressivo e estafante com fontes claras em telas OLED. O cinza ultra-profundo (`#121212`) simula a amtmosfera aconchegante de uma sala de cinema apagada, dando o destaque máximo para as capas e imagens coloridas dos filmes e séries.

* **A Identidade Central (`#620C8D`)**

  * ![Cor Principal](https://img.shields.io/badge/Cor-%23620C8D-620C8D?style=for-the-badge)
  * *Psicologia do Roxo:* O roxo e o índigo estão profundamente associados ao **mistério, à imaginação, à psicologia profunda e à sofisticação**. O tom `#620C8D` traz sobriedade e peso institucional para blocos estruturais.
  * *Aplicação:* Utilizada na logo, ícones principais e elementos-chave da marca. 
  * *O Desafio do Contraste:* Na teoria das cores, tons de roxo profundos tendem a perder legibilidade e "sumir" quando aplicados diretamente sobre fundos muito escuros (como o `#121212`), gerando barreiras de acessibilidade (WCAG).

* **A Solução UI/UX:**
  * Para manter a identidade limpa e **evitar o uso de cores análogas espalhadas pela interface**, resolvemos a limitação técnica através de **técnicas estruturais de UI** em vez de trocar o tom. 
  * Quando o `#620C8D` precisar ser aplicado em botões ou elementos interativos sobre o fundo escuro, utilizamos recursos como:
    * **Elevação de Superfície:** O elemento ganha um bloco de fundo com um cinza intermediário (`#1E1E24`) que eleva o contraste e faz a cor saltar.

    * ![Superfície](https://img.shields.io/badge/Cards-%231E1E24-1E1E24?style=for-the-badge)
    * **Contorno de Luz (Glow/Stroke):** Aplicação de uma linha sutil ou brilho controlado ao redor da cor principal para destacá-la da escuridão sem perder a pureza do tom.

  * *Ferramenta de Apoio:* [Coolors Tailwind 620c8d](https://coolors.co/tailwind/620c8d) — Simula combinações e harmonias a partir da cor escolhida, além de oferecer ótimas referências para paletas de suporte (recomendo dar uma olhada).

* **Tipografia e Contraste Neutro (`#F3F4F6` e `#9CA3AF`)**
  * ![Texto Principal](https://img.shields.io/badge/Texto_Principal-%23F3F4F6-F3F4F6?style=for-the-badge&labelColor=121212&color=F3F4F6)
  * ![Texto Secundário](https://img.shields.io/badge/Texto_Secundário-%239CA3AF-9CA3AF?style=for-the-badge)
  * *Psicologia:* O uso de cinza-gelo suave em vez do branco puro evita o efeito "ofuscamento" em ambientes com pouca luz. A hierarquia separa títulos de alto impacto de metadados secundários (como tempo de duração e anos de lançamento), mantendo o fluxo de leitura limpo e dinâmico.

## 3. Paleta da Interface (Dark Mode)
* **Background Principal (`#121212`):** O cinza ultra-profundo que simula a atmosfera de uma sala de cinema apagada.
* **Superfícies e Elevação (`#1E1E24`):** Blocos estruturais de suporte para garantir o contraste seguro de elementos interativos e destacar a marca.
* **Textos Principais (`#F3F4F6`):** Cinza-gelo de alta legibilidade para títulos e conteúdos centrais.
* **Textos Secundários (`#9CA3AF`):** Para metadados, anos de lançamento e durações de filmes/séries.
