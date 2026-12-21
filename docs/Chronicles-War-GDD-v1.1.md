# Chronicles War — GDD e especificação técnica v1.1 — Guerra Total

**Projeto:** Travian FOIA  
**Tipo:** modo de guerra original para o servidor privado existente  
**Público:** jogadores convidados e amigos (solo ou alianças táticas de até 3)  
**Destino:** documento de implementação para GitHub Copilot  
**Status:** revisão de gameplay aprovada em conceito; parâmetros numéricos propostos para playtest

---

## 1. Visão do modo

Chronicles War é um mundo compacto, acelerado e competitivo, com guerra total PvP individual. O objetivo é se tornar o melhor guerreiro da temporada por participação em batalhas reais: eliminar tropas inimigas, conquistar aldeias (senar), destruir aldeias e dominar posições militares.

Os NPCs natarianos não são o inimigo principal de todos os jogadores. Existirão como elementos neutros estratégicos, particularmente uma aldeia central extremamente fortificada que guarda o Artefato do Domínio. A captura desse objetivo é opcional, mas concede uma vantagem de pontuação que incentiva guerras entre jogadores pela posse.

O jogador começa com uma economia funcional, farm PvE imediato e apenas duas horas de proteção individual. Depois disso, qualquer inimigo elegível pode ser atacado. Alianças são opcionais e limitadas a três jogadores. Não há classificação coletiva que determine o vencedor: o campeão é individual.

Selecionar o modo como preset independente na criação de mundos do FOIA, preservando os demais servidores.

### Pilares

- Guerra total: atacar, defender, senar, destruir e disputar alvos em todo o mapa.
- PvP acima de PvE: o farm neutro é preparação econômica, não rota para vencer.
- Competição individual, mesmo com alianças táticas de até três.
- Torres de controle como posições de disputa militar secundárias.
- Artefato do Domínio único e disputável, sem bônus direto de combate.
- Tribo natariana jogável, usando apenas dados existentes/autorizados após validação.
- Temporadas e resultados independentes.
- Equilíbrio: não conceder poderes extraordinários de NPC ao jogador nem vantagens administrativas.

### Não objetivos

- Criar um modo de guerra coletiva contra todos os NPCs Natarianos. Esse conceito está reservado para Crônicas do Herói, registrado separadamente no backlog ao final.
- Reimplementar o jogo-base, copiar dados, textos, unidades, tabelas ou assets externos, ou reproduzir interfaces proprietárias.
- Alterar mundos tradicionais existentes.
- Introduzir arquitetura ou stack nova sem necessidade.
- Comprar vantagem competitiva ou forçar alianças.
- Criar uma tribo copiando dados externos. Sem suporte autorizado no projeto, registrar a lacuna e manter a opção indisponível até concluí-la.

## 2. Preset oficial

| Campo | Padrão proposto | Unidade |
|---|---:|---|
| Identificador do modo | CHRONICLES_WAR | chave estável |
| Nome exibido | Chronicles War | texto editável |
| Largura do mapa | 45 | células |
| Altura do mapa | 45 | células |
| Limite de coordenadas | -22 a +22 | por eixo |
| Total de posições | 2.025 | células |
| Topologia | limitada, sem teleporte nas bordas | regra do modo |
| Produção de recursos | 10x | multiplicador |
| Construção e melhoria | 10x | multiplicador |
| Pesquisa | 10x | multiplicador |
| Treinamento militar | 10x | multiplicador |
| Deslocamento de tropas | 3x | multiplicador |
| Proteção inicial | 2 | horas reais |
| Farm PvE inicial | habilitado | booleano |
| Tribo natariana jogável | habilitada, se suportada e balanceada | booleano |
| Alianças | opcionais; podem ser desabilitadas na criação | booleano |
| Limite absoluto por aliança | 3 | jogadores |
| Duração padrão | 14 | dias reais |
| Abertura das torres | 2 | horas após início oficial |
| Abertura da aldeia do artefato | 24 | horas após início oficial |
| Classificação principal | individual | pontos de guerra |
| Torres de controle | 4 | objetivos |
| Artefato do Domínio | 1 | por mundo |
| Bônus do artefato | +20% | pontos PvP elegíveis |
| Cadastros | convidados ou registro conforme sistema existente | política |
| Reinício | manual, por nova temporada | política |

Os números econômicos, de score e de cronograma são defaults de protótipo, não constantes globais. As regras de guerra individual e limite máximo de 3 membros por aliança (incluindo o líder) são invariantes deste modo; o administrador pode desabilitar alianças, mas não ultrapassar esse teto. O administrador pode ajustá-los na criação do mundo dentro dos limites validados. Não modificar silenciosamente regras críticas, duração ou velocidade após o início da temporada; qualquer ajuste administrativo excepcional deve ser auditado.

Todos os temporizadores do jogo precisam declarar se usam segundos reais ou segundos escalados. Uma duração de proteção de 2 horas equivale a 7.200 segundos reais, independentemente da velocidade do mundo. Não multiplicar bônus duas vezes. O motor existente deve ser a autoridade de cálculo.

## 3. Mapa 45 × 45 e distribuição inicial

### 3.1 Geometria

Usar uma grade lógica de 45 células em cada eixo, com coordenadas inteiras de -22 a +22, inclusive. Total geométrico: 2.025 células únicas.

Se o código utiliza outra representação interna, adaptar a conversão e preservar o contrato exibido ao jogador. Verificar geração, consulta, distância, tempo de deslocamento, busca de aldeias, seleção de quadrantes, navegação e renderização. Neste modo, a distância não deve atravessar uma borda para surgir na oposta; se o motor existente só suporta mapa circular, registrar a dependência e implementar uma estratégia de distância por configuração antes de ativar essa regra.

### 3.2 Centro reservado

