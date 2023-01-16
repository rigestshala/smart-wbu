<?php

namespace App\Custom;

trait StringEmploymentType
{
    public function getStringEmploymentTypeAttribute()
    {
        if($this->employment_type === true){
            return "full time";
        }else{
            return "part time";
        }
    }
}
