# Plano de implementação Chronicles War

## Princípio

Implementação incremental, reversível e isolada por mundo. Nenhum comportamento global será alterado silenciosamente.

## Dependências

```text
CW-001 Auditoria
  ├── CW-002 Preset, modo e mapa
  ├── CW-003 Proteção, pacote e farm
  ├── CW-004 Validação da tribo natariana
  └── CW-005 Guerra total, ledger e objetivos
       └── CW-006 Interface e relatório de QA
```

CW-004 bloqueia apenas a exposição da tribo jogável. CW-002 pode avançar antes de CW-004 sem ativar essa opção.

## CW-002 — Preset e criação

- Acrescentar enum/versionamento `CHRONICLES_WAR` no catálogo global.
- Persistir configuração separada por mundo sem alterar `gameServers` existentes.
- Adicionar modo ao formulário administrativo e preencher defaults validados.
- Restringir mapa a 45×45 no modo, com coordenadas -22 a +22.
- Identificar topologia limitada e evitar wrap nas funções novas de mapa.
- Gerar objetos por seed/worker com transação e chave única.
- Não ativar migração destrutiva em mundo existente.

Aceitação inicial: AC-01 a AC-05 e AC-36.

## CW-003 — Proteção e farm

- Mapear proteção fixa por `users.signupTime/protection` em 7.200 segundos reais.
- Validar ataque/espionagem no envio e na chegada.
- Criar pacote inicial uma vez por participação.
- Criar fazendas neutras e estoque real.
- Ajustar multiplicadores independentemente: produção/construção/pesquisa/treino 10x e movimento 3x.

Aceitação inicial: AC-06 a AC-10.

## CW-004 — Tribo jogável

- Criar matriz de registro, vila, economia, edifícios, unidades, pesquisa, marcha, combate e rendering.
- Separar `race` de controlador do usuário (`PLAYER/NPC`).
- Confirmar dados de unidades e custo existentes; não importar dados externos.
- Se houver lacuna, manter a opção desabilitada no preset.

Aceitação: AC-11 e AC-12.

## CW-005 — Guerra total

- Criar ledger por mundo com chave única de evento.
- Resolver perdas efetivas em combate e atribuir pontuação ofensiva/defensiva.
- Implementar conquista/destruição elegíveis.
- Criar posse temporal de torres e artefato.
- Implementar bônus de 20% somente no instante autorizado do evento.
- Limitar alianças a três com validação transacional.
- Congelar score e publicar temporada.

Aceitação: AC-13 a AC-37.

## CW-006 — Interface e QA

- Exibir preset e dados da temporada.
- Exibir proteção, objetivos e portador do artefato.
- Exibir ranking individual e históricos.
- Registrar relatório manual e automatizado dos 38 AC.
- Remover qualquer acesso público ao modo Crônicas do Herói.

Aceitação: AC-38 e regressões completas.

## Migração

Adicionar somente tabelas/colunas opcionalmente nulas ou com defaults compatíveis. Nunca recriar `T4.4.sql` sobre um mundo existente. Cada migração será versionada por mundo e registrada no CHANGELOG.

## Bloqueios conhecidos

- Topologia circular atual pode precisar de adaptação limitada.
- Não há suporte comprovado para tribo natariana jogável.
- Não há testes próprios no repositório.
- Contribuição defensiva por múltiplos reforços requer rastreamento efetivo da engine.
