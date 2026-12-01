<?php

return [
    'dashboard' => [
        ['label' => 'Dashboard', 'route' => 'dashboard'],
    ],

    'expense.categories.index' => [
        ['label' => 'Expenses', 'route' => 'expense.index'],
        ['label' => 'Categories'],
    ],

    'expenses.create' => [
        ['label' => 'Expenses', 'route' => 'expenses.index'],
        ['label' => 'Categories', 'route' => 'expenses.categories.index'],
        ['label' => 'New Category'],
    ],
];