Zona central de candidatas com raio de 4 células em distância de Chebyshev (x e y entre -4 e +4). Não gerar aldeias iniciais de jogadores nessa zona. A região concentra cinco objetivos neutros:

| Posição sugerida | Função | Abertura proposta | Defesa inicial |
|---|---|---|---|
| (0, 0) | Aldeia do Domínio, com o Artefato do Domínio | 24h | Extremamente forte |
| (0, 3), (3, 0), (0, -3), (-3, 0) | Torres de controle | 2h | Moderada |

Os objetivos são elementos originais do modo, usando somente modelos e assets próprios/autorizados existentes do FOIA. A aldeia central e as torres começam controladas por NPCs Natarianos, se compatível com o cadastro existente. A guarnição da aldeia central deve ser significativamente mais difícil que qualquer torre, sem ser impossível. Dimensionar efetivamente pelo poder militar produzido em playtests, e não mediante números de tropas inventados sem conhecer seu custo e defesa.

A aldeia do artefato é um objetivo de conquista, não um requisito para unir todos os jogadores contra NPCs. Não há onda de invasões, missão cooperativa obrigatória ou vitória por eliminar NPCs nesta versão.

As torres e aldeia central são posições especiais: não podem desaparecer permanentemente por destruição. Ataques e dano de cerco podem ser permitidos dentro das regras existentes, mas não podem remover o objetivo ou duplicar seu artefato. Se o motor não der suporte, adaptar de modo explícito e testar antes de liberar.

Semeadura determinística por seed, idempotente e transacional. Invalidade de coordenadas deve falhar claramente ou usar fallback determinístico na zona reservada. Não duplicar células, aldeias, torres ou o artefato.

### 3.3 Distribuição dos jogadores

- Fazer a distribuição inicial por quadrante, respeitando a preferência de nascimento existente, se houver.
- Priorizar um cinturão intermediário, a uma distância razoável tanto do centro quanto das bordas.
- Tentar manter uma distância inicial mínima de 3 células entre aldeias de jogadores, relaxando de maneira determinística quando a densidade exigir.
- Não criar jogadores sobre posições reservadas, ocupadas ou inválidas.
- Equilibrar oportunidades de acesso a áreas férteis e alvos PvE.
- Se não houver posição válida, comunicar falta de vagas em vez de sobrepor aldeias.
- Não assumir que as 2.025 células estão todas livres ou são todas aldeias: preservar os tipos de terreno e regras existentes.

O número máximo real de jogadores deve ser definido após inspecionar a capacidade do motor, as regras de terreno e a disponibilidade de posições. Não confundir tamanho do mapa com limite de contas. Para o primeiro teste entre amigos, começar com 8–24 jogadores e permitir ajuste administrativo.

### 3.4 Farm neutro descentralizado

Além dos cinco objetivos centrais, criar alvos neutros próprios do modo distribuídos de forma equilibrada pelos quadrantes. Proposta inicial: de 24 a 40 pontos de farm, com pelo menos um alvo alcançável em tempo curto por cada zona de nascimento.

Utilizar apenas as entidades e mecânicas PvE compatíveis com o motor existente. Não confundir um alvo neutro de farm com uma conta real de jogador inativo.

Densidades propostas:
- 60% alvos leves, viáveis com o contingente inicial.
- 30% alvos intermediários, dependentes de reforços.
- 10% alvos pesados, com recompensa proporcional e defesa superior.

Cada alvo tem produção limitada, estoque saqueável, defesa proporcional e regeneração gradual. O saque retira estoque real; recursos não surgem a cada atualização de tela. As recompensas e a regeneração devem ser configuráveis e simuladas num playtest antes de definir quantidades finais. Não exigir uma nova entidade se NPC e aldeias neutras existentes já forem suficientes.

## 4. Jornada inicial

### 4.1 Chegada do jogador

1. Selecionar mundo e uma das tribos elegíveis.
2. Criar a conta no mundo, com aldeia inicial e proteção ativa.
3. Receber recursos iniciais suficientes para construir, recrutar e fazer o primeiro saque.
4. Receber um pequeno contingente de tropas inicial, se o motor possuir suporte seguro para concessão inicial.
5. Abrir o mapa e destacar alvos neutros próximos.
6. Iniciar farm PvE enquanto evolui a economia e prepara a defesa.
7. Ao final de duas horas, liberar o PvP normal.

O pacote inicial é uma configuração do mundo, concedida exatamente uma vez por participação. Deve evitar exploração por recriação de aldeia, reconexão, duplicação de requisição ou criação repetida de conta.

Como ponto de partida para balancear pacotes:
- recursos equivalentes ao custo de 20–30 unidades básicas, podendo ser divididos entre os recursos existentes;
- contingente opcional equivalente ao poder/custo de aproximadamente 15 unidades básicas, ajustado por tribo;
- manter as condições de alimentação, capacidade de armazenamento, consumo e requisitos do motor;
- nenhum equipamento ou unidade exclusiva concedida a uma tribo sem contrapartida equilibrada.

Essas são metas econômicas, não uma tabela definitiva de unidades ou custos. O Copilot deve resolver os valores concretos lendo os cadastros do próprio projeto e apresentar uma tabela antes de fixá-los.

### 4.2 Proteção inicial de duas horas

Começa no momento confirmado de criação da primeira aldeia válida. Persistir o vencimento no banco por mundo + participação; calcular com horário autoritativo do backend.

Durante a proteção:
- Permitir construir, produzir, pesquisar, treinar, consultar mapa, conversar, fazer comércio de acordo com as regras e atacar/saquear entidades neutras de farm marcadas como elegíveis.
- Bloquear ataques hostis de jogadores contra o protegido.
- Bloquear ataques hostis do protegido contra outros jogadores.
- Bloquear espionagem hostil contra jogadores protegidos, caso o jogo a possua.
- Bloquear ataques a torres e aldeia do artefato enquanto fechadas, e participação em captura enquanto o próprio jogador estiver protegido. Farm PvE elegível continua disponível.
- Reforços e comércio não devem permitir uma forma indireta de contornar proteção, sem impor bloqueios desnecessários às ações pacíficas.

