<?php
$routes = [
    '' => 'DashboardController@index',
    'dashboard' => 'DashboardController@index',
    
    // Auth routes (signup removed, login only)
    'auth/login' => 'AuthController@login',
    'auth/login-process' => 'AuthController@loginProcess',
    'auth/logout' => 'AuthController@logout',
    
    // Product routes
    'products' => 'ProductController@index',
    'products/create' => 'ProductController@create',
    'products/store' => 'ProductController@store',
    'products/edit' => 'ProductController@edit',
    'products/update' => 'ProductController@update',
    'products/delete' => 'ProductController@delete',
    'products/search' => 'ProductController@search',
    'products/low-stock' => 'ProductController@lowStock',
    'products/upload-image' => 'ProductController@uploadImage',
    
    // Supplier routes
    'suppliers' => 'SupplierController@index',
    'suppliers/create' => 'SupplierController@create',
    'suppliers/store' => 'SupplierController@store',
    'suppliers/edit' => 'SupplierController@edit',
    'suppliers/update' => 'SupplierController@update',
    'suppliers/delete' => 'SupplierController@delete',
    'suppliers/list' => 'SupplierController@getList',
    'suppliers/upload-image' => 'SupplierController@uploadImage',
    
    // Category routes
    'categories' => 'CategoryController@index',
    'categories/create' => 'CategoryController@create',
    'categories/store' => 'CategoryController@store',
    'categories/edit' => 'CategoryController@edit',
    'categories/update' => 'CategoryController@update',
    'categories/delete' => 'CategoryController@delete',
    'categories/list' => 'CategoryController@getList',
];

return $routes;
?>