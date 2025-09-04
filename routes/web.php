<?php

use Illuminate\Support\Facades\Route;

Route::get('/',function(){
    return 'hello';
});

Route::get('/login',function(){
    return 'hello login';
});

Route::get('/page/1',function(){
    return 'first page';
});

Route::get('{n}',function($n){
    return 'Je suis la page'.' '.$n.'!';
});

Route::get('/contact',function(){
    return "C'est moi le contact";
});

Route::get('/test/{param}',function($param){
    return view('welcome', ['param'=> $param]);
});

Route::view('test','welcome');

Route::get('/formation/{formation}/filiere/{filiere}/groupe/{groupe}/satagiaire/{stagiaire}',function($formation,$filiere,$groupe,$stagiaire){
    return 'Formation: $formation,Filiere: $filiere,Groupe: $groupe,Stagiaire: $stagiaire';
});
