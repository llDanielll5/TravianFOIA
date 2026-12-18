# TravianT4.6

## Servidor local no Windows

Execute os comandos na raiz do projeto. O `package.json` em `sections/pma` pertence ao phpMyAdmin.

- `npm start` sobe o MySQL e o Redis locais, prepara o mundo e inicia o jogo e o processo de rodadas. Abra `http://127.0.0.1:4444/home`.
- `npm run hamachi -- 25.x.x.x` faz o servidor web escutar no seu IPv4 do Hamachi. Troque `25.x.x.x` pelo seu IP. Você e seus amigos devem abrir `http://25.x.x.x:4444/home` na mesma rede Hamachi. Se o firewall bloquear o acesso, libere a porta TCP 4444 para essa rede.
- `npm run db:setup` prepara apenas o MySQL. O comando de inicialização já executa essa etapa.

O MySQL precisa estar no PATH. O script usa o PHP 7.4.33 e o Redis instalados em `%LOCALAPPDATA%\TravianFOIA`. Pressione Ctrl+C para encerrar o servidor web e o processo de rodadas.

A really nice travian script.

Needs
php 7.3-7.4
geoip php extension
redis php extension

everything is here to install and setup servers
all generic domain has example.com feel free to replace to your domain
server used nginx and mysql

i can explain how to step by step do it.
if you are compitent then you can figure it out

enjoy if anyone does want instructions to insstall figure it out and make a pull request editing this readme.
this is a fan made recreation and not a part of any offical trvian company source etc etc.


search for 
YOUR_DOMAIN
USERNAME_HERE
REDACTED
