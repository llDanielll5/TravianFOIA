# Chronicles War no servidor local

O ambiente Windows carrega o motor de `main_script` para requisições web, instalação e processamento de eventos. O painel FOIA grava o agendamento em `foia_world`. O worker arquiva as tabelas da rodada anterior e instala o novo mapa. A configuração de modo acompanha o agendamento e é restaurada junto com nome e velocidade se o instalador falhar.

## Estado do protótipo

| GDD | Estado |
| --- | --- |
| CW-001 | Fluxos locais de configuração, instalação, nascimento, proteção e dados da tribo auditados. |
| CW-002 | Preset experimental no painel, modo persistido, novos mapas 71 × 71, distância de marcha sem travessia pelas bordas e nascimento por quadrante fora do centro. O mapa usa o identificador da rodada como semente. A navegação do cliente nas bordas ainda precisa de revisão. |
| CW-003 | Proteção básica de 7.200 segundos sem extensão gratuita. Novos cadastros recebem até 2.300 de cada recurso e 10 a 15 tropas básicas, conforme a tribo. Os mapas 71 × 71 têm pelo menos 15% de oásis por quadrante fora do centro. Saque durante a proteção e bloqueio de ataque a outro jogador protegido foram verificados. Faltam espionagem, reforços, expiração e repetição concorrente da ativação. |
| CW-004 | Seleção dos Natarianos disponível nas rodadas Chronicles War. Perfil experimental com artes, custo, tempo e requisitos de pesquisa e treino. Cadastro, aldeia, treino inicial e retorno de tropas do jogador validados. Faltam testes completos de economia, herói, relatórios, conquista e combate. |
| CW-005 | Alianças limitadas a três integrantes, com criação e entrada configuráveis no painel e novos pactos entre alianças bloqueados. Pendentes as quatro torres, a aldeia do Domínio com artefato, o registro e ranking de PvP e o encerramento da temporada. A instalação mantém a aldeia-base do NPC no centro. |
| CW-006 | O portal identifica rodadas do modo como experimentais. Pendentes legenda, placar, integração de combate, concorrência e playtest. |

O botão de gerar rodada substitui a rodada ativa na instância em que for usado. A validação do protótipo deve ocorrer em uma instância descartável.

## Primeira unidade de cada tribo

Valores do cadastro de tropas e do cálculo `Formulas::uTrainingCost()` no motor local. A velocidade de tabela está em células por hora antes do multiplicador de marcha. Os totais somam os quatro recursos.

| Tribo | Custo cadastrado | Custo calculado | Ataque | Velocidade | Consumo |
| --- | ---: | ---: | ---: | ---: | ---: |
| Romanos | 400 | 400 | 40 | 6 | 1 |
| Teutões | 250 | 250 | 40 | 7 | 1 |
| Gauleses | 315 | 315 | 15 | 7 | 1 |
| Natars | 0 | 400 | 20 | 6 | 1 |
| Egípcios | 150 | 150 | 10 | 7 | 1 |
| Hunos | 290 | 290 | 35 | 6 | 1 |

A fórmula legada remapeia os custos Natarianos para os romanos. A tabela acima registra esse comportamento para NPCs.

## Carga de saque natariana

Este é o balanceamento para jogadores do modo. Os custos somam os quatro recursos e os tempos são os valores-base do motor a 1×, antes dos bônus. As referências foram extraídas das tabelas locais.

| Unidade | Custo | Tempo-base | Carga | Referência no motor |
| --- | ---: | ---: | ---: | --- |
| Picador | 340 | 1.400 s | 35 | Falange, 315 recursos e carga 35. Lanceiro teutão, 340 e carga 40. |
| Guerreiro Espinhoso | 520 | 1.800 s | 45 | Espadachim gaulês, 535 e carga 45. |
| Guarda | 770 | 2.500 s | 30 | Imperiano, 600 e carga 50. O Guarda tem defesa mais alta e menor aptidão para saque. |
| Aves de Rapina | 360 | 1.500 s | 0 | Espiões das outras tribos têm carga zero. |
| Cavaleiro do Machado | 1.600 | 3.600 s | 80 | Cavaleiro Teutão, 1.525, 2.960 s e carga 80. O Natariano marcha a 14 contra 9 na tabela-base. |
| Cavaleiro Natariano | 2.220 | 4.200 s | 70 | Equites Caesaris, 2.170 e carga 70. |
| Elefante de Guerra | 2.700 | 5.200 s | 0 | O motor usa seu slot para atuar como aríete. |
| Balista | 2.900 | 8.500 s | 0 | Catapultas têm carga zero. |
| Imperador | 130.000 | 80.000 s | 0 | Senadores e chefes têm carga zero. |
| Colonizador | 23.900 | 25.000 s | 3.000 | Os colonizadores das cinco tribos de referência carregam 3.000. |

