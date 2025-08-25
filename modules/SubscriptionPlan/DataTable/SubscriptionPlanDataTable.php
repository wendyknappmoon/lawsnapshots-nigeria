<?php

namespace Modules\SubscriptionPlan\DataTable;

use Modules\SubscriptionPlan\Entities\SubscriptionPlan;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Support\Str;

class SubscriptionPlanDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn()
            ->editColumn('description', function ($plan) {
                return Str::limit(strip_tags($plan->description), 50, '...');
            })
            ->addColumn('action', function ($plan) {

                return view('subscriptionplan::partials.actions', compact('plan'))->render();
            });
    }

    public function query(SubscriptionPlan $model)
    {
        return $model->newQuery();
    }

    // public function html()
    // {
    //     return $this->builder()
    //         ->setTableId('subscriptionplan-table')  // This must match the table ID in DOM
    //         ->columns($this->getColumns())
    //         ->minifiedAjax()
    //         ->dom('Bfrtip')
    //         ->orderBy(0);
    // }
    public function html()
    {
        return $this->builder()
            ->setTableId('subscriptionplan-table')
            ->setTableAttribute('class', 'table table-hover table-bordered align-top table-sm')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->language([
                'processing' => '<div class="lds-spinner">
                <div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div></div>',
            ])
            ->responsive(true)
            ->selectStyleSingle()
            ->lengthMenu([[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']])
            ->dom("<'row mb-3'<'col-md-4'l><'col-md-4 text-center'B><'col-md-4'f>>rt<'bottom'<'row'<'col-md-6'i><'col-md-6'p>>><'clear'>")
            ->buttons([
                Button::make('csv')
                    ->className('btn btn-secondary buttons-csv buttons-html5 btn-sm prints')
                    ->text('<i class="fa fa-file-csv"></i> CSV')->exportOptions(['columns' => [0, 1, 2, 3, 4, 5]]),
                Button::make('excel')
                    ->className('btn btn-secondary buttons-excel buttons-html5 btn-sm prints')
                    ->text('<i class="fa fa-file-excel"></i> Excel')
                    ->extend('excelHtml5')->exportOptions(['columns' => [0, 1, 2, 3, 4, 5]]),
            ]);
    }
    protected function getColumns()
    {
        return [
            Column::computed('DT_RowIndex')
                ->title('SN')
                ->orderable(false)
                ->searchable(false),
            'title',
            'price',
            'duration_days',
            'description',
            'plan_type',
            'created_at',
            'action' => ['orderable' => false, 'searchable' => false],
        ];
    }

    protected function filename(): string
    {
        return 'SubscriptionPlans_' . date('YmdHis');
    }
}
