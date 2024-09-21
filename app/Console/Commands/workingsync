<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class SyncDatabasesCommand extends Command
{
    protected $signature = 'sync:databases';
    protected $description = 'Synchronize local and remote databases';

    public function handle()
    {
        $localDB = DB::connection('mysql_local');
        $remoteDB = DB::connection('mysql_remote');

        // Tables to synchronize
        $tablesToSync = ['categories', 'foods', 'employees', 'orders', 'order_details', 'users', 'payments', 'tags', 'food_tag'];

        foreach ($tablesToSync as $table) {
            $this->info("Synchronizing table $table...");

            // Sync Local to Remote
            $this->syncLocalToRemote($localDB, $remoteDB, $table);

            // Sync Remote to Local
            $this->syncRemoteToLocal($localDB, $remoteDB, $table);
        }

        $this->info('Database synchronization completed successfully.');
        return 0;
    }

    private function syncLocalToRemote($localDB, $remoteDB, $table)
    {
        // Fetch all records from the local database
        $localData = $localDB->table($table)->get();

        foreach ($localData as $localRow) {
            $remoteRow = $remoteDB->table($table)->where('id', $localRow->id)->first();

            if ($remoteRow) {
                // If records exist in both, check if timestamps differ
                if ($this->hasDifferentDates($localRow, $remoteRow)) {
                    try {
                        // Update the remote database with the local data
                        $remoteDB->table($table)->where('id', $localRow->id)->update((array)$localRow);
                        $this->info("Updated record with ID {$localRow->id} in remote database for table $table.");
                    } catch (QueryException $e) {
                        $this->error("Error updating remote data for table $table: " . $e->getMessage());
                    }
                }
            } else {
                // Insert the local data into the remote database if it doesn't exist
                try {
                    $remoteDB->table($table)->insert((array)$localRow);
                    $this->info("Inserted record with ID {$localRow->id} into remote database for table $table.");
                } catch (QueryException $e) {
                    $this->error("Error inserting local data into remote database for table $table: " . $e->getMessage());
                }
            }
        }
    }

    private function syncRemoteToLocal($localDB, $remoteDB, $table)
    {
        // Fetch all records from the remote database
        $remoteData = $remoteDB->table($table)->get();

        foreach ($remoteData as $remoteRow) {
            $localRow = $localDB->table($table)->where('id', $remoteRow->id)->first();

            if ($localRow) {
                // If records exist in both, check if timestamps differ
                if ($this->hasDifferentDates($remoteRow, $localRow)) {
                    try {
                        // Update the local database with the remote data
                        $localDB->table($table)->where('id', $remoteRow->id)->update((array)$remoteRow);
                        $this->info("Updated record with ID {$remoteRow->id} in local database for table $table.");
                    } catch (QueryException $e) {
                        $this->error("Error updating local data for table $table: " . $e->getMessage());
                    }
                }
            } else {
                // Insert the remote data into the local database if it doesn't exist
                try {
                    $localDB->table($table)->insert((array)$remoteRow);
                    $this->info("Inserted record with ID {$remoteRow->id} into local database for table $table.");
                } catch (QueryException $e) {
                    $this->error("Error inserting remote data into local database for table $table: " . $e->getMessage());
                }
            }
        }
    }

    private function hasDifferentDates($record1, $record2)
    {
        return ($record1->updated_at !== $record2->updated_at || $record1->created_at !== $record2->created_at);
    }
}
