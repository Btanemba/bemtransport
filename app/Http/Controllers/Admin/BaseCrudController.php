<?php

namespace App\Http\Controllers\Admin;

use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\SaveActions\SaveAndBack;

abstract class BaseCrudController extends CrudController
{
    protected function setupConfigurationForCurrentOperation(?string $operation = null)
    {
        parent::setupConfigurationForCurrentOperation($operation);

        $operationName = $operation ?? $this->crud->getCurrentOperation();

        if (in_array($operationName, ['create', 'update'], true)) {
            $saveAndBack = (new SaveAndBack())->toArray();
            $saveAndBack['visible'] = true;
            $this->crud->replaceSaveActions($saveAndBack);
        }
    }
}