Para compensar a velocidade e a defesa do Cavaleiro do Machado, seu custo passou de 1.500 para 1.600 recursos e o tempo-base passou de 3.400 para 3.600 segundos. Os números são valores iniciais de playtest. O manual para jogadores e a ficha de treino usam a carga aplicada pelo combate.

## Perfil de treino natariano

A proposta de balanceamento das dez unidades está em `Game/ChroniclesNatarUnits.php`, identificada pelos IDs 41 a 50 do motor. Cobrança, quantidade máxima treinável e prévia de duração no edifício consultam o custo e o tempo do perfil quando o contexto é um jogador do Chronicles War.

O tempo parte da coluna 1× e passa pela fórmula do edifício. No preset, treinamento usa 10× e deslocamento usa 3×. No nível 1, antes de outros modificadores, o Lanceiro leva 2m20s, o Cavaleiro Natariano 7m, o Imperador 2h13m20s e o Colonizador 41m40s. A coluna 3× da proposta serve para comparar um mundo cujo treinamento esteja a 3×.

A defesa de cavalaria 10 das Aves de Rapina e o consumo 4 do Imperador foram registrados no perfil para balanceamento. O combate e o cálculo de consumo ainda usam os dados existentes, com defesa de cavalaria 0 e consumo 1 nesses dois casos. A tribo está disponível para os cadastros do modo experimental, e esses valores ainda precisam de validação em combate e consumo.

### Requisitos experimentais

| Unidade | Edifício e nível | Academia |
| --- | --- | --- |
| Lanceiro | Quartel 1 | Livre |
| Guerreiro Espinhoso | Quartel 3 | 2 |
| Guarda | Quartel 8 | 7 |
| Aves de Rapina | Quartel 3 | 4 |
| Cavaleiro do Machado | Estábulo 5 | 5 |
| Cavaleiro Natariano | Estábulo 10 | 10 |
| Elefante de Guerra | Estábulo 15 | 15 |
| Balista | Oficina 10 | 12 |
| Imperador | Edifício de expansão 15 | 20 |
| Colonizador | Edifício de expansão 10 | Livre |

As unidades com requisito de Academia exigem a pesquisa concluída. Imperador e Colonizador seguem sujeitos aos espaços de expansão da aldeia. Para o Imperador, o nível 15 também precisa oferecer um espaço disponível pelas regras do edifício. Os níveis são uma hipótese inicial de playtest. O Elefante é treinado no Estábulo, porém o motor ainda trata o slot 7 como aríete na resolução de ataques a muralhas. Esse comportamento e os efeitos de equipamento sobre o tempo do Elefante exigem validação específica.

As dez artes fornecidas foram associadas aos IDs das unidades. Os edifícios mostram a arte e o requisito pendente nas fichas bloqueadas. O worker local do Chronicles War consulta pesquisas e treinos vencidos e chama os processadores do motor.

## Edifícios natarianos

Foram importados os 301 arquivos de runtime do Natarian Buildings Pack v1. Os PNGs e GIFs preservam os bytes do manifesto. Masters, catálogos de revisão e anéis completos de calibração ficaram no pacote original. O resolvedor usa os assets para a tribo 5 em Crônicas de Guerra, com GIDs, regras de construção e filas existentes.

