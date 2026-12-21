# CW-001 — Auditoria técnica

## Escopo

Auditoria realizada sobre o repositório em 20/12/2026 para preparar o modo Chronicles War. A fonte funcional oficial continua o GDD em `docs/Chronicles-War-GDD-v1.1.md`.

## Arquitetura existente

- Aplicação principal em PHP procedural/POO, com banco MySQL/MariaDB por mundo.
- Entradas principais: `main_script/include/` e duplicação de desenvolvimento em `main_script_dev/include/`.
- Banco global: tabela `gameServers` em `main.sql`, responsável pelo catálogo e pela localização/configuração dos mundos.
- Banco por mundo: schema em `main_script/include/schema/T4.4.sql`, com tabelas de usuários, aldeias, unidades, movimentos, alianças, artefatos e rankings.
- Instalação administrativa: `main_script/include/admin/include/Controllers/InstallNewServerCtrl.php`.
- Worker global: `TaskWorker/runTasks.php` processa fila `taskQueue` em ciclos de 5 segundos.
- Engine de jogo por mundo: `Core/Automation` e `Core/Jobs/Launcher` executam trabalhos periódicos.
- Interface: controllers em `Controller/`, modelos em `Model/`, templates em `resources/Templates/`.
- Persistência local também possui scripts auxiliares em `local/`, mas o fluxo principal de mundos permanece no painel administrativo e no worker.

## Funcionalidades reutilizáveis

### Mundos e criação
- `InstallNewServerCtrl` valida dados, cria tarefas de instalação e mantém uma linha em `gameServers`.
- O modo tradicional já possui velocidade, duração, proteção, seed indireta e tamanho de mapa como parâmetros por instalação.
- `TaskWorker` oferece instalação, início, reinício, parada e desinstalação por fila.
- Configuração por mundo é carregada em `main_script/include/config.php`.
- O mapa usa `MAP_SIZE` definido por `config->dynamic->map_size`; `Formulas::xy2kid` converte coordenadas, mas `delta()` implementa topologia circular.

### Registro e participação
- `RegisterModel::addUser()` cria usuário e proteção em `users`.
- `RegisterModel::_createVillage()` cria aldeias e ocupa posições em `available_villages`.
- O cadastro possui lista de tribos elegíveis em `race`; o sistema já diferencia raças 1, 2, 3, 5, 6 e 7 em código.

### Proteção
- `users.protection` é persistida no backend.
- `RegisterModel::addUser()` usa `Formulas::getProtectionBasicTime()` para definir o vencimento.
- `Formulas::getTotalProtectionTime()` ainda pode ampliar proteção conforme tempo da temporada e não é, por si só, adequada ao GDD de 7.200 segundos fixos.
- O valor global atual é 3 horas (`config.php`) e há regras administrativas para períodos maiores.

### Combate e movimentos
- `MovementsModel`, `BattleModel`, `BattleNew`, `BattleSetter` e os processadores em `Movements/` tratam ordens e resolução.
- `movement` é persistido no banco por mundo e processado por jobs.
- Reforços, retornos, ataque normal, raid e espionagem possuem tipos específicos.
- Pontuação existente é baseada em `total_attack_points` e `total_defense_points`, mas não representa o ledger completo exigido pelo GDD.

### NPCs, aldeias neutras e artefatos
- `NatarsModel` cria aldeias natarianas e faz ciclos de expansão/atividade NPC.
- `AddNatarsFarmCtrl` permite criar fazendas NPC em posições do mapa.
- `ArtefactsModel` já suporta artefatos, transferência por conquista, ativação, `artefacts` e `artlog`.
- Esses sistemas são reutilizáveis para objetivos, mas precisam de adaptação para impedir sua interpretação global como bônus ou tribo jogável.

### Alianças e rankings
- `AllianceModel` persiste membros em `users.aid`, convites em `ali_invite` e estatísticas em `alidata`/`allimedal`.
- `acceptInvite()` aplica o limite configurado, mas não confirma por si só um teto absoluto de 3 para Chronicles War.
- Rankings existentes são separados por ataque e defesa e aliados não têm score individual completo.

## Funcionalidades a adaptar

1. Banco global `gameServers`: adicionar/persistir modo e chave de configuração sem alterar servidores tradicionais.
2. Formulário administrativo: adicionar preset, mapa 45×45 e validações restritas.
3. `MAP_SIZE`: adicionar conversão explícita para mapa limitado e preservar topologia tradicional.
4. Proteção: criar duração fixa real de 7.200 segundos por participação em Chronicles War, independente da velocidade.
5. Registro: impedir pacote inicial/proteção duplicados e garantir concessão exatamente uma vez.
6. Natarianos: separar identidade de tribo `race=5` do papel de entidade controlada por NPC.
7. Artefatos existentes: criar um único objetivo exclusivo no modo, sem herdar efeitos globais antigos.
8. Alianças: validar atomicamente máximo de 3 em aceites, convites e recálculos.
9. Combate: interceptar autorização no envio e na resolução, usando estado por mundo.
10. Rankings: adicionar score geral individual, conquistas, destruição e domínio sem substituir os rankings tradicionais.

