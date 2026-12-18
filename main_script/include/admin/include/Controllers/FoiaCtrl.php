<?php
use Core\Session;
class FoiaCtrl {
    public function __construct() {
        $session = Session::getInstance();
        if (!defined('LOCAL_GAME') || !$session->isValid() || $session->getPlayerId() !== 0) {
            http_response_code(403);
            return;
        }
        $db = foiaDb();
        $token = $_SESSION['foia_token'] ?? ($_SESSION['foia_token'] = bin2hex(random_bytes(24)));
        $message = $_SESSION['foia_message'] ?? '';
        unset($_SESSION['foia_message']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!hash_equals($token, (string)($_POST['token'] ?? ''))) { http_response_code(403); return; }
            try {
                $message = $this->save($db);
                $_SESSION['foia_message'] = $message;
                unset($_SESSION['foia_token']);
                header('Location: /admin.php?action=foia', true, 303);
                exit;
            } catch (InvalidArgumentException $e) { $message = $e->getMessage(); }
        }
        $world = foiaWorld();
        $players = $db->query('SELECT id,name FROM travian_local_world.users WHERE id>2 ORDER BY name')->fetchAll();
        ob_start();
        require dirname(__DIR__, 5) . '/local/panel.php';
        Dispatcher::getInstance()->appendContent(ob_get_clean());
    }
    private function save($db) {
        $action = $_POST['operation'] ?? '';
        if ($action === 'cancel') {
            $db->exec("UPDATE foia_world SET due=NULL,next_name=NULL,next_speed=NULL,status='ativo' WHERE id=1 AND status='agendado'");
            return 'Agendamento cancelado.';
        }
        if ($action === 'gold') {
            $amount = filter_var($_POST['amount'] ?? null,FILTER_VALIDATE_INT);
            if (!$amount || $amount < 1 || $amount > 1000000) throw new InvalidArgumentException('Quantidade inválida.');
            $where = 'id>2';
            $params = [$amount];
            if (($_POST['target'] ?? '') !== 'all') {
                $ids = array_unique(array_filter(array_map('intval',(array)($_POST['players'] ?? [])), function($id){return $id>2;}));
                if (!$ids) throw new InvalidArgumentException('Selecione os jogadores.');
                $where .= ' AND id IN (' . implode(',',array_fill(0,count($ids),'?')) . ')';
                $params = array_merge($params,$ids);
            }
            $stmt=$db->prepare("UPDATE travian_local_world.users SET gift_gold=gift_gold+? WHERE $where");
            $stmt->execute($params);
            return "Gold enviado: $amount por jogador. Contas creditadas: " . $stmt->rowCount();
        }
        $name = trim($_POST['name'] ?? '');
        $speed = filter_var($_POST['speed'] ?? null,FILTER_VALIDATE_INT);
        if (!$name || mb_strlen($name)>80 || !$speed || $speed<1 || $speed>10000 || preg_match('/[<>&"\x27]/',$name)) throw new InvalidArgumentException('Verifique o nome e a velocidade (1 a 10000).');
        if ($action === 'edit') {
            $db->prepare('UPDATE foia_world SET name=?,speed=? WHERE id=1')->execute([$name,$speed]);
            return 'Mundo atualizado.';
        }
        if ($action === 'now') {
            $db->prepare("UPDATE foia_world SET next_name=?,next_speed=?,due=UNIX_TIMESTAMP(),status='agendado' WHERE id=1")->execute([$name,$speed]);
            return 'Geração solicitada.';
        }
        $when = $_POST['when'] ?? '';
        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$when,new DateTimeZone('America/Sao_Paulo'));
        if ($action !== 'schedule' || !$date || $date->format('Y-m-d\TH:i') !== $when || $date->getTimestamp() <= time()) throw new InvalidArgumentException('Escolha uma data e hora futuras.');
        $db->prepare("UPDATE foia_world SET next_name=?,next_speed=?,due=?,status='agendado' WHERE id=1")->execute([$name,$speed,$date->getTimestamp()]);
        return 'Nova rodada agendada.';
    }
}
