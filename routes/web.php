<?php
use App\Http\Controllers\CareerController;
use Illuminate\Support\Facades\Route;
Route::get('/',fn()=>redirect()->route('game'))->name('home');
Route::post('/careers',[CareerController::class,'store'])->name('careers.store');
Route::get('/careers/{career}/world',fn(int $career)=>redirect()->route('career.match',$career))->whereNumber('career')->name('career.world');
Route::get('/careers/{career}/match',[CareerController::class,'match'])->whereNumber('career')->name('career.match');
Route::post('/careers/{career}/players/{player}/promote',[CareerController::class,'promote'])->whereNumber('career')->whereNumber('player')->name('career.promote');
Route::post('/careers/{career}/players/{player}/talk',[CareerController::class,'talk'])->whereNumber('career')->whereNumber('player')->name('career.talk');
Route::post('/careers/{career}/training',[CareerController::class,'train'])->whereNumber('career')->name('career.training');
Route::get('/game',fn()=>view('game'))->name('game');
