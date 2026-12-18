<?php
require_once __DIR__ . '/world.php';
session_start();
$_SESSION['home_csrf'] = $_SESSION['home_csrf'] ?? bin2hex(random_bytes(24));
$db = foiaDb();
$world = foiaWorld();
$config = $db->query('SELECT worldUniqueId,startTime,installed,maintenance FROM travian_local_world.config LIMIT 1')->fetch();
$open = $config && $config['installed'] && !$config['maintenance'] && $config['startTime'] <= time();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['username'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if (!hash_equals($_SESSION['home_csrf'], (string)($_POST['csrf'] ?? ''))) $error = 'Atualize a página e tente novamente.';
    elseif (!$open) $error = 'Esta rodada ainda não está aberta.';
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
if ($config) $worlds[]=['name'=>$world['name'],'subtitle'=>'Rodada atual','desc'=>$open?'Entre para jogar com a galera.':'Aguarde a abertura do mundo.','status'=>$open?'open':'upcoming','speed'=>$world['speed'].'×','launch'=>date('d/m/Y H:i',$config['startTime']),'theme'=>'classic','url'=>'/login.php'];
if ($world['status']==='agendado') $worlds[]=['name'=>$world['next_name'],'subtitle'=>'Próxima rodada','desc'=>'Geração agendada pela administração.','status'=>'upcoming','speed'=>$world['next_speed'].'×','launch'=>date('d/m/Y H:i',$world['due']),'theme'=>'speed'];
$portal=['worlds'=>$worlds,'loginAction'=>'/login.php','registerAction'=>'/home','error'=>$error];
require __DIR__ . '/home-template.php';
