<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DataTable extends Component
{
    public $config;
    public $ajaxUrl;
    public $title;
    public $columns = [];
    public $paginate = true;
    public $addRow = false;
    public $buttons = [];
    public $tableId;
    public $checkboxCondition;

    public function __construct(
        $config,
        $tableId = 'yajra-datatable',
        $checkboxCondition = null
    ) {
        $this->config = $config;
        $this->ajaxUrl = @$config['ajaxUrl'];
        $this->title = @$config['title'];
        $this->columns = $this->processColumns($config['columns']);
        $this->paginate = isset($config['paginate']) ? $config['paginate'] : true;
        $this->addRow = isset($config['addRow']) ? $config['addRow'] : false;
        $this->buttons = isset($config['buttons']) ? $config['buttons'] : [];
        $this->tableId = $tableId;
        $this->checkboxCondition = $checkboxCondition;
    }

    private function processColumns($columns)
    {
        foreach ($columns as $i => &$column) {

            if (isset($column['name']) && $column['name'] != 'checkbox') {
                if (isset($column['name']) && !isset($column['title'])) {
                    $column['title'] = $column['name'];
                    $column['name'] = $column['data'];
                }
            }

            if ($i == 0) {
                $column['orderable'] = @$column['orderable'] ?? false;
                $column['searchable'] = @$column['searchable'] ?? true;
                $column['className'] = @$column['class'] ?? 'text-center';
            } else {
                $column['orderable'] = @$column['orderable'] ?? true;
                $column['searchable'] = @$column['searchable'] ?? true;
                $column['className'] = @$column['class'] ?? 'text-left';
            }
            // Remove the original 'class' property to avoid conflicts
            unset($column['class']);
        }
        return $columns;
    }

    public function getExportableColumns()
    {
        return array_keys(array_filter($this->columns, fn($column) => isset($column['cetak']) && $column['cetak'] === true));
    }

    public function render()
    {
        return view('components.data-table-clean', [
            'exportableColumns' => $this->getExportableColumns(),
            'checkboxCondition' => $this->checkboxCondition
        ]);
    }
}