## Funcionalidades a implementar

- Configuração versionada por mundo, com JSON persistido no banco ou tabela equivalente dedicada.
- Gerador determinístico e transacional de mapa/objetivos.
- Centro reservado, 4 torres e aldeia central com 1 artefato.
- Farm neutro em 24–40 posições, com estoque e regeneração.
- Ledger idempotente de score.
- Históricos de titularidade de torre/artefato e conquistas elegíveis.
- Workers de pontuação por combate, torre e encerramento.
- Mapa/contadores protegidos por servidor e interface de ranking.
- Histórico independente de temporadas.
- Testes automatizados para os 38 AC.

## Arquivos e módulos envolvidos

- Criação: `main_script/include/admin/include/Controllers/InstallNewServerCtrl.php`
- Configuração: `main_script/include/config.php`, `main_script/include/config/config.official.php`, `main_script/include/bootstrap.php`
- Registro/mapa: `main_script/include/Model/RegisterModel.php`, `Game/Formulas.php`, `Model/KarteModel.php`
- Proteção: `RegisterModel.php`, `Formulas.php`, `Core/Session.php`
- Combate: `Model/MovementsModel.php`, `Model/BattleModel.php`, `Model/BattleNew.php`, `Core/Automation.php`
- NPC/farm: `Model/NatarsModel.php`, `Core/AI.php`, admin `AddNatarsFarmCtrl.php`
- Artefato: `Model/ArtefactsModel.php`, tabela `artefacts`/`artlog`
- Alianças: `Model/AllianceModel.php`, `Controller/AllianceCtrl.php`
- Rankings: `Model/StatisticsModel.php`, `Controller/StatistikenCtrl.php`, `Controller/WinnerCtrl.php`
- Jobs: `Core/Jobs/Launcher.php`, `Core/Automation.php`
- Worker global: `TaskWorker/runTasks.php`, `TaskWorker/include/Core/ServerManager.php`
- Schema: `main.sql`, `main_script/include/schema/T4.4.sql`

## Tribo natariana jogável

Estado atual: **não comprovada como tribo jogável segura**.

Evidências:
- `race=5` aparece no cadastro e em normalizações de combate (`Formulas.php` transforma Natars para Romanos em cálculo de custo).
- `NatarsModel` e `AI.php` usam identidade NPC da raça 5 para aldeias e comportamento automático.
- Há `race=5` em aldeias existentes (`createNewNatarVillage`), mas isso não separa explicitamente PLAYER de NPC.
- `RegisterModel::addUser()` adiciona apenas raças 1, 2, 3, 6 e 7 ao summary e não habilita race 5.
- Não há matriz verificada de registro, criação de aldeia, economia, pesquisa, unidades, marchas e interface para um humano com race 5.

Decisão: manter a tribo natariana jogável indisponível até CW-004 concluir a matriz; NPCs natarianos podem continuar operando separadamente. Não expor a opção no preset enquanto a lacuna existir.

## Dependências técnicas

- PHP compatível com mysqli.
- MySQL/MariaDB com transações InnoDB.
- Worker `pcntl` e fila global.
- Configuração por world em PHP.
- Separação de dados por banco/configuração por mundo.
- Nenhum framework de testes do projeto encontrado; validar com scripts PHP próprios, PHPUnit apenas se instalado, e cenários manuais.

## Riscos de regressão

- Alterar `MAP_SIZE` afeta conversões, limites e distância globalmente.
- Alterar `delta()` pode quebrar mundos tradicionais circulares.
- Alterar `protection_time` global afeta todas as partidas.
- Reutilizar `artefacts` sem tipos separados pode conceder efeitos externos.
- Reutilizar `NatarsModel::handleNatarExpansion()` pode criar jogadores/NPCs fora da reserva central.
- Interceptar movimento sem validar a chegada permite pontuação duplicada ou rejeições incorretas.
- Migrações em `T4.4.sql` usam nomes fixos e recriam tabelas; não podem substituir dados existentes.
- Execução duplicada do worker exige ledger único por evento.
- O limite de 3 precisa ser aplicado na aceitação, não apenas na UI.

## Estratégia de testes

- Testes pequenos em ambiente local antes de mudanças no schema global.
- Criação de mundo em transação/instalação simulada.
- Testes unitários de coordenadas, seed e configuração.
- Testes de integração em banco isolado para ledger, score e proteção.
- Testes de reexecução de worker e concorrência de aceite/conquista.
- Cenários manuais entre 8–24 contas para marchas, reforços e objetivos.
- Execução dos 38 AC documentados no GDD.
- Comparar fluxos tradicionais antes e depois de cada tarefa.
