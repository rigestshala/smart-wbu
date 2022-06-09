<?php

namespace App\Custom;

trait IsOrderedById
{
    protected static function booted()
    {
        static::addGlobalScope('orderById', function($builder){
            $builder->orderBy('id');
        });
    }
}