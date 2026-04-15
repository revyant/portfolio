<?php

use App\Http\Controllers\ContactSubmissionController;
use App\Models\ContactSubmission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/

Route::view('/', 'pages.home', [
    'title' => 'Elizah Co. | Web Designer & Developer',
])->name('home');

Route::post('/contact', [ContactSubmissionController::class, 'store'])
    ->name('contact.submit');

/*
|--------------------------------------------------------------------------
| Admin login
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');

Route::post('/admin/login', function (Request $request) {

    $user = User::where('email', $request->input('email'))->first();

    if ($user && Hash::check($request->input('password'), $user->password)) {
        session(['admin_logged_in' => true]);
        return redirect('/admin');
    }

    return back()->with('error', 'Invalid login');
});

/*
|--------------------------------------------------------------------------
| Protected admin routes
|--------------------------------------------------------------------------
*/

Route::middleware('admin')->group(function () {

    Route::get('/admin', function () {
        $submissions = ContactSubmission::latest()->get();
        return view('admin.index', compact('submissions'));
    });

    Route::delete('/admin/{id}', function ($id) {
        ContactSubmission::findOrFail($id)->delete();
        return redirect('/admin');
    })->name('admin.delete');

});
