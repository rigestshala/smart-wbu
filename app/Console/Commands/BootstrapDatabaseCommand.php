<?php

namespace App\Console\Commands;

use App\Models\BookLending;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BootstrapDatabaseCommand extends Command
{
    protected $tmpDirectoryName = 'tmp_dumps';
    
    protected $tablesToBackUp = ['student_card_applications', 'study_program_languages'];

    protected $signature = 'newbis:sync-db';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set up the database for BIS';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $bookLendings = BookLending::all()->toArray();
       
        $this->backUpTables($this->tablesToBackUp);
        $this->call('migrate:fresh', [
            '--seed' => '',
            '--seeder' => 'BisSeeder',
        ]);

        foreach ($bookLendings as $key => $bookLending) {
            BookLending::create($bookLending);
        }

        $this->restoreTables($this->tablesToBackUp);

        $this->call('newbis:index-datas');
        return Command::SUCCESS;
    }

    public function backUpTables($tables)
    {
        $this->info('Backing up "' . implode(', ', $tables) . '"');

        $errors = [];
        $this->withProgressBar($tables, function($table) use ($errors) {
            if(\Schema::hasTable($table))
            {
                $this->stashTable($table);
            }
            else {
                $errors[] = "Table {$table} does not exist to back up";
            }
        });

        foreach($errors as $error) {
            $this->error($error);
        }
    }

    public function restoreTables($tables)
    {
        foreach($tables as $table) {
            if (\Schema::hasTable('students')) {
                \DB::table($table)->truncate();
            }

            $this->unstashTable($table);
        }
    }

    private function stashTable($table)
    {
        $path = storage_path($this->tmpDirectoryName);

        if(!is_dir($path)) mkdir($path, 0777, true);

        return \DB::connection()
            ->getPdo()
            ->pgsqlCopyToFile( $table , storage_path("{$this->tmpDirectoryName}/{$table}.dump"));

    }

    private function unstashTable($table)
    {
        $dataPath = storage_path("{$this->tmpDirectoryName}/{$table}.dump");
        \DB::connection()
            ->getPdo()
            ->pgsqlCopyFromFile($table, $dataPath);
        
            
            unlink($dataPath);
        $this->removeEmptyDirectory(storage_path($this->tmpDirectoryName));
    }

    private function removeEmptyDirectory($dir)
    {
        $FileSystem = new Filesystem();
      
        $isEmpty = empty($FileSystem->files($dir));

        if($isEmpty) rmdir($dir);
    }
}
