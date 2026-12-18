<?php
global $globalConfig;
$globalConfig = [
    'staticParameters'=>['default_timezone'=>'America/Sao_Paulo','session_timeout'=>86400,
        'indexUrl'=>getenv('TRAVIAN_URL'),'global_css_class'=>'','gpacks'=>['default'=>'a17a8f72','list'=>['a17a8f72'=>true]],'default_language'=>'br',
        'forumUrl'=>'','answersUrl'=>''],
    'dataSources'=>['globalDB'=>['hostname'=>'127.0.0.1','username'=>'admin','password'=>'admin123','database'=>'travian_local_main','charset'=>'utf8mb4']]
];
