<?php
require_once __DIR__ . '/world.php';
session_start();
$_SESSION['home_csrf'] = $_SESSION['home_csrf'] ?? bin2hex(random_bytes(24));
$db = foiaDb();
$world = foiaWorld();
$config = $db->query('SELECT worldUniqueId,startTime,installed,maintenance FROM travian_local_world.config LIMIT 1')->fetch();
$open = $config && $config['installed'] && !$config['maintenance'] && $config['startTime'] <= time();
$registrationOpen = $open && (bool)$world['registration_open'];
$error = '';
$loginError = $_SESSION['home_login_error'] ?? '';
unset($_SESSION['home_login_error']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['username'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if (!hash_equals($_SESSION['home_csrf'], (string)($_POST['csrf'] ?? ''))) $error = 'Atualize a página e tente novamente.';
    elseif (!$open) $error = 'Esta rodada ainda não está aberta.';
    elseif (!$registrationOpen) $error = 'Este mundo está com novos cadastros fechados.';
    elseif (isset($_POST['world']) && $_POST['world'] !== (string)$config['worldUniqueId']) $error = 'A rodada mudou. Confira o mundo atual e tente novamente.';
    elseif (!preg_match('/^[\p{L}0-9 _-]{3,15}$/uD',$name)) $error = 'Use de 3 a 15 letras, números, espaços, hífens ou sublinhados no nome.';
    elseif (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>90 || strpbrk($email,"'\\")!==false) $error = 'Informe um e-mail válido.';
    elseif (strlen($password)<8 || strlen($password)>20 || $password!==($_POST['confirmPassword']??'') || filter_var($password,FILTER_SANITIZE_STRING)!==$password) $error = 'Use uma senha de 8 a 20 caracteres, sem aspas ou marcação, e confirme a mesma senha.';
    elseif (empty($_POST['acceptRules'])) $error = 'Aceite as regras da comunidade.';
    elseif ((int)$db->query("SELECT GET_LOCK('foia-registration',5)")->fetchColumn()!==1) $error = 'Cadastro ocupado. Tente novamente.';
    else {
        try {
            $dup=$db->prepare('SELECT id FROM travian_local_world.users WHERE name=? OR email=? UNION ALL SELECT id FROM travian_local_world.activation WHERE name=? OR email=? LIMIT 1');
            $dup->execute([$name,$email,$name,$email]);
            if ($dup->fetch()) $error = 'Este nome ou e-mail já está cadastrado.';
            else {
                $token=bin2hex(random_bytes(16));
                $db->prepare('INSERT INTO travian_local_world.activation(name,email,password,token,refUid,time) VALUES(?,?,?,?,0,UNIX_TIMESTAMP())')->execute([$name,$email,sha1($password),$token]);
                $_SESSION[$config['worldUniqueId'].':token']=$token;
            }
        } finally { $db->query("SELECT RELEASE_LOCK('foia-registration')"); }
        if (!$error) { header('Location: /activate.php',true,303); exit; }
    }
}
date_default_timezone_set('America/Sao_Paulo');
$worlds = [];
foreach (array_keys(foiaWorldCatalog()) as $profile) {
    $local = $profile === FOIA_PROFILE;
    if (!$local && !foiaWorldReady($profile)) continue;
    try {
        $entry = $local ? $world : foiaWorld($profile);
        $round = $local ? $config : foiaDb($profile)
            ->query('SELECT worldUniqueId,startTime,installed,maintenance FROM travian_local_world.config LIMIT 1')->fetch();
    } catch (PDOException $exception) {
        continue;
    }
    if (!$round) continue;

    [, , , $prefix] = foiaProfileSpec($profile);
    $home = !$local && $profile === 'classic' ? foiaOtherWorldUrl('/home') : $prefix . '/home';
    $login = !$local && $profile === 'classic' ? foiaOtherWorldUrl('/login.php') : $prefix . '/login.php';
    $available = $round['installed'] && !$round['maintenance'] && $round['startTime'] <= time();
    $experimental = $entry['mode'] === 'CHRONICLES_WAR';
    $worlds[] = [
        'name' => $entry['name'],
        'subtitle' => $experimental ? 'Chronicles War (experimental)' : 'Clássico',
        'desc' => $available ? 'Rodada em andamento.' : ($round['maintenance'] ? 'Mundo em manutenção.' : 'Aguarde a abertura do mundo.'),
        'status' => $available ? 'open' : 'upcoming',
        'badge' => $available ? 'ABERTO' : ($round['maintenance'] ? 'MANUTENÇÃO' : 'EM BREVE'),
        'speed' => $entry['speed'] . '×',
        'launch' => date('d/m/Y H:i', $round['startTime']),
        'nextLaunch' => $entry['status'] === 'agendado' && $entry['due'] ? date('d/m/Y H:i', $entry['due']) : null,
        'theme' => $experimental ? 'speed' : 'classic',
        'local' => $local,
        'registrationOpen' => $available && (bool)$entry['registration_open'],
        'home' => $home,
        'url' => $login,
    ];
}
$portal = [
    'worlds' => $worlds,
    'activeWorld' => $open ? $world['name'] : null,
    'registrationOpen' => $registrationOpen,
    'loginError' => $loginError,
    'registerError' => $error,
];
require __DIR__ . '/home-template.php';
