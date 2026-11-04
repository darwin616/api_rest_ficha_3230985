<?php

use App\Http\Controllers\TrimestreController;
use Illuminate\Support\Facades\Route;

Route::prefix("v1")->group(function () {
    Route::apiResource("/trimestres", TrimestreController::class);
    Route::get("/trimestres/vigencia/{vigencia_id}", [TrimestreController::class, "getByVigencia"]);
    Route::get("/trimestres/nombre/{nombre}", [TrimestreController::class, "findByName"]);
    Route::get("/trimestres/numero/{numero}", [TrimestreController::class, "getByNumero"]);
    Route::get("/trimestres/fecha_inicio/{fecha_inicio}", [TrimestreController::class, "findByFechaInicio"]);
    Route::get("/trimestres/fecha_fin/{fecha_fin}", [TrimestreController::class, "findByFechaFin"]);
});
