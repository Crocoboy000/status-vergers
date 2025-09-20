<?php
namespace Deployer;


require 'recipe/common.php';

// Config

set('repository', 'git@github.com:username/repository.git');

add('shared_files', [
    '.env'
]);

add('shared_dirs', [
    'storage',
    'public/uploads'
]);

add('writable_dirs', [
    'storage',
    'public/uploads'
]);

// Hosts

host('production')
    ->setHostname('your-server.com')
    ->setRemoteUser('deployer')
    ->setDeployPath('/var/www/app');

// Hooks

after('deploy:failed', 'deploy:unlock');
