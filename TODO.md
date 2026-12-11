- Gestione Fornitori
    - FoodCost ?

- Gestione Privacy Policy avanzata nei form
    - check separati (marketing ristorante, profilazione per filtraggio, marketing ristora.app)
    - copia anche documentazione

- Login wit Google/Facebook/Apple account ?
http://localhost:8002/order/it/menu-bar

- Telegram per alert

- Migliora impostazioni Fail2ban

- Sentinel

- Deploy Ansible Multi-Tenant

- Meta for Business Partner

- Stripe 
    - carta a garanzia (costi a consumo - messaggi e ai)
    - connect (in caso di commissioni)

TODO in admin.blade.php
- Manage Calendario
- Manage CRM
- Manage Analytics

- supervisord (rimozione da compose dev e prod)
    - credo rimosso da prod per ora

- cleanup periodico tabella chiusura slot giornalieri

=====================================

Vorrei che tutti i modal abbiano il pulstante "X" in alto a destra come in http://localhost:8002/manage/bookings/rooms (vedi il div x-show="tableModalOpen") e che possano essere chiusi cliccando fuori dal modal (come è possibile fare in questa stessa vista, dove c'è il div apposito con  @click=closeTableModal()).

Esistono anche modal in div class="o-modal" (ad esempio in http://localhost:8002/manage/customers-orders/create?date=2026-12-02) che dovrebbero avere le stesse funzionalità e comportamento riguardo la chiusura del modal.

===========================================

UTENTI DI TEST

1
info@dalcavaliere1980.de
Diego-Cavaliere!

2
info@witec.gr
Roberto-Witec!



PHP-CS-FIXER
https://medium.com/@theihasan/how-i-use-php-cs-fixer-in-my-laravel-app-599cb51dc762




---> LOCAL CODEX RUN
CODEX_HOME="$(pwd)/.codex" code .

---> PERMISSIONS RESET
docker compose -f docker-compose-dev.yml exec --user root ristopilot-tenant_php chown -R www-data:www-data storage bootstrap/cache


---> TEST RUN
docker compose exec -e APP_ENV=testing -e DB_DATABASE=ristopilot_tenant_testing ristopilot-tenant_php php artisan test 

---> SSH CONNECT
ssh -i /home/toni/.ssh/id_ed25519_apolide ubuntu@148.113.247.226

verbose!!!
ssh -vvv -i /home/toni/.ssh/id_ed25519_apolide ubuntu@148.113.247.226

---> BUILD ASSETS (check docker-compose-dev.yml for commands and container)
docker compose -f docker-compose-dev.yml run --rm npm run build