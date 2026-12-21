# Decisões técnicas

## TD-01 — Isolamento por mundo

Toda configuração, objetivo, participação e ledger do Chronicles War será armazenado no banco/configuração do mundo correspondente. Nenhum preset alterará dados ou defaults de mundos tradicionais.

## TD-02 — Compatibilidade da topologia

O motor atual usa `coordinateFixer()` e `delta()` com wrap nas bordas. Para Chronicles War, o novo caminho será limitado com conversão explícita -22/+22. Não alterar a topologia tradicional até testar o adaptador.

## TD-03 — Proteção real

Proteção usa segundos reais de backend. Em Chronicles War o valor será persistido como `signupTime + 7200`, sem multiplicação por velocidade. A validação ocorrerá no envio e na execução da ordem.

## TD-04 — Tribo natariana

Não será ativada como raça jogável sem a matriz CW-004. Separar:
- identidade de tribo (`race`);
- controlador da entidade (`PLAYER/NPC`);
- papel NPC (`FARM`, `CONTROL_TOWER`, `ARTIFACT_VILLAGE`).

## TD-05 — Ledger

Cada pontuação usará uma chave única de evento, transação no banco e referência ao combate/posse. Reexecução de worker não poderá criar novo crédito.

## TD-06 — Artefatos

Não reutilizar efeitos físicos dos artefatos tradicionais. O único Artefato do Domínio do modo será tratado como estado exclusivo de objetivo e bônus de score; não concede força ou produção.

## TD-07 — Torres

O score territorial será acumulado em intervalos reais válidos. Ao perder o titular, o cálculo futuro termina imediatamente e o histórico é preservado.

## TD-08 — Alianças

Aceitação concorrente verificará o total atual dentro da transação e recusará acima de 3. Rejeitar confederação/fusão que crie benefícios coletivos no modo.

## TD-09 — Migrações

Não recriar tabelas existentes nem apagar mundos. Novas tabelas terão índices claros por mundo/contexto ou o mundo já será isolado por banco.
