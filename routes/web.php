<?php

use App\Http\Controllers\ContactControllers;
use App\Http\Controllers\JobControllers;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    $h = "active";
    $ab = $b = $j = $e = $c = $m = "";
    $title = "Building Africa's industrial future";

    return view('index', compact('h', 'ab', 'b', 'j', 'e', 'c', 'm', 'title'));
})->name('home');
Route::get('/about', function () {
    $h = $b = $j = $e = $c = $m = "";
    $ab = "active";
    $title = "About Opaia - OPAIA GROUP";
    return view('opaia.about', compact('h', 'ab', 'b', 'j', 'e', 'c', 'm', 'title'));
})->name('about');

Route::get('/business', function () {
    $h = $b = $j = $e = $c = $ab = $m = "";
    $b = "active";
    $title = "Business Units - OPAIA GROUP";
    return view('opaia.business', compact('h', 'ab', 'b', 'j', 'e', 'c', 'm', 'title'));
})->name('business');

Route::get('/job', function () {
    $h = $b = $m = $e = $c = $ab = "";
    $j = "active";
    $title = "Job Opportunities - OPAIA GROUP";
    return view('opaia.job', compact('h', 'ab', 'b', 'j', 'e', 'c', 'm', 'title'));
})->name('job');

Route::get('/esg', function () {
    $h = $b = $m = $j = $c = $ab = "";
    $e = "active";
    $title = "ESG - OPAIA GROUP";
    return view('opaia.esg', compact('h', 'ab', 'b', 'j', 'e', 'c', 'm', 'title'));
})->name('esg');

Route::get('/news-media', function () {
    $h = $b = $e = $j = $c = $ab = "";
    $m = "active";
    $title = "Media & News - OPAIA GROUP";
    return view('opaia.media', compact('h', 'ab', 'b', 'j', 'e', 'c', 'm', 'title'));
})->name('media');

Route::get('/contact', function () {
    $h = $b = $e = $j = $m = $ab = "";
    $c = "active";
    $title = "Contact - OPAIA GROUP";
    return view('opaia.contact', compact('h', 'ab', 'b', 'j', 'e', 'c', 'm', 'title'));
})->name('contact');

Route::group(['prefix' => 'business'], function () {
    $h = $b = $j = $e = $c = $ab = $m = "";
    $b = "active";

    Route::get('/fertilizer', function () {
        $title = "Opaia Fertilizer";
        $h = $b = $j = $e = $c = $ab = $m = "";
        $b = "active";
        return view('opaia.business.fertilizer', compact('h', 'ab', 'b', 'j', 'e', 'c', 'm', 'title'));
    })->name('business.fert');

    Route::get('/motors', function () {
        $title = "Opaia Motors";
        $h = $b = $j = $e = $c = $ab = $m = "";
        $b = "active";
        return view('opaia.business.motors', compact('h', 'ab', 'b', 'j', 'e', 'c', 'm', 'title'));
    })->name('business.motor');

    Route::get('/engineering&construction', function () {
        $title = "Opaia Engineering and Construction";
        $h = $b = $j = $e = $c = $ab = $m = "";
        $b = "active";
        return view('opaia.business.construction', compact('h', 'ab', 'b', 'j', 'e', 'c', 'm', 'title'));
    })->name('business.construction');

    Route::get('/mining', function () {
        $title = "Opaia Mining";
        $h = $b = $j = $e = $c = $ab = $m = "";
        $b = "active";
        return view('opaia.business.mining', compact('h', 'ab', 'b', 'j', 'e', 'c', 'm', 'title'));
    })->name('business.mining');

    Route::get('/finance', function () {
        $title = "Opaia Finance";
        $h = $b = $j = $e = $c = $ab = $m = "";
        $b = "active";
        return view('opaia.business.finance', compact('h', 'ab', 'b', 'j', 'e', 'c', 'm', 'title'));
    })->name('business.finance');
});


Route::POST('/candidatura', [ContactControllers::class, 'apply']);
Route::POST('/message', [ContactControllers::class, 'send']);
