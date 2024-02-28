<?php

namespace App\Console\Commands;

use App\Models\BookLending;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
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
        // $this->createJsonBackup();
        // $this->backUpTables($this->tablesToBackUp);

        try {
            $this->call('migrate:fresh', [
                '--seed' => '',
                '--seeder' => 'BisSeeder',
            ]);

            $this->error('DO NOT FORGET BOOK LENDINGS!');
            // $this->insertDataFromJson();
            // $this->restoreTables($this->tablesToBackUp);
        } catch (\Exception $e) {

            // Restore the tables even if there was an exception
            // $this->insertDataFromJson();
            // $this->restoreTables($this->tablesToBackUp);

            return Command::FAILURE;
        }

        $this->call('newbis:index-datas');

        // If everything was successful, return Command::SUCCESS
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

    // Private function to create a JSON backup
    private function createJsonBackup()
    {
        $data = BookLending::all();

        $json = $data->toJson(JSON_PRETTY_PRINT);

        $filename = 'book_lendings.json';

        $storagePath = storage_path('tmp_dumps');

        // Ensure the directory exists; create it if not
        if (!File::isDirectory($storagePath)) {
            File::makeDirectory($storagePath, 0755, true, true);
        }

        File::put($storagePath . '/' . $filename, $json);
    }

    // Private function to insert data from JSON into the database
    private function insertDataFromJson()
    {
        $jsonFilePath = storage_path('tmp_dumps/book_lendings.json');
        
        $jsonContent = File::get($jsonFilePath);

        // Decode the JSON data into an array
        $jsonData = json_decode($jsonContent, true);

        foreach ($jsonData as $bookLending) {
            BookLending::create($bookLending);
        }

        File::delete($jsonFilePath);
    }
}
