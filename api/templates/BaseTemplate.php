<?php

namespace api\templates;

abstract class BaseTemplate
{
    protected $model;
    protected $result = [];

    public function __construct($model)
    {
        $this->model = $model;
    }

    public function getAsArray()
    {
        $this->prepareResult();

        return $this->result;
    }

    abstract protected function prepareResult();
}