Ao expirar, a proteção termina automaticamente, sem depender de login, cron no navegador ou atualização de tela.

V1: não poderá ser encerrada antecipadamente pelo jogador, para uma largada uniforme. O sistema deve resistir à criação de uma segunda aldeia, transferência de propriedade, alteração de tribo, logout ou reinício para renovar a proteção.

Validar a autorização militar tanto na criação da ordem quanto na execução da chegada, com regras determinísticas e mensagens claras. Uma ordem não pode ser aceita como PvP durante proteção contando com uma expiração futura. Se uma ordem válida na origem tornar-se inválida por mudança de estado prevista pelo motor, aplicar a política de retorno seguro existente e registrar o motivo, sem duplicar recursos ou tropas. Nunca autorizar pelo frontend apenas.

### 4.3 Conceito de farm imediato

"Farm imediato" significa atacar os alvos **neutros PvE elegíveis** desde a entrada do jogador. Não significa atacar outros jogadores ainda protegidos.

Para garantir isso mesmo antes da primeira construção, validar se o jogador recebe um contingente inicial compatível ou consegue recrutar tropas rapidamente. Alvos leves devem poder ser enfrentados pelo contingente de início com risco calculado, e não necessariamente vitória sem perdas.

A interface deve distinguir visivelmente: jogadores protegidos, jogadores vulneráveis, farm neutro, torres de controle, aldeia do artefato e alvos bloqueados pela fase da temporada.

## 5. Tribo natariana como opção jogável

A tribo natariana deverá aparecer na seleção de tribos do Chronicles War somente se o projeto já possuir dados autorizados que suportem uma participação humana funcional e forem concluídas as verificações abaixo.

### 5.1 Separar tribo de controlador

Uma entidade pode ter identidade de tribo e, independentemente disso, ser controlada por NPC ou jogador. O motor não deve considerar toda aldeia com tribo natariana automaticamente um NPC, alvo especial ou entidade invulnerável.

Modelar conceitualmente:
- Identidade da tribo: identificador canônico existente.
- Controle da entidade: PLAYER ou NPC, adaptado ao modelo existente.
- Papel do NPC: FARM, CONTROL_TOWER ou ARTIFACT_VILLAGE.
- Estado de proteção: por participação do jogador, não pelo nome da tribo.

Evitar a criação de IDs fixos não confirmados. Encontrar o ID no cadastro, enum ou tabela reais do repositório.

### 5.2 Compatibilidade

Auditar cadastro, registro da conta, criação da aldeia, economia, edifícios, recrutamento, requisitos de unidades, comandos militares, defesa, espionagem, alimentação, reforços, conquista, renderização e rankings.

Se o motor contiver tropas de evento ou de NPC com atributos extraordinários, não expô-las automaticamente como recrutáveis por jogador. Separar elegibilidade de uso e aplicar modificadores exclusivos do modo quando estritamente necessário.

Balancear comparando:
- custo de recrutamento por poder ofensivo e defensivo;
- consumo e manutenção;
- tempo de recrutamento;
- velocidade e capacidade de transporte;
- desempenho na primeira hora e em composições intermediárias;
- viabilidade contra as demais tribos existentes.

Meta de protótipo: no cenário equivalente de investimento e tempo, nenhuma tribo deve dominar consistentemente as outras em todos os indicadores. Ajustar os resultados do playtest e documentar diferenças. Incentivar especializações; evitar tornar todas as tribos idênticas.

Se não houver uma base existente segura para a tribo jogável, manter seu cadastro desabilitado, permitir os NPCs compatíveis e informar claramente a lacuna. Não inventar estatísticas oficiais nem importar conteúdo de terceiros. A ativação jogável é um critério de conclusão da fase correspondente, não algo a declarar pronto sem teste.

## 6. Guerra total: combate, conquista, pontuação e domínio

### 6.1 Placar individual

A classificação principal é o TOTAL DE PONTOS DE GUERRA do jogador. Não existe condição de vitória por aliança, eliminação coletiva de Natarianos ou posse obrigatória de um objetivo. Ações reais de PvP são o centro do modo.

Baseline de playtest (configurável e versionado):

| Evento | Pontuação proposta | Condições |
|---|---:|---|
| Eliminação de tropas inimigas em PvP (ataque ou defesa) | 1 ponto por 100 recursos equivalentes de recrutamento | Baseado no custo efetivo definido nas tabelas autorizadas do projeto |
| Conquista (senar) de aldeia comum inimiga | 1.500 | Mudança legítima de controle, alvo elegível e sem repetição abusiva |
| Destruição completa de aldeia comum inimiga | 1.000 | Evento irreversível de destruição validado pelo motor |
| Controle de torre | 25/h | Posse efetiva, proporcional a segundos |
| Artefato do Domínio | +20% | Bônus sobre eventos PvP elegíveis do próprio detentor, sem alterar atributos de combate |

Interpretar "senar" como a conquista ou mudança de propriedade de uma aldeia por mecanismo/agente de conquista já existente no motor. Não confundir a conquista com mera vitória ofensiva ou saque. A captura de aldeia por ações administrativas, transferência consensual, concessão inicial, aldeia neutra ou bug não pontua.

Os valores da tabela são sugestões iniciais, não balanceamento comprovado. Calibrar para que PvP ativo represente a maior parte da pontuação em partidas típicas e para que as torres sejam atraentes sem tornar a posse passiva uma estratégia dominante.

### 6.2 Eliminação de tropas

