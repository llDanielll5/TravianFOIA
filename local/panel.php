<?php $h = function($v){return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');};
$hidden = '<input type="hidden" name="token" value="'.$h($token).'">';
?>
<section style="max-width:620px;margin:auto;text-align:left">
<img src="/img/foia-logo.png" width="200" alt="Travian Foia">
<h1>Mundo e Gold</h1>
<?php if ($message): ?><p role="status"><b><?= $h($message) ?></b></p><?php endif; ?>
<form method="post"><?= $hidden ?><fieldset><legend>Mundo ativo</legend>
<label>Nome <input name="name" maxlength="80" required value="<?= $h($world['name']) ?>"></label>
<label>Velocidade × <input type="number" min="1" max="10000" name="speed" required value="<?= $h($world['speed']) ?>"></label>
<button name="operation" value="edit">Salvar mundo</button></fieldset></form>
<form method="post"><?= $hidden ?><fieldset><legend>Gerar mundo / resetar rodada</legend>
<p>A nova rodada substitui o mundo ativo, com novo mapa e sem os jogadores ou o Gold da rodada anterior. O servidor precisa estar ligado.</p>
<label>Nome da nova rodada <input name="name" maxlength="80" required value="<?= $h($world['next_name'] ?? $world['name']) ?>"></label>
<label>Velocidade × <input type="number" min="1" max="10000" name="speed" required value="<?= $h($world['next_speed'] ?? $world['speed']) ?>"></label>
<p><label>Gerar e abrir (São Paulo) <input type="datetime-local" name="when" required value="<?= $world['due'] ? date('Y-m-d\TH:i',$world['due']) : '' ?>"></label></p>
<button name="operation" value="schedule">Agendar geração / reset</button>
<button name="operation" value="now" formnovalidate onclick="return confirm('Substituir a rodada atual agora?')">Gerar agora</button></fieldset></form>
<p>Estado: <?= $h($world['status']) ?> <?= $world['due'] ? date('d/m/Y H:i',$world['due']) : '' ?></p>
<?php if ($world['status']==='agendado'): ?><form method="post"><?= $hidden ?><button name="operation" value="cancel">Cancelar agendamento</button></form><?php endif; ?>
<form method="post"><?= $hidden ?><fieldset><legend>Distribuir Gold</legend>
<label>Gold por jogador <input name="amount" type="number" min="1" max="1000000" required></label>
<p><label><input type="radio" name="target" value="selected" checked> Jogadores selecionados</label>
<label><input type="radio" name="target" value="all"> Todos os jogadores</label></p>
<?php foreach ($players as $player): ?><label><input type="checkbox" name="players[]" value="<?= (int)$player['id'] ?>"> <?= $h($player['name']) ?></label> <?php endforeach; ?>
<?php if (!$players): ?><p>Nenhum jogador cadastrado nesta rodada.</p><?php endif; ?>
<p><button name="operation" value="gold">Enviar Gold</button></p></fieldset></form></section>
