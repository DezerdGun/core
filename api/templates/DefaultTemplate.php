<?php
namespace api\templates;

class DefaultTemplate extends BaseTemplate
{
    protected function prepareResult()
    {
        $model = $this->model;
        $this->result = $model->attributes;
    }
}

