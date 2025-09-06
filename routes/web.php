<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FacultyController;
Route::get('/menuteacherlist', [FacultyController::class, 'menuteacherlist']);

Route::view('/sample', 'sample');
Route::view('/subjectadd', 'subjectadd');
Route::view('/classadd', 'classadd');

Route::get('/classlist', [FacultyController::class, 'classlist']);
Route::get('/classdelete/{id}', [FacultyController::class, 'classdelete']);
Route::post('/classinsert', [FacultyController::class, 'classinsert']);
Route::get('/classedit/{id}', [FacultyController::class, 'classedit']); 
Route::post('/classupdate', [FacultyController::class, 'classupdate']);

Route::get('/teacheradd', [FacultyController::class, 'create']);
Route::get('/teacherdelete/{id}', [FacultyController::class, 'teacherdelete']);
Route::get('/teacherlist', [FacultyController::class, 'teacherlist']);
Route::post('/teacherinsert', [FacultyController::class, 'teacherinsert']);

Route::post('/subjectinsert', [FacultyController::class, 'subjectinsert']);
Route::get('/subjectedit/{id}', [FacultyController::class, 'subjectedit']); 
Route::post('/subjectupdate', [FacultyController::class, 'subjectupdate']); 
Route::get('/subjectdelete/{id}', [FacultyController::class, 'subjectdelete']);
Route::get('/subjectlist', [FacultyController::class, 'subjectlist']);