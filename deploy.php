<?php
namespace Deployer;

require 'recipe/laravel.php';

// Nom del projecte
set('application', 'todo');

// Repositori d'on Deployer clona el codi al servidor
set('repository', 'https://github.com/avalerobatoi/todo.git');
set('branch', 'main');

// Versions que es guarden a releases/ (per poder fer rollback)
set('keep_releases', 5);

// Heretat de la recepta laravel: shared_dirs = storage, shared_files = .env,
// writable_dirs = bootstrap/cache i storage/*

// Servidor de desplegament
host('deployer.cipfpbatoi.es')
    ->set('hostname', '10.170.104.168')
    ->set('remote_user', 'sa04-deployer')
    ->set('identity_file', '~/.ssh/id_ed25519')
    ->set('deploy_path', '/var/www/es-cipfpbatoi-deployer/html');

// Reinici de php-fpm per buidar l'OPcache després de canviar el symlink current
task('reload:php-fpm', function () {
    run('sudo /usr/bin/systemctl restart php8.5-fpm');
})->desc('Reinicia php-fpm');

after('deploy', 'reload:php-fpm');

// Si el desplegament falla, desbloquegem per poder tornar a provar
after('deploy:failed', 'deploy:unlock');