- Resolver combate pelo motor existente. Creditar o jogador responsável pelas perdas efetivas de tropas inimigas de outro jogador, tanto em ofensiva quanto em defesa.
- Somar o custo-base em recursos das unidades realmente perdidas (não enviadas ou sobreviventes). Exemplo: perdas equivalentes a 40.000 recursos geram 400 pontos.
- Respeitar o cadastro de unidades e custo real do modo. Excluir tropas neutras, perdas por manutenção/abandono, friendly fire, aliados e simulações.
- Se houver múltiplos defensores/reinforços, atribuir somente a fração demonstrável de participação no dano por regra determinística, com soma de frações igual a 100%; se a engine não conseguir rastrear contribuição, registrar limitação e implementar um rateio explícito por participação de poder defensivo efetivo antes da ativação.
- Não duplicar pontos entre dono da aldeia, donos de reforços, atacante e vítimas: cada perda inimiga pontuável deve ter um único orçamento total.
- Pode haver pontos para ambos os lados pela eliminação de tropas da outra parte, conforme as perdas reais.
- Usar precisão interna suficiente para não perder pequenas contribuições por arredondamento em batalhas repetidas.

### 6.3 Conquista e destruição de aldeias

- Conceder pontos somente após confirmação transacional do resultado, nunca no envio de ordem.
- Conquista: mudança de dono de uma aldeia comum, de um jogador inimigo para o autor da ação, conforme as regras existentes de conquista.
- Destruição: remoção definitiva de uma aldeia comum inimiga por cerco/combate válido, quando as regras do motor permitem. Não contar dano parcial como destruição completa, nem remoções administrativas.
- Pontuação de tropas eliminadas na mesma batalha soma-se normalmente ao único evento de aldeia que ocorrer (conquista OU destruição; não ambos pelo mesmo resultado).
- Torres e aldeia do artefato não recebem os bônus de captura/destruição de aldeia comum, ainda que usem internamente a entidade aldeia.
- Uma aldeia destruída deixa de existir; registrar seu ID estável histórico para não premiar reexecução do evento.
- Uma aldeia capturada só gera novo evento de conquista pontuável após intervalo mínimo de 24h reais desde a última conquista pontuada daquela aldeia; a posse pode mudar antes disso, sem novos pontos de conquista.
- Não pontuar autocaptura, troca entre aliados, transferência pacífica ou movimentações artificiais de título. Um ex-aliado recente não passa a valer imediatamente como alvo pontuável.
- Respeitar regras de proteção, direitos de aldeias especiais, capital ou última aldeia existentes. A destruição permitida pelo jogo não deve ser inventada sem verificar o motor.

Elegibilidade de aldeia: evitar premiar aldeias recém-criadas puramente para serem oferecidas ao adversário. Baseline sugerido: idade mínima de 6h reais desde a criação e nível de desenvolvimento mínimo equivalente a 100 de população se esse indicador existir no motor. O Copilot deve confirmar a disponibilidade e calibrar esses limiares com a velocidade 10x; utilizar outro indicador confiável de desenvolvimento se necessário. Uma aldeia abaixo do limiar ainda pode ser atacada/conquistada/destruída quando elegível pelas regras de combate, mas não gera o bônus de aldeia; eliminações PvP legítimas seguem elegíveis.

### 6.4 Torres de controle

Quatro torres distribuídas em torno do centro. São locais neutros no início, de defesa moderada; após 2h do início mundial, jogadores que também já tiverem terminado a proteção individual podem disputá-las.

- Capturar usando a mecânica de conquista validada existente ou uma regra original de objetivo especial, claramente especificada e testada.
- Uma torre tem exatamente um titular humano ou fica neutra; duas alianças ou jogadores não podem ocupar simultaneamente.
- Controle não exige que o titular esteja online.
- Perda do controle interrompe pontos futuros imediatamente; pontos históricos permanecem.
- Cada torre gera 25 pontos/hora proporcionais ao tempo real sob posse legítima; quatro torres rendem 100/h.
- Torre não gera pontos de eliminação de NPC nem o bônus de aldeia comum.
- Não conceder pontos apenas por alternar posse; o ganho territorial é temporal.
- Não criar vantagem na força militar ou recursos automaticamente: a recompensa principal da torre é o score.
- Pontos vão para o titular individual, nunca multiplicados pelo número de membros da aliança.

Exemplo: manter duas torres por 12 horas produz 600 pontos. Destruir 80.000 recursos equivalentes de tropas inimigas em combate gera 800 pontos. A pontuação beneficia estratégia de território, mas torna guerra ativa competitiva.

### 6.5 Aldeia do Domínio e Artefato único

A aldeia neutra em (0,0) é uma posição de alto risco e grande defesa. Guarda um único **Artefato do Domínio**. O mundo já nasce com o registro do artefato ligado à posição e ao titular neutro. Após 24h do início mundial, jogadores não protegidos podem disputar a posse.

A captura usa a engine existente e suas condições autorizadas de conquista. Se o suporte não existir, documentar antes de implementar um fluxo original de posse do objetivo. A simples vitória de uma batalha sobre a guarnição não basta se ainda não cumprir o requisito de conquista.

Efeito proposto:
- O dono humano atual do objetivo é o único beneficiário do artefato.
- +20% nos pontos novos elegíveis de eliminação PvP, conquista de aldeias comuns e destruição de aldeias comuns.
- Sem multiplicação retroativa, sem bônus de produção/recrutamento/força de tropas, sem pontos por permanecer parado com o artefato e sem bônus sobre torres.
- Nenhum bônus para aliados, ex-donos, NPCs ou outros mundos.
- Transferência automática e exclusiva após conquista legítima da aldeia; não negociar, duplicar ou transferir por meios informais. A guarnição inicial não é automaticamente entregue ao conquistador nem recriada para fortalecê-lo.
- Na perda da titularidade, encerrar o benefício imediatamente. Se o objetivo ficar sem titular humano válido, neutralizar efeito sem duplicar item. Não permitir destruição definitiva do objetivo.
- O bônus é calculado pelo titular no instante autoritativo de resolução do evento, com desempate determinístico de transações concorrentes. Arbitragem de eventos simultâneos deve ser documentada.

