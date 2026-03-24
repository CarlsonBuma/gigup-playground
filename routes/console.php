<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schedule;

/**
 ** Backup scheduler
 *  https://laravel.com/docs/12.x/scheduling
 *      > list scheduler: php artisan schedule:list
 *      > run scheduler: php artisan schedule:run
 *      > simulate scheduler: php artisan schedule:work
 * 
 ** Backup Manager - incl. System E-Mail Notification
 *  https://spatie.be/docs/laravel-backup/v9/
 *      > Run Backup: ref. Schedule::exect('COMAND')
 *      > Ref.: "/config/backup.php"
 *      > Ref.: .env - APP_NOTIFICATION_MAIL
 * 
 ** Disable Scheduler
 *  If no additional app scheduleres are needed
 *      > set .env-attributes <BACKUP> to FLASE
 *      > Ref.: "/config/backup.php"
 * 
 ** Testing
 *      > php artisan backup:clean
 *      > php artisan backup:run --only-db --only-to-disk=backup_db
 *  
 */
if(config('backup.allow_db_scheduler')) {

    // Clean Backup - Default Policies
    Schedule::exec('php artisan backup:clean')
        ->daily()->at('04:00')
        ->onFailure(function () {
            Log::channel('backup')->info('[Backup] ERROR backup:clean at ' . now());
        })
        ->after(function () {
            Log::channel('backup')->info('[Backup] Completed backup:clean at ' . now());
        });

    // Stores only Database
    Schedule::exec('php artisan backup:run --only-db --only-to-disk=backup_db')
        ->daily()->at('05:00')
        ->onFailure(function () {
            Log::channel('backup')->info('[Backup] ERROR backup:run at  ' . now());
        })
        ->after(function () {
            Log::channel('backup')->info('[Backup] Completed backup:run at ' . now());
        });
}
