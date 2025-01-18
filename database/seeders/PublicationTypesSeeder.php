<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PublicationTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('publication_types')->insert([
            ['type_en' => 'Journal Article', 'type_sq' => 'Artikull Gazete'],
            ['type_en' => 'Book', 'type_sq' => 'Libër'],
            ['type_en' => 'Book Section', 'type_sq' => 'Seksion Librit'],
            ['type_en' => 'Conference Paper', 'type_sq' => 'Punim Konference'],
            ['type_en' => 'Report', 'type_sq' => 'Raport'],
            ['type_en' => 'Thesis', 'type_sq' => 'Tezë'],
            ['type_en' => 'Dissertation', 'type_sq' => 'Disertacion'],
            ['type_en' => 'Book Chapter', 'type_sq' => 'Kapitull Libri'],
            ['type_en' => 'Technical Report', 'type_sq' => 'Raport Teknik'],
            ['type_en' => 'Paper', 'type_sq' => 'Letër'],
            ['type_en' => 'Working Paper', 'type_sq' => 'Letër e Punuar'],
            ['type_en' => 'Review Article', 'type_sq' => 'Artikull Rishikimi'],
            ['type_en' => 'Dataset', 'type_sq' => 'Set të Dhënash'],
            ['type_en' => 'Patent', 'type_sq' => 'Patentë'],
            ['type_en' => 'Creative Work', 'type_sq' => 'Pune Krijuese'],
            ['type_en' => 'Web Content', 'type_sq' => 'Përmbajtje Webi'],
            ['type_en' => 'Policy Report', 'type_sq' => 'Raport Politike'],
            ['type_en' => 'News Article', 'type_sq' => 'Artikull Lajmi'],
            ['type_en' => 'Editorial', 'type_sq' => 'Editorial'],
            ['type_en' => 'Opinion Piece', 'type_sq' => 'Pjesë Opinioni'],
            ['type_en' => 'Book Review', 'type_sq' => 'Rishikim Libri'],
            ['type_en' => 'Interview', 'type_sq' => 'Intervistë'],
            ['type_en' => 'Press Release', 'type_sq' => 'Njoftim për Shtyp'],
            ['type_en' => 'Podcast', 'type_sq' => 'Podkast'],
            ['type_en' => 'Video Presentation', 'type_sq' => 'Prezantim Video'],
            ['type_en' => 'Webinar', 'type_sq' => 'Webinar'],
            ['type_en' => 'Blog Post', 'type_sq' => 'Postim Blogu'],
            ['type_en' => 'Social Media Post', 'type_sq' => 'Postim në Rrjetet Sociale'],
        ]);
    }
}