Exemplo: um jogador elimina tropas equivalentes a 50.000 recursos (500 pontos-base), conquista uma aldeia (1.500), totalizando 2.000 pontos-base PvP. Se detiver legitimamente o artefato nessas duas resoluções, ganha 2.400 pontos. Horas de torre são adicionadas separadamente, sem multiplicador.

A intenção é que o jogador que toma o artefato se torne um alvo valioso: os rivais podem senar a própria aldeia do artefato e assumir a vantagem de score. Não transformar o portador em uma unidade invencível nem tornar ataque coordenado contra NPC condição de vitória.

### 6.6 Alianças de no máximo três

- O jogador pode participar solo. O mundo pode ser criado com alianças desabilitadas ou habilitadas.
- Se habilitadas, limite absoluto de 3 participantes ativos por aliança (incluindo líder); convites pendentes não reservam vagas indefinidamente, mas aceite deve validar limite atomicamente.
- Desabilitar funcionalidades formais de confederação, fusão ou pacto que criem blocos maiores com benefícios de aliança no Chronicles War, se existirem. Não alterar esses recursos em outros modos.
- Permitir coordenação e reforços conforme o motor existente, sem compartilhar score, artefato ou vitória.
- O ranking principal nunca é por aliança. Exibir associação tática dos jogadores separadamente do placar.
- Sugerir cooldown de 12h reais para reentrar em aliança após saída/expulsão e para o ex-aliado se tornar adversário de pontuação; manter combate conforme regras válidas do motor e aplicar a inelegibilidade de score de modo explícito.
- Não é possível impedir toda cooperação informal fora do jogo; o objetivo é limitar as facilidades formais e premiar combate legítimo, não supervisionar conversas privadas.

### 6.7 Auditoria e antiexploit

- Criar ledger individual por mundo: ID único do evento, data de resolução, origem, beneficiário, alvo, categoria, pontos-base, bônus de artefato, total e referência ao relatório de combate/posse.
- Resolver pontos em transação idempotente; reprocessar jobs sem duplicação.
- Registrar histórico temporal de titularidades, duração de domínio, aliança atual/anterior, e eventos elegíveis para reconstrução do placar.
- Atacar continuamente contas próprias, aliados que entram/saem, trocar aldeias artificialmente ou combinar sacrifício de tropas para inflar score são cenários de teste e revisão. Aplicar limites de elegibilidade claros; não banir automaticamente por coincidência de IP ou uma única anomalia. Registrar padrões suspeitos para revisão da administração.
- Farm e saques são economia, não pontuação PvP. NPCs mortos, saque neutro, dano parcial de cerco e capturas de torres/artefato não geram pontos de aldeia comum nem abates PvP.
- Validar o score e permissões inteiramente no backend; cliente exibe dados.
- Calcular score de torre baseado em intervalos efetivos com precisão de segundos, inclusive após falha/reinício do worker. Encerrar cálculo no prazo final.

### 6.8 Rankings e desempate

- Ranking geral individual: pontos totais.
- Ranking ofensivo/defensivo por eliminação PvP ponderada.
- Ranking de conquistadores: aldeias senadas e pontos de conquista.
- Ranking de cerco: aldeias destruídas e pontos de destruição.
- Domínio: tempo de torres e portador atual do artefato.
- Estatísticas econômicas separadas (saques PvP/PvE), sem somar no score geral.

Desempate sugerido: maior subtotal de pontos-base de combate PvP (eliminações, conquistas e destruições); depois maior número de vitórias PvP elegíveis; se persistir empate, classificação compartilhada. Tempo de domínio não é o primeiro critério de desempate porque o modo é de guerra total. Exibir as regras antes do início da temporada.

## 7. Temporada e ciclo de jogo

| Momento após início | Fase | Regras |
|---|---|---|
| Antes do início | LOBBY | Mundo criado, sem simulação competitiva |
| 0–2h | PREPARAÇÃO | Farm PvE; proteção individual |
| 2–24h | GUERRA TOTAL | PvP entre elegíveis; torres disponíveis |
| 24h–fim | ARTEFATO EM DISPUTA | Guerra total continua; aldeia do artefato agora conquistável |
| Fim | FINISHED | Score congelado, campeão individual, histórico |

A proteção de cada novo jogador termina 2h reais após entrada válida, independentemente da fase do mundo. Torres abertas ou artefato desbloqueado não anulam a proteção individual. Os estados e nomes são conceituais; adaptar ao motor real.

### Final da temporada

- Proposta padrão: 14 dias a partir do início oficial, ajustável na criação.
- Desabilitar novas ações competitivas no término e congelar score pelo estado válido até o instante final. Ordens em trânsito seguem política segura de encerramento do motor sem modificar o vencedor depois do prazo.
- Publicar campeão individual, rankings especializados, proprietário do artefato ao término e estatísticas. Não publicar campeão coletivo por aliança.
- Manter histórico e permitir nova temporada independente, sem apagar o mundo anterior.
- Para partidas entre amigos, opções de 3, 7 ou 14 dias; validar desbloqueio das torres e artefato antes do término.

## 8. Página de criação de servidores

Na área administrativa de criação de mundos existentes, adicionar um preset selecionável:

**Chronicles War**  
Guerra total PvP em mapa compacto, proteção de duas horas, farm imediato, alianças táticas de até três, torres e artefato. O campeão é individual.

Campos:
- nome do servidor / temporada;
- modo: tradicional ou Chronicles War;
- data e hora de início;
- duração;
- seed do mapa (automática ou manual);
- mapa 45 × 45 como default;
- multiplicadores do preset;
- duração da proteção individual;
- habilitar/desabilitar alianças táticas (limite absoluto de 3);
- política de inscrição;
- habilitação da tribo natariana jogável (apenas se suportada);
- farm neutro;
- momento de liberação das torres e da aldeia do artefato;
- parâmetros de pontuação PvP, torres e bônus do artefato, editáveis somente antes da temporada.

