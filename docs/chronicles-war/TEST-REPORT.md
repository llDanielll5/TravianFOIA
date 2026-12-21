# Relatório de testes — CW-001

## Execução

Auditoria estática concluída em 20/12/2026.

## Comandos verificáveis

- `git status --short`
- Busca por criação de mundos, proteção, mapa, combate, NPC e artefatos.
- Revisão de schemas, workers e controladores.

## Evidências

- Repositório PHP/MySQL identificado.
- `gameServers`, `T4.4.sql`, `InstallNewServerCtrl`, `RegisterModel`, `NatarsModel`, `ArtefactsModel`, `AllianceModel` e `Launcher` confirmados.
- Topologia circular confirmada em `Formulas::delta()` e `coordinateFixer()`.
- Proteção atual global confirmada em `config.php`.
- Aceite de aliança confirmado em `AllianceModel::acceptInvite()`.
- Nenhuma implementação de testes unitários do projeto encontrada.

## Resultado

CW-001 concluída como auditoria. Nenhuma alteração de código ou banco foi realizada.

## Cobertura pendente

Os AC-01 a AC-38 ainda não foram executados.

## Validação adicional — navegação da página inicial

- Rota `/chronicles/` renderizada em ambiente local.
- Links de “Início” e da marca renderizam como `/chronicles/home`.
- A rota `/` continua disponível e redireciona para a home do mundo principal.
