<?php

namespace App\Custom;

use Str;

trait HasLongAttributes{
  protected $alias;

  public function getAttribute($key)
  {
      $attributes = collect($this->attributes);
      $singularTableName = Str::singular($this->table);

      if ($attributes->has("{$this->table}_{$key}")) {
          return $attributes->get("{$this->table}_{$key}");
      } elseif ($attributes->has("{$singularTableName}_{$key}")) {
          return $this->getAttribute("{$singularTableName}_{$key}");
      } elseif ($this->alias && $attributes->has("{$this->alias}_{$key}")) {
          return $this->getAttribute("{$this->alias}_{$key}");
      }

      return parent::getAttribute($key);
  }
}
