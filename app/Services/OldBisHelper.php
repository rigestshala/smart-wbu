<?php
namespace App\Services;

use App\Models\StudentTranscript;

class OldBisHelper
{
    
  public function get_base28_map(){
    $map = array('p', 'r', '2', '4', 'z', 'b', '6', 'm', 'c', '3', 's', 'h', 'v', '8', 'x', 'w', 'j', 'g', 'n', 'd', 'k', '9', 'f', 'q', '7', 'y', 't', '5');
    return $map;
  }
  
  public function get_random_letters()
    {

        $letters = '';
        $map = $this->get_base28_map();

        for ($i = 0; $i < 12; $i++) {

            $rand = mt_rand(0, 27);
            $letters .= $map[$rand];

            if ($i == 5) {
                $letters .= '.';
            }
        }
        // TODO: use models?
        if( StudentTranscript::where('transcript_key', $letters)->count() > 0 )
        {
            return $this->get_random_letters();
        } else {
            return $letters;
        }
    }

}