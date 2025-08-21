<?php

namespace App\Enums\ViewPaths\Vendor;

enum Category
{
    const LIST = [
        URI => 'view',
        VIEW => 'vendor-views.category.view'
    ];
    const ADD = [
        URI => 'add-new',
        VIEW => ''
    ];
    const UPDATE = [
        URI => 'update/{id}',
        VIEW => 'vendor-views.category.category-edit'
    ];
    const DELETE = [
        URI => 'delete',
        VIEW => ''
    ];
    const STATUS = [
        URI => 'status',
        VIEW => ''
    ];
    const EXPORT = [
        URI => 'export',
        VIEW => ''
    ];

}
