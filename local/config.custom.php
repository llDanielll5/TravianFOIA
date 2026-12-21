<?php

if (CHRONICLES_WAR) {
    $config->game->movement_speed_increase = foiaRoundPreset('CHRONICLES_WAR')['movement_speed'];
    $config->custom->skipProtectionOnAttack = false;
    $config->custom->wwCount = 0;
    $config->custom->allianceMembersLimit = 3;
}

$config->display->disableSeasons = true;
$config->game->firstVillageCreationFieldsLevel = 0;
$config->game->otherVillageCreationFieldsLevel = 0;
$config->game->starterVillageResources = 750;
$config->gold->startGold = 130;
$config->gold->plusGold = 10;
$config->gold->plusAccountDurationSeconds = 3 * 86400;
$config->gold->productionBoostDurationSeconds = 3 * 86400;
foreach ($config->extraSettings->generalOptions as $option) {
    $option->enabled = false;
}
foreach ($config->extraSettings->power as $option) {
    $option->enabled = false;
}
foreach ($config->extraSettings->moreProtection->packages as $id => $package) {
    $config->extraSettings->moreProtection->packages[$id]['enabled'] = false;
}
foreach (['buyAnimal', 'buyTroops', 'buyResources', 'buyBuildings'] as $category) {
    $config->extraSettings->{$category}['enabled'] = false;
}
