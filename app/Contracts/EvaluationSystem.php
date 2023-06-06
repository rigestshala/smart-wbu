<?php

namespace App\Contracts;

interface EvaluationSystem
{
  public function grade($model);
}