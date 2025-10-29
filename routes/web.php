<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\language\LanguageController;
use App\Http\Controllers\pages\HomePage;
use App\Http\Controllers\pages\Page2;
use App\Http\Controllers\pages\MiscError;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\authentications\RegisterBasic;

//remove Q1
Route::get('/admin/dashboard', function() {
    return view('admin.dashboard');})->name('dashboard');


Route::get('/client/dashboard', function () {
    return view('client.dashboard');})->name('dashboard');


Route::get('/client/permission', function () {
    return view('client.permission');})->name('permission');
Route::get('/client/resetPassword', function () {
    return view('client.resetPassword');})->name('resetPassword');    
Route::get('/client/profile', function () {
    return view('client.profile');})->name('profile');
Route::get('/client/setReminder', function () {
    return view('client.setReminder');})->name('setReminder');
Route::get('/client/trigger', function () {
    return view('client.trigger');})->name('trigger');


Route::get('/client/billing', function () {
    return view('client.billing');})->name('billing');
Route::get('/client/invoice', function () {
    return view('client.invoice');})->name('invoice');
Route::get('/client/notification', function () {
    return view('client.notification');})->name('notification');
Route::get('/client/security', function () {
    return view('client.security');})->name('security');
Route::get('/client/developer', function () {
    return view('client.developer');})->name('developer');
Route::get('/client/api', function () {
    return view('client.api');})->name('api');



//verticalAdmin
Route::get('/client/registerClient', function () {
    return view('client.registerClient');})->name('registerClient');

Route::get('/client/engagementAdmin', function () {
    return view('client.engagementAdmin');})->name('engagementAdmin');

Route::get('/client/apiAdmin', function () {
    return view('client.apiAdmin');})->name('apiAdmin');

Route::get('/client/auditAdmin', function () {
    return view('client.auditAdmin');})->name('auditAdmin');

Route::get('/client/permissionAdmin', function () {
    return view('client.permissionAdmin');})->name('permissionAdmin');

Route::get('/client/roleBase', function () {
    return view('client.roleBase');})->name('roleBase');











    // Main Page Route
Route::get('/dashboard', [HomePage::class, 'index'])->name('page');
Route::get('/page-2', [Page2::class, 'index'])->name('pages-page-2');

// locale
Route::get('/lang/{locale}', [LanguageController::class, 'swap']);
Route::get('/pages/misc-error', [MiscError::class, 'index'])->name('pages-misc-error');

// authentication
Route::get('/auth/login-basic', [LoginBasic::class, 'index'])->name('auth-login-basic');
Route::get('/auth/register-basic', [RegisterBasic::class, 'index'])->name('auth-register-basic');
