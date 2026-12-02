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


- supervisord (rimozione da compose dev e prod)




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