Ao selecionar o modo, preencher os defaults automaticamente. Permitir editar apenas parâmetros validados. Os campos tradicionais devem continuar com o comportamento anterior. A criação do mundo deve indicar se a geração terminou ou falhou e permitir reprocessar com segurança, sem duplicações.

### Página pública de servidores

Exibir informações úteis e mantidas pelo backend:
- nome do mundo e modo de jogo;
- status / fase da temporada;
- velocidade;
- mapa;
- indicação de guerra total, ranking individual e política de alianças;
- duração da proteção;
- participantes, se o dado estiver disponível;
- prazo de encerramento;
- ação de entrar/cadastrar ou consultar resultados se finalizado.

Reutilizar componentes, estilo visual e navegação próprios do FOIA. Não reproduzir uma interface proprietária externa.

### Tela dentro do mundo

Adicionar no mapa legenda dos tipos de alvo, distintivo de proteção com contagem regressiva baseada no servidor e painel de ranking individual e objetivos, portador do artefato, histórico de pontos ganhos por ação e descrição do bônus. A contagem exibida no browser é informativa; nunca é a autoridade para liberar ataques.

## 9. Contratos e persistência

Antes de programar, localizar e documentar as entidades e mecanismos reais do repositório para:
- mundos/servidores e configuração;
- mapa e geração;
- participação de contas e aldeias;
- cadastro de tribos e unidades;
- proteção de iniciantes;
- envio e resolução de ordens militares;
- cron/worker/filas;
- ranking, alianças e histórico;
- área administrativa e página pública.

O seguinte representa o contrato lógico esperado, não nomes obrigatórios de tabelas, DTOs, endpoints ou frameworks:

```json
{
  "mode": "CHRONICLES_WAR",
  "displayName": "Chronicles War",
  "map": {
    "width": 45,
    "height": 45,
    "minX": -22,
    "maxX": 22,
    "minY": -22,
    "maxY": 22,
    "topology": "BOUNDED",
    "centerReserveRadius": 4
  },
  "speed": {
    "resourceProduction": 10,
    "construction": 10,
    "research": 10,
    "training": 10,
    "troopMovement": 3
  },
  "beginnerProtectionSeconds": 7200,
  "allowNeutralFarmingWhileProtected": true,
  "enablePlayableNatarianTribe": true,
  "alliancesEnabled": true,
  "maxAllianceMembers": 3,
  "individualLeaderboard": true,
  "allianceVictory": false,
  "allianceRejoinAndScoreCooldownSeconds": 43200,
  "seasonDurationSeconds": 1209600,
  "controlTowers": {
    "count": 4,
    "unlockAfterSeconds": 7200,
    "pointsPerHour": 25
  },
  "dominionArtifact": {
    "count": 1,
    "villageUnlockAfterSeconds": 86400,
    "pvpScoreBonusPercent": 20,
    "boostsTerritorialScore": false
  },
  "neutralFarmTargets": 32,
  "warScore": {
    "resourcesPerTroopEliminationPoint": 100,
    "villageConquestPoints": 1500,
    "villageDestructionPoints": 1000,
    "villageMinAgeSeconds": 21600,
    "villageMinPopulationIfSupported": 100,
    "villageConquestScoreCooldownSeconds": 86400
  }
}
```

Mapear os nomes ao schema real. A opção de tribo representa a intenção do preset: a API não deve ativar uma seleção jogável incompatível. O backend deve rejeitar alianças superiores a três e alterações de score durante a temporada. Usar ledger idempotente, propriedade exclusiva de objetivos e configuração persistente por mundo.

### Invariantes

1. Toda consulta, operação militar, ranking e registro deve estar associada ao mundo correto.
2. Configurações de um mundo não podem alterar outro mundo.
3. O modo tradicional deve continuar funcionando com defaults históricos, inclusive em dados existentes e migrações.
4. Células e ocupações devem ser únicas no escopo do mundo conforme as regras existentes.
5. Geração, concessão inicial, execução de ordens e pontuação devem resistir a repetição/de concorrência.
6. Autorizações e relógios devem ser verificados no servidor.
7. Migrações não devem apagar mundos ou dados atuais.
8. Respeitar a arquitetura atual: transações, índices, jobs, serviços, endpoints e convenções já usados.
9. Nenhuma credencial ou configuração de infraestrutura deve entrar no repositório.
10. Um único artefato por mundo e no máximo um titular válido por objetivo.
11. Score individual; alianças não podem gerar pontuação coletiva ou vencer a temporada.
12. Em um evento de combate, o sistema não pode creditar mais perdas inimigas do que as efetivamente resolvidas.

### Segurança e antiabuso

- Validar permissões de administração e pertencimento ao mundo.
- Não confiar nos valores de velocidade, tribo, coordenadas, pontos ou proteção vindos do cliente.
- Aplicar os limites atuais de requisições e acrescentar proteção às operações repetíveis de farm e criação.
- Impedir saques negativos, tropas duplicadas, estoque infinito, double-submit e transações inconsistentes.
- Detectar anomalias de score e transferência repetitiva de objetivos/recursos entre contas; registrar para revisão. Não banir automaticamente por mera coincidência de IP.
- Respeitar políticas existentes de contas e privacidade.

## 10. Plano de implementação para Copilot

Dividir o trabalho em pequenas tarefas com alterações verificáveis. Não executar todas as mudanças de uma vez caso o repositório não tenha testes adequados.

### CW-001 — Auditoria do projeto

