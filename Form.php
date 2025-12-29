<?php

declare (strict_types=1);

namespace app;

class Form
{
    private array $fields = [
        'tipo',
        'combinacoes',
        'valor',
        'anagrama',
    ];
    
    private array $values;

    public function __construct()
    {
        foreach ($this->fields as $field) {
            if (in_array($field, $this->fields)) {
                $this->values[$field] = $_GET[$field] ?? null ;
            }
        }
    }

    public function __get($name)
    {
        return $this->values[$name] ?? null;
    }
}
