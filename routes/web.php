<?php



use App\Http\Controllers\CrudGeneratorController;
use App\Http\Controllers\GeneralSettingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;
use App\Http\Middleware\TrackUserActivity;
use App\Models\User;


Auth::routes();

// frontend routes



// ✅ All admin routes grouped here
Route::prefix('admin') ->as('admin.')->middleware(['auth', TrackUserActivity::class])->group(function () {

    Broadcast::routes(['middleware' => ['auth']]);

Route::get('logout',function(){
    Auth::logout();
    return redirect('/');
});

    // include crud.php with admin prefix
    require base_path('routes/crud.php');

    Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');
    Route::get('/clear-cache', [App\Http\Controllers\HomeController::class, 'clearCache'])->name('clear-cache');

    Route::middleware(['auth',TrackUserActivity::class])->group(function () {
        Route::resource('roles', RoleController::class);
        Route::resource('permissions', PermissionController::class);
        Route::resource('users', UserController::class);
        Route::resource('menus', MenuController::class);
        Route::resource('profile', ProfileController::class)->only('index','store');
        Route::resource('general-settings', GeneralSettingController::class)->only('index','store');

        Route::get('user/{id}/map', [HomeController::class, 'showMap'])->name('user.map');

        Route::get('/create-storage-link', function () {
            $target = storage_path('app/public');
            $link = public_path('storage');

            if (file_exists($link)) {
                return 'Storage link already exists.';
            }

            File::link($target, $link);
            return 'Storage link created successfully.';
        });

    });

    
});