- Identificar a arquitetura real, rotas de criação de mundo, estrutura de persistência, regras de mapa e engines existentes.
- Mapear suporte efetivo à tribo natariana, distinguindo dados de NPC e jogador.
- Localizar onde parâmetros de velocidade e proteção são aplicados.
- Apresentar arquivos relevantes, riscos, dependências, lacunas e plano.
- Registrar decisões e adaptações. Não inventar caminhos de arquivo ou declarar funcionamento sem evidência.

### CW-002 — Preset e criação de mundo

- Introduzir modo/versionamento de configuração por mundo.
- Criar preset Chronicles War, validação, persistência e migração retrocompatível.
- Gerar o mapa 45 × 45, centro reservado e posicionamento inicial.
- Garantir isolamento entre a rodada tradicional e a nova.
- Adicionar opção na página administrativa, com validação real.

### CW-003 — Proteção, partida e farm

- Implementar 7.200 segundos reais de proteção individual.
- Reutilizar regras de combate e autorizações.
- Criar população neutra e alvos imediatos, com seed e limites econômicos.
- Definir e testar pacote inicial por tribo.
- Testar saque durante proteção e bloqueios de PvP.

### CW-004 — Tribo jogável

- Executar uma matriz de funcionalidades de jogador (registro, economia, tropas, marchas, defesa, interface).
- Separar identidade da tribo de papel/controlador da entidade.
- Habilitar a tribo no Chronicles War somente após a validação.
- Produzir tabela comparativa com valores efetivos do repositório e sugestões de balanceamento.

### CW-005 — Guerra total PvP e domínio

- Implementar ledger de pontuação individual com abates PvP (ataque/defesa), conquista e destruição de aldeias, regras de elegibilidade e proteção contra duplicação.
- Criar quatro torres, aldeia fortificada e Artefato do Domínio único; implementar fases, posse, histórico, pontos por hora e transferência de bônus.
- Limitar alianças opcionais a 3, validar aceitações concorrentes e evitar benefícios de confederação. Não criar campeão por aliança.
- Implementar rankings individuais e término da temporada.
- Testar concorrência, reinícios, mudança de titular, reforços, troca de aliança, destruição e conquista sem dupla pontuação indevida.

### CW-006 — Experiência e QA

- Atualizar página pública de mundos, indicação de proteção, legenda de mapa e placar.
- Documentar operação de servidor e criação de uma nova temporada.
- Executar testes unitários, integração e fluxos de ponta a ponta disponíveis.
- Gerar evidências e relatório de testes e pendências.
- Conduzir rodada de playtest antes de recomendar multiplicadores/defesas finais.

## 11. Critérios de aceitação

| ID | Cenário verificável | Resultado obrigatório |
|---|---|---|
| AC-01 | Criar mundo no painel | Modo e defaults persistidos; mundo utilizável |
| AC-02 | Gerar mapa | 2.025 coordenadas únicas, limites -22/+22 |
| AC-03 | Alterar configuração War | Não altera mundo tradicional |
| AC-04 | Seed repetida e job reexecutado | Nenhuma duplicação de aldeia, objetivo, célula ou artefato |
| AC-05 | Entrada simultânea de jogadores | Posições iniciais distintas e válidas |
| AC-06 | Entrada de jogador | Proteção de exatamente 7.200s reais |
| AC-07 | Jogador protegido ataca farm neutro elegível | Ordem válida |
| AC-08 | Ataque/espionagem PvP em proteção | Rejeitado sem consumir tropas/recursos |
| AC-09 | Proteção de ambos expirada | PvP conforme demais regras |
| AC-10 | Relog, recriação, nova aldeia | Não concede nova proteção/pacote indevido |
| AC-11 | Tribo jogável validada | Registro, economia, recrutamento e combate funcionam |
| AC-12 | NPC e jogador da mesma tribo | Tratamento correto segundo controlador |
| AC-13 | Geração do centro | 4 torres + aldeia central com 1 artefato |
| AC-14 | Torre antes de 2h; aldeia central antes de 24h | Objetivo correspondente bloqueado |
| AC-15 | Objetivo aberto, jogador não protegido | Captura permitida segundo regras válidas |
| AC-16 | Torre sob posse por 3h exatas | 75 pontos |
| AC-17 | Perda de tropas inimigas de 40.000 recursos equivalentes | 400 pontos-base |
| AC-18 | Jogador defensivo elimina tropas inimigas | Pontua conforme perdas efetivas |
| AC-19 | Senar aldeia elegível | 1.500 pontos-base uma vez |
| AC-20 | Destruição completa de aldeia comum elegível | 1.000 pontos-base uma vez |
| AC-21 | Captura repetida em 24h, aldeia inelegível ou ex-aliado recente | Sem bônus de aldeia indevido |
| AC-22 | Mesmo resultado de aldeia | Não soma bônus de conquista e destruição pelo mesmo resultado |
| AC-23 | Perdas de NPC, farm e transferências administrativas | Não pontuam em PvP |
| AC-24 | Artefato detido por jogador com 2.000 pontos-base PvP novos | 2.400 pontos, bônus de 400 |
| AC-25 | 2.000 pontos-base sem artefato | 2.000 pontos |
| AC-26 | Artefato + torre por 1h | Torre continua rendendo 25 pontos |
| AC-27 | Conquista da aldeia do artefato | Bônus troca de titular uma única vez, sem retroatividade |
| AC-28 | Cerco da aldeia especial ou torre | Objetivo/artefato não desaparece nem é duplicado |
| AC-29 | Quarto membro tenta entrar simultaneamente | Rejeitado; nunca mais de 3 |
| AC-30 | Alianças desabilitadas | Criação/entrada indisponíveis para esse mundo |
| AC-31 | Aliado, ex-aliado em cooldown ou autocaptura | Não gera score indevido |
| AC-32 | Reforços de múltiplos jogadores | Pontos atribuídos sem exceder orçamento de perdas reais |
| AC-33 | Worker reexecutado e troca simultânea de dono | Histórico correto, sem pontuação duplicada |
| AC-34 | Encerramento oficial | Placar individual congelado; vencedor individual |
| AC-35 | Nova temporada | Mundo isolado, histórico anterior intacto |
| AC-36 | Regressão mundo existente | Fluxos tradicionais seguem funcionais |
| AC-37 | Jogador não possui artefato nem torre, mas lidera PvP | Pode vencer pelo score geral sem objetivo obrigatório |
| AC-38 | Menu/acesso Crônicas do Herói | Não disponibilizado nesta entrega; somente backlog |

