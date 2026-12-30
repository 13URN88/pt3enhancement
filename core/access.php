<?php

function rolesForRoute(string $controller, string $action): ?array
{
    $both = ['staff', 'admin'];
    $admin = ['admin'];
    $crud = ['index', 'save', 'edit', 'update', 'delete'];

    $routes = [
        '' => ['index' => $admin], // The root URL currently serves Home/Dashboard.
        'productcontroller' => [
            'index' => $both,
            'details' => $both,
        ] + array_fill_keys(['save', 'edit', 'update', 'delete'], $admin),
        'staffcontroller' => array_fill_keys($crud, $admin),
        'customercontroller' => array_fill_keys($crud, $admin),
        'ordercontroller' => array_fill_keys($crud, $both) + ['invoice' => $both],
        'orderdetailcontroller' => array_fill_keys($crud, $both),
        'authcontroller' => ['logout' => $both],
    ];

    return $routes[$controller][$action] ?? null;
}