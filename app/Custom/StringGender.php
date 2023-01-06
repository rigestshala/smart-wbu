<?php

namespace App\Custom;

trait StringGender
{
    public function getStringGenderAttribute()
    {
        if($this->gender == 1){
            return "male";
        }else{
            return "female";
        }
    }
}
