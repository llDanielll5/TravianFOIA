<?php
// Inherit the full catalog so less frequently used screens keep working.
$pt = require __DIR__ . '/en-US.php';
$pt['Global']['races'][5] = 'Natarianos';
$natarTroops = [
    41 => ['Picador', 'Infantaria inicial, especializada em defender a aldeia contra cavalaria.'],
    42 => ['Guerreiro Espinhoso', 'Infantaria de ataque com baixa defesa contra cavalaria.'],
    43 => ['Guarda', 'Infantaria de elite com ataque e defesa elevados.'],
    44 => ['Aves de Rapina', 'Unidade de reconhecimento para espionar aldeias.'],
    45 => ['Cavaleiro do Machado', 'Cavalaria veloz, indicada para saques.'],
    46 => ['Cavaleiro Natariano', 'Cavalaria pesada com forte defesa contra infantaria.'],
    47 => ['Elefante de Guerra', 'Unidade pesada com alto poder de ataque.'],
    48 => ['Balista', 'Máquina de cerco usada contra edifícios.'],
    49 => ['Imperador Natariano', 'Lidera a conquista de aldeias ao reduzir a lealdade inimiga.'],
    50 => ['Colonizador', 'Três colonizadores podem fundar uma nova aldeia.'],
];
foreach ($natarTroops as $id => [$title, $description]) {
    $pt['Troops'][$id] = ['title' => $title, 'desc' => $description];
}
$pt['Manual'] = array_replace($pt['Manual'], [
    'toOverview' => 'Visão geral',
    'preRequests' => 'Requisitos',
    'None' => 'Nenhum',
    'speed' => 'Velocidade',
    'CarrySize' => 'Capacidade de carga',
    'fieldsPerHour' => 'campos por hora',
    'durationOfTraining' => 'Tempo de treinamento',
]);
$pt['ActivationNew']['race5_attributes'] = [
    'Tribo experimental de Crônicas de Guerra',
    'Infantaria disponível no início',
    'Cavalaria pesada exige edifícios e pesquisas avançados',
];
$pt['ActivationNew']['portrait_1'] = 'Legionário';
$pt['ActivationNew']['portrait_2'] = 'Salteador';
$pt['ActivationNew']['portrait_3'] = 'Falange';
$pt['ActivationNew']['portrait_5'] = 'Picador';
$pt['ActivationNew']['portrait_6'] = 'Milícia Escrava';
$pt['ActivationNew']['portrait_7'] = 'Atirador';
$words = [
'Homepage'=>'Início','Login'=>'Entrar','Logout'=>'Sair','Register'=>'Cadastrar','Registration'=>'Cadastro','Forum'=>'Fórum','Support'=>'Suporte','Help'=>'Ajuda','Links'=>'Links','Password'=>'Senha','Player'=>'Jogador','Players'=>'Jogadores','Name'=>'Nome','Tribe'=>'Tribo','Alliance'=>'Aliança','Alliances'=>'Alianças','Population'=>'População','Rank'=>'Posição','Profile'=>'Perfil','Settings'=>'Configurações','Account'=>'Conta','Save'=>'Salvar','Cancel'=>'Cancelar','Back'=>'Voltar','back'=>'voltar','Confirm'=>'Confirmar','Continue'=>'Continuar','New'=>'Novo','Overview'=>'Visão geral','Village'=>'Aldeia','Villages'=>'Aldeias','Village overview'=>'Visão geral da aldeia','Resources'=>'Recursos','Buildings'=>'Construções','Map'=>'Mapa','Statistics'=>'Estatísticas','Reports'=>'Relatórios','Messages'=>'Mensagens','New Report(s)'=>'Novos relatórios','New Message(s)'=>'Novas mensagens','Buy gold'=>'Comprar ouro','Gold'=>'Ouro','Hero'=>'Herói','Adventures'=>'Aventuras','Quests'=>'Missões','Production'=>'Produção','Troops'=>'Tropas','Duration'=>'Duração','Level'=>'Nível','level'=>'nível','Costs'=>'Custos','Upgrade'=>'Melhorar','Construct'=>'Construir','Construction'=>'Construção','Warehouse'=>'Armazém','Granary'=>'Celeiro','Lumber'=>'Madeira','Wood'=>'Madeira','Clay'=>'Barro','Iron'=>'Ferro','Crop'=>'Cereal','Woodcutter'=>'Bosque','Clay Pit'=>'Poço de barro','Iron Mine'=>'Mina de ferro','Cropland'=>'Campo de cereal','Main Building'=>'Edifício principal','Rally Point'=>'Ponto de reunião','Marketplace'=>'Mercado','Barracks'=>'Quartel','Stable'=>'Estábulo','Cranny'=>'Esconderijo','Embassy'=>'Embaixada','Romans'=>'Romanos','Teutons'=>'Teutões','Gauls'=>'Gauleses','Egyptians'=>'Egípcios','Huns'=>'Hunos',
'Select your starting position'=>'Escolha sua posição inicial','Select your tribe'=>'Escolha sua tribo','Recommended for new players'=>'Recomendado para iniciantes','RECOMMENDED'=>'RECOMENDADO','Ready to rule the world?'=>'Pronto para governar o mundo?','PLAY NOW'=>'JOGAR AGORA','North - West'=>'Noroeste','North - East'=>'Nordeste','South - West'=>'Sudoeste','South - East'=>'Sudeste'
];
array_walk_recursive($pt, function (&$value) use ($words) { if (is_string($value) && isset($words[$value])) $value=$words[$value]; });
$missions = require __DIR__ . '/pt-BR-missions.php';
$pt = array_replace_recursive($pt, $missions, require __DIR__ . '/pt-BR-hud.php');
return array_replace_recursive($pt, [
'MobileGame'=>['information'=>'Informações','villagesAndQuests'=>'Aldeias e missões','closePanel'=>'Fechar painel'],
'Login'=>['Welcome'=>'Boas-vindas ao servidor %s','accountNameOrEmailAddress'=>'Nome de jogador ou e-mail','pass'=>'Senha','lowResOption'=>'Versão leve ','lowRes'=>'para conexões mais lentas','lowResInfo'=>'A versão leve não oferece todos os recursos do mapa.','PasswordForgotten?'=>'Esqueceu a senha?','Request password'=>'Recuperar senha','noJavascript'=>'Ative o JavaScript no navegador para jogar.','Server will start in'=>'O mundo abre em:','userErrors'=>['empty'=>'Informe seu nome ou e-mail.','notFound'=>'Conta não encontrada nesta rodada.'],'pwErrors'=>['empty'=>'Informe sua senha.','wrong'=>'Senha incorreta.']],
'ActivationNew'=>['vidSelectDescription'=>'Cada tribo tem suas vantagens. Escolha a que combina com seu jeito de jogar.','sectorSelectDescription'=>'Escolha a região da sua primeira aldeia. Para jogar perto dos amigos, combinem o mesmo setor.','selectionComplete'=>'Tudo pronto! Confirme para entrar no mundo.','unableToGenerateBase'=>'Não foi possível gerar sua aldeia. Tente novamente.','race1_attributes'=>['Dedicação moderada','Aldeias evoluem rapidamente','Tropas fortes, mas caras','Início mais difícil'],'race2_attributes'=>['Exige bastante dedicação','Boa capacidade de saque','Infantaria forte e barata','Ideal para jogadores ofensivos'],'race3_attributes'=>['Exige menos tempo','Boa defesa contra saques','Cavalaria rápida','Boa escolha para iniciantes'],'race6_attributes'=>['Exige menos tempo','Mais recursos disponíveis','Boas unidades defensivas','Boa escolha para iniciantes'],'race7_attributes'=>['Exige bastante dedicação','Cavalaria poderosa','Precisa de aliados para se defender','Não indicada para iniciantes']],
'activation' => [
    'selectASector' => 'Escolha a região inicial',
    'selectARace' => 'Escolha sua tribo',
    'submitKind' => 'Escolher tribo',
    'attributes' => 'Características',
    'changeVid' => 'Trocar de tribo',
    'submitSector' => 'Confirmar região',
    'thanksForActivation' => 'Sua conta foi ativada.',
    'pleaseChooseATribe' => 'Selecione sua tribo para esta rodada.',
    'sectorDescription' => 'Escolha a região inicial no mapa ou na lista.',
    'vidDescription' => 'Se esta é sua primeira partida, experimente os gauleses.',
    'sector_nw' => 'Você começará no noroeste.',
    'sector_ne' => 'Você começará no nordeste.',
    'sector_sw' => 'Você começará no sudoeste.',
    'sector_se' => 'Você começará no sudeste.',
    'selectedRace' => 'Você escolheu a tribo %s. Seu conselheiro será %s.',
    'selectedTribe' => 'Você escolheu a tribo %s.',
    'race1_attributes' => [
        'Exige dedicação moderada.',
        'As aldeias podem evoluir mais rápido.',
        'Infantaria forte, com tropas caras.',
        'Tem poucas vantagens no início da partida.',
    ],
    'race2_attributes' => [
        'Jogar na ofensiva exige mais dedicação.',
        'Tropas baratas, rápidas de treinar e boas para saquear.',
        'Indicada para jogadores experientes que preferem atacar.',
    ],
    'race3_attributes' => [
        'Exige menos tempo de jogo.',
        'Boa defesa e proteção contra saques desde o início.',
        'Cavalaria com as unidades mais rápidas do jogo.',
        'Boa escolha para iniciantes.',
    ],
],
'Buildings'=>[1=>['desc'=>'O bosque produz madeira. Melhore este campo para aumentar a produção.'],2=>['desc'=>'O poço fornece barro. Cada nível aumenta sua produção.'],3=>['desc'=>'A mina fornece ferro. Cada nível aumenta sua produção.'],4=>['desc'=>'O campo fornece cereal para alimentar a aldeia e as tropas.']],
'inGame'=>['changeVillageName'=>'Alterar nome da aldeia','newVillageName'=>'Novo nome da aldeia','DoubleClickToChangeVillageName'=>'Clique duas vezes para mudar o nome da aldeia.','Village statistics'=>'Estatísticas da aldeia']
]);
