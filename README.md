# TravianT4.6

## Servidor local no Windows

Execute os comandos na raiz do projeto. O `package.json` em `sections/pma` pertence ao phpMyAdmin.

- `npm start` sobe o MySQL e o Redis locais, prepara o mundo e inicia o jogo e o processo de rodadas. Abra `http://127.0.0.1:4444/home`.
- `npm run hamachi -- 25.x.x.x` faz o servidor web escutar no seu IPv4 do Hamachi. Troque `25.x.x.x` pelo seu IP. Você e seus amigos devem abrir `http://25.x.x.x:4444/home` na mesma rede Hamachi. Se o firewall bloquear o acesso, libere a porta TCP 4444 para essa rede.
- `npm run db:setup` prepara apenas o MySQL. O comando de inicialização já executa essa etapa.

O MySQL precisa estar no PATH. O script usa o PHP 7.4.33 e o Redis instalados em `%LOCALAPPDATA%\TravianFOIA`. Pressione Ctrl+C para encerrar o servidor web e o processo de rodadas.

Na página `/home`, use **Entrar** ou **Criar conta** para acessar a rodada aberta. O cartão **Ver mundo** oferece as mesmas ações e acesso à página interna de login.

Para alterar a senha da conta **Support**, edite `.mysql-local/support-password.txt` com a nova senha em uma única linha. A inicialização sincroniza esse arquivo com a conta administrativa da rodada local. Depois de trocar a senha, entre como **Support** em `/home#login`.

### Dois mundos locais

| Mundo | Landing | Painel | Dados e senha do Support |
| --- | --- | --- | --- |
| Clássico | `http://127.0.0.1:4444/home` | `/admin.php?action=foia` | `.mysql-local/` |
| Chronicles War experimental | `http://127.0.0.1:4444/chronicles/home` | `/chronicles/admin.php?action=foia` | `.mysql-local/chronicles/` |

Use `npm start` uma vez para iniciar os dois mundos. O servidor web atende os dois caminhos na porta 4444. Aponte o túnel para `http://127.0.0.1:4444` e use `/home` e `/chronicles/home` no domínio do túnel. `npm run hamachi -- 25.x.x.x` disponibiliza os dois caminhos no IP escolhido.

O experimental usa MySQL na porta local 3319 e Redis na 6399. Novas rodadas do Chronicles War geram um mapa 71 × 71 com oásis de Natureza em todos os quadrantes. Na primeira abertura, o inicializador também gera a senha do Support em `.mysql-local/chronicles/support-password.txt`.

Entre como **Support do clássico** e abra `/admin.php?action=foia` para gerenciar todos os mundos. Selecione uma rodada para renomear o mundo, abrir ou fechar novos cadastros, distribuir Gold e confirmar ou agendar um reset. A velocidade do clássico é editável.

O envio de Gold pode atingir jogadores selecionados de um mundo, todos os jogadores daquele mundo ou todos os jogadores dos mundos ativos em uma única operação. Para excluir um mundo adicional, digite o nome dele no painel. A exclusão retira o mundo do portal e cancela os resets agendados, com os dados preservados no servidor. O mundo principal permanece disponível para autenticar o Support.

No mesmo painel, **Criar mundo de Chronicles War** abre outra rodada com o preset de 10× e marchas a 3×. O novo mundo ganha seu próprio caminho, a partir de `/war-1/home`, na porta 4444. A geração roda em segundo plano e aparece no painel. Os mundos criados são carregados novamente pelo `npm start`.

O reset atua no banco da instância atual. O worker arquiva as tabelas da rodada anterior e instala uma nova. O painel opera a rodada ativa de cada instância e ainda não oferece reabertura das rodadas arquivadas.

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