## 12. Plano recomendado de playtest

### Sessão A — primeira hora (4–8 jogadores)

- Verificar entrada, mapa, seleção de tribo e farm nos primeiros minutos.
- Medir tempo até o primeiro saque, recrutamento e evolução útil.
- Comparar produção, consumo e capacidade de combate das tribos.
- Avaliar se existe tempo ocioso excessivo ou crescimento desequilibrado.

### Sessão B — guerra aberta (8–24 jogadores)

- Verificar fronteira das duas horas reais de proteção.
- Testar ataques, defesas, marchas e perdas com a velocidade 3x.
- Avaliar facilidade de deslocamento em distâncias curtas e longas.
- Verificar se solos conseguem competir e se alianças de três não tornam defesa ou ofensiva inviáveis. Testar limite de membros e score individual mesmo em ação coordenada.

### Sessão C — guerra territorial acelerada

- Configurar uma temporada de teste com duração curta e desbloqueio territorial antecipado, exclusivamente em ambiente isolado.
- Testar a posse e retomada das quatro torres e do artefato. Validar os cálculos de score de ataque, defesa, destruição, conquista e bônus antes/depois da transferência do artefato.
- Comparar score calculado e resultado esperado segundo uma linha do tempo conhecida.
- Simular falhas de job e reinício.
- Restaurar os defaults oficiais para a temporada real.

### Indicadores iniciais de qualidade

- Primeiro farm útil deve estar disponível logo após a entrada.
- Jogador iniciante deve conseguir recrutar e preparar defesa durante a proteção.
- Tempo de viagem não deve causar combate instantâneo em todo o mapa nem espera longa em todos os trajetos.
- Alvos PvE devem distribuir recursos sem inflação descontrolada.
- A tribo natariana jogável não deve ter superioridade sistêmica em todos os cenários.
- O vencedor deve ser individual. Devem existir caminhos competitivos por ofensiva, defesa, cerco e conquista; não depender apenas de farm, posse passiva ou aliança.
- Score deve ser explicável, auditável e reproduzível.

Ajustar velocidades, estoque dos NPCs, defesas, tropas iniciais e valores do score e cooldowns conforme os resultados. O teto de três jogadores por aliança permanece fixo. Os multiplicadores deste documento são o primeiro baseline de teste, não um balanceamento comprovado.

---

## 13. Backlog futuro — Crônicas do Herói (NÃO implementar agora)

Modo de jogo separado, cooperativo PvE, com o conceito inverso ao Chronicles War. Todos os jogadores lutarão conjuntamente contra os NPCs Natarianos ativos em todo o mapa, com o objetivo de destruir sua presença militar. Poderá incluir objetivos coletivos, progressão dos NPCs e campanhas em fases, mas essas mecânicas ainda devem ser definidas num GDD próprio. Não há detalhes aprovados sobre taxas, comportamento de AI ou condição final além da cooperação contra os Natarianos.

Criar um backlog identificado como CHRONICLES_HERO (chave sugerida), sem disponibilizar o modo na página de mundos, sem alterar o Chronicles War e sem executar nenhuma tarefa de implementação nesta entrega. Reaproveitamento futuro de infraestrutura de NPC, objetivos e temporadas deve ser avaliado depois.

---

## 14. Comando inicial para o Copilot

> Trabalhe no repositório existente do Travian FOIA. Leia integralmente esta revisão v1.1, Guerra Total, que substitui as regras de domínio e alianças da v1.0. Utilize-a como especificação principal para implementar o modo original Chronicles War. O objetivo é vitória individual por score PvP, não vitória por aliança nem eliminar os Natarianos. Alianças são opcionais e o limite absoluto é 3. Implemente quatro torres de controle e uma aldeia neutra fortificada com artefato exclusivo, bônus de pontuação e transferência de posse. Antes de escrever alterações, realize a auditoria CW-001 e identifique a arquitetura, as entidades, os fluxos e as regras de compatibilidade reais do projeto.
>
> Não reescreva a engine do jogo, não invente caminhos ou nomes de arquivos e não importe mecânicas, dados ou assets externos para recriar conteúdo proprietário. Reutilize os módulos existentes e os dados próprios/autorizados. Preserve o funcionamento de todos os servidores tradicionais e trate cada configuração por mundo.
>
> Implemente por tarefas CW-002 a CW-006, com mudanças pequenas, migrações seguras, testes e critérios de aceitação. Em caso de incompatibilidade com a estrutura existente, explique a adaptação e mantenha a finalidade de gameplay. Se a tribo natariana não tiver suporte funcional como jogador, não exponha a opção como pronta: documente e resolva as lacunas com os recursos autorizados disponíveis.
>
> Ao terminar cada tarefa, reporte: arquivos alterados, regras implementadas, decisões de adaptação, comandos/testes executados, resultados, evidências e bloqueios. Não diga que uma feature funciona sem teste. Antes de qualquer operação destrutiva, mudança de regras globais ou alteração direta no ambiente de produção, solicite confirmação.
>
> Comece agora pela CW-001. Entregue o diagnóstico técnico e plano de mudanças e, se a estrutura permitir, prossiga com CW-002 em ambiente local/de desenvolvimento. Deixe as etapas posteriores claramente rastreáveis. Não publique nem migre produção automaticamente. Crônicas do Herói é apenas uma ideia de backlog futuro: não implemente agora.
