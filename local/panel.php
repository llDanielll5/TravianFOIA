<?php
$h = static function ($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); };
$csrf = '<input type="hidden" name="token" value="' . $h($token) . '">';
$hidden = $csrf . '<input type="hidden" name="target_world" value="' . $h($selectedWorld) . '">'
    . '<input type="hidden" name="round_id" value="' . $h($round['worldUniqueId'] ?? '') . '">';
$war = foiaProfileMode($selectedWorld) === 'CHRONICLES_WAR';
$warSize = 2 * foiaRoundPreset('CHRONICLES_WAR')['map_radius'] + 1;
$statuses = ['ativo' => 'Ativo', 'agendado' => 'Reset agendado', 'gerando' => 'Gerando', 'falha' => 'Falha de geração', 'indisponível' => 'Indisponível'];
$formatTime = static function ($seconds, string $format) {
    return (new DateTimeImmutable('@' . $seconds))->setTimezone(new DateTimeZone('America/Sao_Paulo'))->format($format);
};
?>
<style>
#foia-worlds{max-width:840px;color:#26342b;font:14px/1.5 system-ui,sans-serif}
#foia-worlds h1,#foia-worlds h2,#foia-worlds h3{color:#203529;margin:0 0 10px;font-family:inherit}
#foia-worlds h1{font-size:28px}#foia-worlds h2{font-size:20px}#foia-worlds h3{font-size:16px}
#foia-worlds p{margin:6px 0 12px}
#foia-worlds section{margin:0 0 14px;padding:16px;border:1px solid #d5dfd7;border-radius:9px;background:#f8faf8}
#foia-worlds nav,#foia-worlds .foia-actions{display:flex;flex-wrap:wrap;gap:8px}
#foia-worlds nav a{display:grid;gap:2px;padding:8px 12px;border:1px solid #c7d6cb;border-radius:6px;color:#28523b;text-decoration:none;background:white}
#foia-worlds nav a[aria-current]{background:#254f3a;color:#fff;border-color:#254f3a}
#foia-worlds form{display:grid;float:none;gap:9px;margin:0 0 8px;padding:0;width:auto}
#foia-worlds label{display:grid;float:none;gap:4px;width:auto}
#foia-worlds label.foia-check{display:flex;align-items:center;gap:7px}
#foia-worlds input:not([type=checkbox]):not([type=radio]):not([type=hidden]){box-sizing:border-box;float:none;max-width:100%;width:100%;padding:7px 8px;border:1px solid #a6b7aa;border-radius:5px;background:white;color:#26342b}
#foia-worlds button{float:none;width:auto;min-height:34px;justify-self:start;padding:6px 12px;border:1px solid #254f3a;border-radius:5px;background:#254f3a;color:white;font:inherit;cursor:pointer}
#foia-worlds button.foia-reset{background:#8f3930;border-color:#8f3930}
#foia-worlds .foia-grid{display:grid;gap:12px;grid-template-columns:repeat(auto-fit,minmax(min(255px,100%),1fr))}
#foia-worlds .foia-notice{padding:9px 12px;background:#e9f3e9;border-radius:5px}
#foia-worlds .foia-players{max-height:175px;overflow:auto}
</style>
<div id="foia-worlds">
    <h1>Mundos e rodadas</h1>
    <?php if ($message): ?><p class="foia-notice" role="status"><?= $h($message); ?></p><?php endif; ?>
    <section aria-label="Selecionar mundo">
        <nav>
        <?php foreach ($worlds as $id => $entry): ?>
            <a href="/admin.php?action=foia&amp;world=<?= $h($id); ?>" <?= $id === $selectedWorld ? 'aria-current="page"' : ''; ?>>
                <strong><?= $h($entry['name']); ?></strong>
                <small><?= $h($statuses[$entry['status']] ?? $entry['status']); ?></small>
            </a>
        <?php endforeach; ?>
        </nav>
    </section>

    <section>
        <h2>Distribuir Gold em todos os mundos</h2>
        <form method="post" action="<?= $h($baseUrl); ?>">
            <?= $csrf; ?>
            <label>Gold por jogador <input name="amount" type="number" min="1" max="1000000" required></label>
            <label class="foia-check"><input type="checkbox" name="confirm_gold_all" value="1" required> Confirmo o envio a todos os jogadores dos mundos ativos</label>
            <button name="operation" value="gold_all">Enviar Gold em todos os mundos</button>
        </form>
    </section>

    <section>
        <h2>Criar mundo de Chronicles War</h2>
        <p>Mapa <?= $warSize; ?> × <?= $warSize; ?> · velocidade 10× · marchas 3× · proteção inicial de 2 horas.</p>
        <p>O novo mundo recebe uma rodada e um endereço próprios. O Support atual gerencia todos por este painel.</p>
        <form method="post" action="<?= $h($baseUrl); ?>">
            <?= $csrf; ?>
            <label>Nome do novo mundo <input name="new_name" maxlength="80" required placeholder="Ex.: Chronicles War — Temporada 2"></label>
            <button name="operation" value="create">Criar mundo</button>
        </form>
    </section>

    <section>
        <h2><?= $h($world['name']); ?></h2>
        <?php if (!$world['ready'] || !$round): ?>
            <p><?= $h($statuses[$world['status']] ?? $world['status']); ?></p>
            <div class="foia-actions">
                <a href="<?= $h($baseUrl); ?>">Atualizar estado</a>
                <?php if ($world['status'] === 'falha'): ?>
                <form method="post" action="<?= $h($baseUrl); ?>"><?= $hidden; ?><button name="operation" value="retry">Tentar novamente</button></form>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <p><?= $h($statuses[$world['status']] ?? $world['status']); ?> · rodada #<?= (int)$round['worldUniqueId']; ?>
                · mapa <?= 2 * (int)$round['map_size'] + 1; ?> × <?= 2 * (int)$round['map_size'] + 1; ?> · <?= count($players); ?> contas</p>
            <p><a href="<?= $h($world['path'] . '/home'); ?>">Página do mundo</a>
                <?php if ($world['due']): ?> · reset em <?= $formatTime($world['due'], 'd/m/Y H:i'); ?> (São Paulo)<?php endif; ?></p>
            <div class="foia-grid">
                <div>
                    <h3>Configuração em andamento</h3>
                    <form method="post" action="<?= $h($baseUrl); ?>"><?= $hidden; ?>
                        <label>Nome <input name="name" value="<?= $h($world['name']); ?>" maxlength="80" required></label>
                        <?php if ($world['mode'] !== 'CHRONICLES_WAR'): ?>
                            <label>Velocidade × <input name="speed" type="number" min="1" max="10000" value="<?= (int)$world['speed']; ?>" required></label>
                        <?php endif; ?>
                        <button name="operation" value="edit">Salvar configuração</button>
                    </form>
                    <form method="post" action="<?= $h($baseUrl); ?>"><?= $hidden; ?>
                        <label class="foia-check"><input type="checkbox" name="registration_open" value="1" <?= $world['registration_open'] ? 'checked' : ''; ?>> Aceitar novos cadastros</label>
                        <button name="operation" value="registration">Salvar cadastros</button>
                    </form>
                    <?php if ($world['mode'] === 'CHRONICLES_WAR'): ?>
                        <form method="post" action="<?= $h($baseUrl); ?>"><?= $hidden; ?>
                            <label class="foia-check"><input type="checkbox" name="alliances_open" value="1" <?= $world['alliances_open'] ? 'checked' : ''; ?>> Permitir criar e entrar em alianças de até 3 jogadores</label>
                            <button name="operation" value="alliances">Salvar alianças</button>
                        </form>
                    <?php endif; ?>
                </div>
                <div>
                    <h3>Resetar rodada</h3>
                    <p>O reset arquiva a rodada selecionada e abre outra com mapa, contas e saldos novos.</p>
                    <?php if ($war): ?>
                        <p>Próximo mapa <?= $warSize; ?> × <?= $warSize; ?> com mais oásis de Natureza.</p>
                    <?php endif; ?>
                    <form method="post" action="<?= $h($baseUrl); ?>"><?= $hidden; ?>
                        <label>Nome da próxima rodada <input name="name" value="<?= $h($world['next_name'] ?? $world['name']); ?>" maxlength="80" required></label>
                        <?php if (!$war): ?>
                            <label>Velocidade × <input name="speed" type="number" min="1" max="10000" value="<?= (int)($world['next_speed'] ?? $world['speed']); ?>" required></label>
                        <?php endif; ?>
                        <label>Data e hora para agendar (São Paulo) <input type="datetime-local" name="when" value="<?= $world['due'] ? $formatTime($world['due'], 'Y-m-d\TH:i') : ''; ?>"></label>
                        <label class="foia-check"><input type="checkbox" name="confirm_reset" value="1" required> Confirmo o reset de <?= $h($world['name']); ?></label>
                        <div class="foia-actions">
                            <button name="operation" value="schedule">Agendar reset</button>
                            <button class="foia-reset" name="operation" value="now">Resetar agora</button>
                        </div>
                    </form>
                    <?php if ($world['status'] === 'agendado'): ?>
                        <form method="post" action="<?= $h($baseUrl); ?>"><?= $hidden; ?><button name="operation" value="cancel">Cancelar reset</button></form>
                    <?php endif; ?>
                </div>
            </div>
            <?php if ($players): ?>
                <h3>Distribuir Gold neste mundo</h3>
                <form method="post" action="<?= $h($baseUrl); ?>"><?= $hidden; ?>
                    <label>Gold por jogador <input name="amount" type="number" min="1" max="1000000" required></label>
                    <label class="foia-check"><input type="radio" name="target" value="selected" checked> Jogadores selecionados</label>
                    <label class="foia-check"><input type="radio" name="target" value="all"> Todos os jogadores</label>
                    <div class="foia-players">
                        <?php foreach ($players as $player): ?>
                            <label class="foia-check"><input type="checkbox" name="players[]" value="<?= (int)$player['id']; ?>"> <?= $h($player['name']); ?></label>
                        <?php endforeach; ?>
                    </div>
                    <button name="operation" value="gold">Enviar Gold</button>
                </form>
            <?php else: ?>
                <h3>Distribuir Gold neste mundo</h3>
                <p>Ainda não há jogadores nesta rodada para receber Gold.</p>
            <?php endif; ?>
        <?php endif; ?>
    </section>
    <?php if ($selectedWorld !== 'classic' && $round): ?>
        <section>
            <details>
                <summary>Excluir <?= $h($world['name']); ?></summary>
                <p>O mundo sai do portal, deixa de aceitar acessos e tem os resets agendados cancelados. Os dados ficam preservados no servidor.</p>
                <form method="post" action="<?= $h($baseUrl); ?>"><?= $hidden; ?>
                    <label>Digite o nome exato do mundo <input name="confirm_archive" type="text" autocomplete="off" required></label>
                    <button class="foia-reset" name="operation" value="archive">Excluir mundo</button>
                </form>
            </details>
        </section>
    <?php endif; ?>
</div>
