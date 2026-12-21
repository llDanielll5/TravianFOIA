<?php

namespace Controller;

use Core\Session;
use Game\Formulas;
use Model\ProgressTasks;
use resources\View\GameView;
use resources\View\PHPBatchView;

class ProgressTasksCtrl extends GameCtrl
{
    public function __construct()
    {
        parent::__construct();
        $uid = (int)$this->session->getPlayerId();
        $kid = (int)$this->session->village->getKid();
        $general = ($_GET['scope'] ?? '') === 'general';
        $detail = is_string($_GET['task'] ?? null) ? $_GET['task'] : '';
        $baseUrl = '/tasks.php?scope=' . ($general ? 'general' : 'village');
        $model = new ProgressTasks();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['token'] ?? '';
            if (!is_string($token) || !hash_equals($this->session->getChecker(), $token)
                || (int)($_POST['village'] ?? 0) !== $kid || $this->session->isSitter()) {
                http_response_code(403);
                return;
            }
            $key = is_string($_POST['task'] ?? null) ? $_POST['task'] : '';
            $target = filter_var($_POST['target'] ?? null, FILTER_VALIDATE_INT);
            $_SESSION['progressTaskNotice'] = $model->claim($uid, $kid, $general, $key, $target);
            header('Location: ' . $baseUrl . ($detail ? '&task=' . rawurlencode($detail) : ''), true, 303);
            exit;
        }

        $groups = $model->load($uid, $kid, $general);
        $heroLevel = Formulas::heroLevel($this->session->hero->hero['exp'] ?? 0);
        $notice = $_SESSION['progressTaskNotice'] ?? '';
        unset($_SESSION['progressTaskNotice']);
        $this->view = new GameView();
        $this->view->vars['titleInHeader'] = 'Tarefas';
        $this->view->vars['contentCssClass'] = 'progress-tasks-page';
        $this->view->vars['content'] = PHPBatchView::render('tasks/progress', [
            'groups' => $groups,
            'detail' => $detail,
            'general' => $general,
            'heroLevel' => $heroLevel,
            'baseUrl' => $baseUrl,
            'villageName' => $this->session->village->village['name'],
            'race' => $this->session->getRace(),
            'kid' => $kid,
            'token' => Session::getInstance()->getChecker(),
            'canClaim' => !$this->session->isSitter(),
            'notice' => $notice,
        ]);
    }
}
