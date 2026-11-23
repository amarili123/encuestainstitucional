<?php
use App\Http\Controllers\Admin\EncuestaController as AdminEncuestaController;/* se agrega */
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EncuestaController;/* se agrega */
use App\Http\Controllers\Admin\ResultadosController;/* se agrega */

/*   
Route::get('/', function () {
    return view('index');
}); */

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
 
            /*Rutas para el formulario index */
Route::get('/',[EncuestaController::class, 'index'])
 ->name('index');
              /* ruta para guardar las respuestas de la encuesta */
Route::post('/encuesta', [EncuestaController::class, 'store'])
 ->name('encuesta.store');
            /* ruta para ver la pagina de agradecimiento */
Route::view('/gracias', 'gracias')
 ->name('gracias');

    /* Panel administrativo de las encuestas*/
Route::middleware(['auth',])->name('admin.')->group(function(){
    /* ruta para gestionar encuesta */
    Route::resource('encuestas', AdminEncuestaController::class);
   /* ruta pra activar encuesta */
    Route::patch('encuesta/{encuesta}/activar',[AdminEncuestaController::class, 'activar']
    )->name('encuestas.activar');
     /* ruta para desactivar encuesta */
    Route::patch('encuesta/{encuesta}/desactivar',[AdminEncuestaController::class, 'desactivar']
    )->name('encuestas.desactivar');
    /* ruta para ver los resultados de la encuesta */
    // Route::get('/resultados',[ResultadosController::class, 'index'])->name('resultados.index');
 });