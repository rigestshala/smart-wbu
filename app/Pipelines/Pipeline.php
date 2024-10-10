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
  public function run( $initialArgument )
  {

    // $class = get_called_class();
    // $obj = new $class;

    $this->boot();

    if(!is_array($this->steps) || count( $this->steps ) == 0) throw new PipelineEmptyException;

    $res = $initialArgument;

    foreach($this->steps as $index => $step)
    {
      $func = \Str::camel( $step );
      $res = call_user_func([$this, $func], $res);
    }

    return $res;
  }
}
