<?php

use App\Http\Controllers\AdminContratoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpedienteController;
use App\Http\Controllers\FichaMarketingController;
use App\Http\Controllers\FlyerController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LandingPublicaController;
use App\Http\Controllers\MarketingFichaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Landing pages públicas (sin sesión)
Route::get('/p/{landing:slug}', [LandingPublicaController::class, 'mostrar'])->name('landings.publica');
Route::get('/p/{landing:slug}/media/{archivo}', [LandingPublicaController::class, 'media'])->where('archivo', '[A-Za-z0-9._-]+')->name('landings.media');
// Formulario de prospectos: sin CSRF (ver bootstrap/app.php) y con CORS para landings exportadas (Hostinger)
Route::post('/api/landings/{slug}/prospectos', [LandingPublicaController::class, 'registrarProspecto'])
    ->middleware('throttle:10,1')
    ->name('landings.prospecto');
Route::options('/api/landings/{slug}/prospectos', [LandingPublicaController::class, 'opciones']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Módulo de Expedientes (Asesores, Administración y Gerencia)
    Route::get('/expedientes', [ExpedienteController::class, 'index'])->name('expedientes.index');
    Route::get('/expedientes/crear', [ExpedienteController::class, 'create'])->name('expedientes.create');
    Route::post('/expedientes', [ExpedienteController::class, 'store'])->name('expedientes.store');
    Route::get('/expedientes/{expediente}', [ExpedienteController::class, 'show'])->name('expedientes.show');
    Route::post('/expedientes/{expediente}/documentos/{documentoId}', [ExpedienteController::class, 'subirDocumento'])->name('expedientes.subir_doc');
    Route::get('/expedientes/documento/{docId}/ver', [ExpedienteController::class, 'verDocumento'])->name('expedientes.ver_doc');
    Route::post('/expedientes/{expediente}/enviar-revision', [ExpedienteController::class, 'enviarRevision'])->name('expedientes.enviar_revision');

    // Módulo Administrativo (Titulación / Recepción): Solo Contratos Legales
    Route::post('/admin/documentos/{docId}/dictaminar', [AdminContratoController::class, 'dictaminarDocumento'])->name('admin.dictaminar_doc');
    Route::get('/admin/expedientes/{expediente}/contrato-pdf', [AdminContratoController::class, 'descargarPdf'])->name('admin.contrato_pdf');
    Route::get('/admin/expedientes/{expediente}/contrato-word', [AdminContratoController::class, 'descargarWord'])->name('admin.contrato_word');

    // Módulo de Marketing: Fichas Globales y Fichas Técnicas
    Route::get('/marketing/fichas', [MarketingFichaController::class, 'index'])->name('marketing.fichas.index');
    Route::get('/marketing/fichas/{expediente}/editar', [MarketingFichaController::class, 'edit'])->name('marketing.fichas.edit');
    Route::post('/marketing/fichas/{expediente}', [MarketingFichaController::class, 'update'])->name('marketing.fichas.update');
    Route::get('/marketing/fichas/{expediente}/pdf-global', [MarketingFichaController::class, 'descargarFichaGlobal'])->name('marketing.fichas.pdf_global');
    Route::get('/marketing/fichas/{expediente}/pdf-tecnica', [MarketingFichaController::class, 'descargarFichaTecnica'])->name('marketing.fichas.pdf_tecnica');

    // Marketing: Fichas propias capturadas por formulario (independientes de los expedientes)
    Route::prefix('marketing/fichas-propias')->name('marketing.propias.')->controller(FichaMarketingController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/nueva', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{ficha}/editar', 'edit')->name('edit');
        Route::put('/{ficha}', 'update')->name('update');
        Route::delete('/{ficha}', 'destroy')->name('destroy');
        Route::post('/{ficha}/duplicar', 'duplicar')->name('duplicar');
        Route::get('/{ficha}/ficha/{tipo}', 'imprimir')->whereIn('tipo', ['global', 'tecnica'])->name('imprimir');
        Route::get('/{ficha}/foto/{archivo}', 'foto')->where('archivo', '[A-Za-z0-9._-]+')->name('foto');
        Route::get('/{ficha}/mapa', 'mapa')->name('mapa');
    });

    // Marketing: creador de flyers (PNG)
    Route::get('/marketing/flyers', [FlyerController::class, 'index'])->name('marketing.flyers.index');

    // Marketing: creador de landing pages y sus prospectos
    Route::prefix('marketing/landings')->name('marketing.landings.')->controller(LandingController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/nueva', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::post('/desde-ficha/{ficha}', 'desdeFicha')->name('desde_ficha');
        Route::get('/prospectos', 'prospectos')->name('prospectos');
        Route::get('/prospectos/csv', 'prospectosCsv')->name('prospectos_csv');
        Route::get('/{landing}/editar', 'edit')->name('edit');
        Route::put('/{landing}', 'update')->name('update');
        Route::delete('/{landing}', 'destroy')->name('destroy');
        Route::post('/{landing}/duplicar', 'duplicar')->name('duplicar');
        Route::get('/{landing}/vista-previa', 'vistaPrevia')->name('vista_previa');
        Route::get('/{landing}/exportar', 'exportar')->name('exportar');
    });
});