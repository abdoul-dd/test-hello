FROM serversideup/php:8.4-fpm-nginx

# Passer en root pour installer les dépendances et copier les fichiers
USER root

# Copier le projet Laravel dans le dossier web par défaut de l'image
COPY .. /var/www/html

# Installer les dépendances Composer sans les outils de développement
RUN composer install --no-dev --optimize-autoloader --working-dir=/var/www/html

# Donner les droits à l'utilisateur www-data (utilisé par Nginx/PHP-FPM)
RUN chown -R www-data:www-data /var/www/html

# Revenir à l'utilisateur non-root sécurisé
USER www-data

# Mettre en cache la config avec les variables Render puis démarrer Nginx + PHP-FPM
CMD ["sh", "-c", "php artisan config:cache && php artisan route:cache && php artisan view:cache && /entrypoint"]

# espace entre CMD et [] -> CMD [""] et "sh", "-c" pour éxecute plusieurs commande sue une ligne
