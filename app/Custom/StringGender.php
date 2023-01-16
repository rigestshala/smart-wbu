<?php

namespace App\Custom;

trait StringGender
{
    public function getStringGenderAttribute()
    {
        if($this->gender === true){
            return "male";
        }else{
            return "female";
        }
    }
}