- Os campos g1 a g4 e o Ponto de Reunião Militar (g16) usam a aparência padrão em todas as interfaces. Os demais edifícios natarianos usam os sprites individuais, com links próprios e acesso ao slot 99 para o monumento. Catálogo, construção, melhorias, manual e missões usam as variantes de ilustração, arte grande ou ícone adequadas à interface.
- A muralha preserva o GID 31 e o cálculo de combate existente. A camada Top fica atrás dos edifícios e Bottom à frente, com a mesma origem e escala. Os arquivos urbanos e de vigia estão disponíveis no pacote integrado. O motor atual não expõe um estado urbano ou de vigia para selecioná-los.
- Os seis estágios do monumento mantêm as faixas 0–19, 20–39, 40–59, 60–79, 80–89 e 90–100. Todos medem 299 × 440 e terminam na linha 412 na inspeção do alfa. As três variantes da muralha têm camadas complementares. A base mede 794 × 540 e as duas urbanas medem 802 × 602.
- Todos os 51 nomes de referência do manifesto estão presentes. O pacote não fornece g12 nem terrenos de aldeia. G46, casa de chá e vigias continuam associados às funcionalidades disponíveis no motor. A torre de controle foi reservada em `g/chroniclesWar` para os objetivos do modo.

Foi inspecionada a perspectiva dos sprites do mapa em catálogo local. Uma rodada descartável confirmou por HTTP os quatro campos, as duas camadas da muralha, as seis fases do monumento, o Quartel, a Academia e as fichas do manual. A tentativa de captura no Edge em modo headless terminou sem gerar arquivo, então o encaixe visual em navegador ainda precisa ser conferido.

### Recrutamento, pesquisa e Ferreiro

O Quartel e os demais edifícios de recrutamento exibem apenas as unidades liberadas. A Academia mostra as tropas a pesquisar. A carga de saque aparece na ficha da unidade. O retrato da ficha usa a ilustração inteira e o retrato de treino usa um enquadramento menos fechado.

A Academia já usava a fórmula comum com os custos natarianos. O Ferreiro passou a usar a mesma base natariana na ficha e na execução da melhoria. Na comparação a 10×, o Guerreiro Espinhoso custa 3.780 recursos e 39 min para pesquisar, ante 3.380 e 38 min 50 s do Pretoriano. O Guarda custa 5.300 e 42 min 30 s, ante 4.260 e 39 min 35 s do Imperiano. Os requisitos existentes continuam a escalonar as unidades mais fortes.

## Evidência de testes

- PHP 7.4 com GD executou `local/test-chronicles.php` para três sementes. Todos os mapas geraram 5.041 coordenadas distintas de −35 a +35, alcançaram a densidade mínima de oásis nos quatro quadrantes e repetiram o terreno com a mesma semente. O teste cobre a distância entre bordas e a fórmula de proteção.
- `local/test-chronicles.php CLASSIC` verificou a distância circular clássica.
- MySQL descartável, com Redis e PHP locais, instalou um mapa clássico com 10.201 células. O worker processou um agendamento War, arquivou 90 tabelas da rodada de teste anterior e instalou 2.025 células distintas. A configuração carregada reportou velocidade 10 e deslocamento 3.
- Quatro cadastros via HTTP criaram aldeias em (12, 11), (−12, 5), (5, −12) e (−7, −12). O banco reportou 7.200 segundos de proteção em cada conta. Os cadastros foram feitos em sequência. O teste de entrada concorrente ainda está pendente.
- O teste de fórmulas verifica custos das dez unidades, multiplicador de edifício grande, tempo de treino a 1×, 3× e 10× e o comportamento legado de NPCs e do mundo clássico.
- Os testes locais verificam a presença das dez imagens, a ligação entre unidade e edifício, a correspondência dos requisitos entre Academia e treinamento e o bloqueio abaixo do nível mínimo.
- Uma rodada descartável confirmou por HTTP a seleção de Natarianos e a criação da aldeia com 7.200 segundos de proteção. Com Quartel nível 1, o Lanceiro foi enfileirado e entregue pelo worker, enquanto o Guerreiro Espinhoso continuou bloqueado. Uma marcha simulada de retorno devolveu a unidade do jogador e preservou o tratamento das tropas do NPC.
- O reset pelo painel de uma rodada descartável 71 × 71 terminou com 5.041 células e 755 oásis. A rodada ativa manteve seu identificador e tamanho.
- Em uma partida descartável, quatro cadastros receberam o pacote inicial. Um ataque a jogador protegido foi barrado, enquanto o saque a um oásis foi enviado sem revogar a proteção. Com os horários da marcha adiantados no banco de teste, o worker resolveu o combate, debitou o estoque e creditou 300 recursos no retorno.
- Com dois membros na aliança, dois processos tentaram aceitar convites simultaneamente. Um foi admitido, o outro recebeu a resposta de aliança cheia, e o total ficou em três membros.
