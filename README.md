# PlotTwist — Plataforma de Catálogo Audiovisual e Listas Sociais

Aplicação web desenvolvida em PHP e MariaDB/MySQL como continuação do minimundo da AV1, implementando persistência de dados, operações completas de cadastro, consulta, edição e exclusão (CRUD), autenticação de usuários, gerenciamento de catálogo pessoal de filmes e séries, listas compartilháveis e moderação administrativa.

---

## Identificação do Grupo

| Nome Completo | Matrícula |


| Daniele Aguiar de Aquino | 26104708360040 |

| Ana Beatriz Vieira Marques Teodoro Costa | 26104708360013 |

| Marcus Vinicius Simões Bordignon | 26104708360016 |

| Tiago Luiz da Silva Perri | 26104708360026 |

---

## Tecnologias Utilizadas

* **Servidor e lógica de negócio:** PHP 8+ (com PDO para acesso seguro ao banco de dados)
* **Interface:** HTML5, CSS3 e JavaScript
* **Banco de Dados:** MariaDB / MySQL (InnoDB, codificação `utf8mb4`)
* **Integração externa:** API do TMDB para consulta de metadados de filmes e séries

---

## Funcionalidades Implementadas (CRUD)

O sistema contempla operações completas de criação, leitura, atualização e remoção em múltiplos módulos:

* **Contas e Perfis de Usuários:** cadastro com validação de senha forte e CPF, autenticação por sessão, visualização de perfil público, edição de dados pessoais/avatar e exclusão de conta.
* **Catálogo Pessoal:** inclusão de filmes e séries com situação de visualização (`assistindo`, `assistido`, `pretendo`, `reassistido`, `abandonado`), listagem filtrada, atualização de nota/opinião/aviso de spoiler e remoção de obras.
* **Controle de Episódios:** marcação e remoção de episódios assistidos por temporada.
* **Listas Personalizadas:** criação de listas temáticas, visualização, inclusão e remoção de itens, compartilhamento por código único e exclusão de listas.
* **Recursos Sociais e Moderação:** solicitações de amizade, denúncias de perfis ou avaliações, conquistas desbloqueáveis e painel administrativo com registros de auditoria.

---

## Estrutura de Arquivos

```text
plottwist/
├── api.php              # Controlador principal da API (rotas e regras de negócio)
├── config.php           # Configurações de conexão com o banco e chaves da aplicação
├── db.php               # Inicialização da conexão PDO e criação do administrador padrão
├── helpers.php          # Funções auxiliares (validação de CPF, senha, auditoria e filtros)
├── tmdb_mirror.php      # Integração e espelhamento de sessão com o TMDB
├── plottwist.sql        # Script SQL para criação completa do banco e das 11 tabelas
├── index.html           # Interface principal da aplicação
└── README.md            # Documentação do projeto
