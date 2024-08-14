<?php

namespace App\Pipelines;
use App\Exceptions\PipelineEmptyException;

class Pipeline
{
  protected $steps = [];

  public function boot()
  {

  }

  /**
   * Spawn a new instance of the child class run all the steps
   * one by one by passing the return of one to the other.
   * 
   * @return mixed 
   */
  public static function run( $initialArgument )
  {

    $class = get_called_class();
    $obj = new $class;

    $obj->boot();

    if(!is_array($obj->steps) || count( $obj->steps ) == 0) throw new PipelineEmptyException;

    $res = $initialArgument;

    foreach($obj->steps as $index => $step)
    {
      $func = \Str::camel( $step );
      $res = call_user_func([$obj, $func], $res);
    }

    return $res;
  }
}
