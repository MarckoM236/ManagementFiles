<?php

$routes = ['/' => ['GET','HomeController@index']];
$routes['/documents'] = ['GET','DocumentController@index','Auth'];
$routes['/create'] = ['GET', 'DocumentController@create','Auth'];
$routes['/store'] = ['POST', 'DocumentController@store','Auth'];
$routes['/edit'] = ['GET', 'DocumentController@edit','Auth'];
$routes['/update'] = ['POST', 'DocumentController@update','Auth'];
$routes['/delete'] = ['GET', 'DocumentController@delete','Auth'];
$routes['/download'] = ['GET', 'DocumentController@downloadDocument','Auth'];
$routes['/view'] = ['GET', 'DocumentController@viewDocument','Auth'];

$routes['/allCategories'] = ['GET', 'CategoryController@index','Auth'];
$routes['/categoryCreate'] = ['GET', 'CategoryController@create','Auth'];
$routes['/categoryStore'] = ['POST', 'CategoryController@store','Auth'];
$routes['/categoryEdit'] = ['GET', 'CategoryController@edit','Auth'];
$routes['/categoryUpdate'] = ['POST', 'CategoryController@update','Auth'];
$routes['/categoryDelete'] = ['GET', 'CategoryController@delete','Auth'];

$routes['/allUsers'] = ['GET', 'UserController@index','Auth'];
$routes['/userCreate'] = ['GET', 'UserController@create','Auth'];
$routes['/userStore'] = ['POST', 'UserController@store','Auth'];
$routes['/userEdit'] = ['GET', 'UserController@edit','Auth'];
$routes['/userUpdate'] = ['POST', 'UserController@update','Auth'];
$routes['/userDelete'] = ['GET', 'UserController@delete','Auth'];

$routes['/register'] = ['GET', 'AuthController@register','Guest'];
$routes['/registerStore'] = ['POST', 'AuthController@registerStore','Guest'];
$routes['/login'] = ['GET', 'AuthController@login','Guest'];
$routes['/postLogin'] = ['POST', 'AuthController@postLogin','Guest'];
$routes['/logout'] = ['GET', 'AuthController@logout','Auth'];
$routes['/profile'] = ['GET', 'AuthController@getProfile','Auth'];
$routes['/profileUpdate'] = ['POST', 'AuthController@updateProfile','Auth'];
