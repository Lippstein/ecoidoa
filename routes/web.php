<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UsersDataFlex\UsersDataFlexController;
use App\Http\Controllers\Users\UserController;
use App\Http\Controllers\Habitats\HabitatController;
use App\Http\Controllers\Niches\NicheController;
use App\Http\Controllers\Terms\TesauroController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\EvaluationRequestController;


// Formulário de login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Formulário de registro
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Formulário de "esqueceu a senha"
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

// Formulário para redefinir a senha (link enviado por email)
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

Route::get('/', function () {
    $habitats = \App\Models\Habitat::select('id','habitat','habitat_data')->get();
    return view('welcome', compact('habitats')); // ou qualquer view que desejar
});

Route::get('/welcome', function () {
    $habitats = \App\Models\Habitat::select('id','habitat','habitat_data')->get();
    return view('welcome', compact('habitats')); // ou qualquer view que desejar
})->name('welcome');

Route::view('/nead', 'nead.index')->name('nead.show');
Route::view('/rateio', 'rateio.index')->name('rateio.show');
Route::view('/darcyvargas', 'darcyvargas.index')->name('darcyvargas.show');

Route::middleware(['auth', 'verified'])->group(function () {
    // Rota de dashboard protegida
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    Route::get('/avaliacoes', [EvaluationRequestController::class, 'index'])->name('evaluations.index');
    Route::post('/avaliacoes/solicitar-inicio', [EvaluationRequestController::class, 'store'])->name('evaluations.store');
    Route::get('/avaliacoes/solicitacoes', [EvaluationRequestController::class, 'requests'])->name('evaluations.requests');
    Route::post('/avaliacoes/{id}/autorizar-inicio', [EvaluationRequestController::class, 'authorizeStart'])->name('evaluations.authorize-start');
    Route::post('/avaliacoes/{id}/solicitar-encerramento', [EvaluationRequestController::class, 'requestFinish'])->name('evaluations.request-finish');
    Route::post('/avaliacoes/{id}/finalizar', [EvaluationRequestController::class, 'finalize'])->name('evaluations.finalize');

    // Formulário de escolha de nicho
    Route::get('/habitats_niches', [UsersDataFlexController::class, 'showHabitatsNichesForm'])->name('habitats_niches.show');
    Route::post('/habitats_niches', [UsersDataFlexController::class, 'saveHabitatsNiches'])->name('habitats_niches.save');

    Route::get('/users/users_list/{user_filter?}', [UserController::class, 'listUsersForm'])->name('users_list.show');
    Route::get('/users/users_create', [UserController::class, 'addUsersForm'])->name('users_create.show');
    Route::post('/users/users_create', [UserController::class, 'storeUsersForm'])->name('users_create.store');
    Route::get('/users/users_show/{id}', [UserController::class, 'showUsersForm'])->name('users_show.show');
    Route::get('/users/users_edit/{id}', [UserController::class, 'editUsersForm'])->name('users_edit.show');
    Route::get('/users/users_edit_neejacpdv/{id}/{niche_id}', [UserController::class, 'editUsersEnrollmentForm'])->name('users_edit_neejacpdv.show');
    Route::get('/users/users_edit_ufcspa5/{id}/{niche_id}', [UserController::class, 'editUsersConcourseForm'])->name('users_edit_ufcspa5.show');

    Route::put('/users/users_update/{id}', [UserController::class, 'updateUsersForm'])->name('users_update.show');
    Route::put('/users/users_update_neejacpdv/{id}/{niche_id}', [UserController::class, 'updateUsersEnrollmentForm'])->name('users_update_neejacpdv.show');
    Route::put('/users/users_update_ufcspa5/{id}/{niche_id}', [UserController::class, 'updateUsersConcourseForm'])->name('users_update_ufcspa5.show');
    Route::delete('/users/users_destroy/{id}', [UserController::class, 'destroyUsersForm'])->name('users_destroy.show');

    Route::get('/habitats/habitats_list', [HabitatController::class, 'listHabitatsForm'])->name('habitats_list.show');
    Route::get('/habitats/habitats_create', [HabitatController::class, 'addHabitatsForm'])->name('habitats_create.show');
    Route::post('/habitats/habitats_create', [HabitatController::class, 'storeHabitatsForm'])->name('habitats_create.store');
    Route::get('/habitats/habitats_show/{id}', [HabitatController::class, 'showHabitatsForm'])->name('habitats_show.show');
    Route::get('/habitats/habitats_edit/{id}', [HabitatController::class, 'editHabitatsForm'])->name('habitats_edit.show');
    Route::put('/habitats/habitats_update/{id}', [HabitatController::class, 'updateHabitatsForm'])->name('habitats_update.show');
    Route::delete('/habitats/habitats_destroy/{id}', [HabitatController::class, 'destroyHabitatsForm'])->name('habitats_destroy.show');

    Route::get('/niches/niches_list', [NicheController::class, 'listNichesForm'])->name('niches_list.show');
    Route::get('/niches/niches_create', [NicheController::class, 'addNichesForm'])->name('niches_create.show');
    Route::post('/niches/niches_create', [NicheController::class, 'storeNichesForm'])->name('niches_create.store');
    Route::get('/niches/niches_show/{id}', [NicheController::class, 'showNichesForm'])->name('niches_show.show');
    Route::get('/niches/niches_edit/{id}', [NicheController::class, 'editNichesForm'])->name('niches_edit.show');
    Route::put('/niches/niches_update/{id}', [NicheController::class, 'updateNichesForm'])->name('niches_update.show');
    Route::delete('/niches/niches_destroy/{id}', [NicheController::class, 'destroyNichesForm'])->name('niches_destroy.show');

    Route::get('/usersDataFlex/usersDataFlex_list/{user_id}', [UsersDataFlexController::class, 'listUsersDataFlexForm'])->name('usersDataFlex_list.show');
    Route::get('/usersDataFlex/usersDataFlex_resultados/{user_id}/{niche_id}', [UsersDataFlexController::class, 'resultadosUsersDataFlexForm'])->name('usersDataFlex_resultados.show');
    Route::get('/usersDataFlex/usersDataFlex_show/{id}', [UsersDataFlexController::class, 'showUsersDataFlexForm'])->name('usersDataFlex_show.show');
    Route::get('/usersDataFlex/usersDataFlex_content/{id}', [UsersDataFlexController::class, 'contentUsersDataFlexForm'])->name('usersDataFlex_content.show');
    Route::get('/usersDataFlex/usersDataFlex_edit/{id}', [UsersDataFlexController::class, 'editUsersDataFlexForm'])->name('usersDataFlex_edit.show');
    Route::get('/usersDataFlex/usersDataFlex_destroy/{id}', [UsersDataFlexController::class, 'destroyUsersDataFlexForm'])->name('usersDataFlex_destroy.show');
    Route::put('/usersDataFlex/usersDataFlex_update/{id}', [UsersDataFlexController::class, 'updateUsersDataFlexForm'])->name('usersDataFlex_update.show');
    Route::get('/pdf_historico/{id}/{nivelEnsino}', [PdfController::class, 'historico'])->name('pdf.historico');
    Route::get('/pdf_boletim/{id}/{nivelEnsino}', [PdfController::class, 'boletim'])->name('pdf.boletim');
    
    Route::match(['get', 'post'], '/tesauro/tesauro_list', [TesauroController::class, 'listTesauroForm'])->name('tesauro_list.show');
    Route::get('/tesauro/tesauro_filter', [TesauroController::class, 'filterTesauroForm'])->name('tesauro_filter.show');

    Route::get('/tesauro/term_edit/{niche_filter}/{bt_filter}/{id}', [TesauroController::class, 'editTermForm'])->name('term_edit.show');
    Route::post('/tesauro/term_edit', [TesauroController::class, 'updateTermForm'])->name('term_edit.update');

    Route::get('/tesauro/relation_delete', [TesauroController::class, 'deleteRelationForm'])->name('delete_relation.show');
    Route::post('/tesauro/relation_delete', [TesauroController::class, 'destroyRelationForm'])->name('delete_relation.destroy');

    Route::get('/tesauro/term_create', [TesauroController::class, 'addTermForm'])->name('term_create.show');
    Route::post('/tesauro/term_create', [TesauroController::class, 'storeTermForm'])->name('term_create.store');
    Route::get('/tesauro/term_creatent', [TesauroController::class, 'addTermNTForm'])->name('term_creatent.show');
    Route::post('/tesauro/term_creatent', [TesauroController::class, 'storeTermNTForm'])->name('term_creatent.store');

    Route::get('/tesauro/{id_term_bt}/{id_niche}/filhos', [TesauroController::class, 'showChildren'])->name('tesauro.children');
    Route::post('/tesauro/swap-order', [TesauroController::class, 'swapOrder'])->name('tesauro.swapOrder');

    Route::get('/tesauro/term_docs/{niche_filter}/{bt_filter}/{id}', [TesauroController::class, 'editTermDocsForm'])->name('term_docs.show');
    Route::post('/tesauro/term_docs', [TesauroController::class, 'updateTermDocsForm'])->name('term_docs.update');

    Route::get('/tesauro/term_questions/{niche_filter}/{bt_filter}/{id}/{term_order}', [TesauroController::class, 'createTermQuestionsForm'])->name('term_questions.create');
    Route::post('/tesauro/term_questions', [TesauroController::class, 'storeTermQuestionForm'])->name('term_questions.store');
    Route::get('/tesauro/term_questions_showedit/{niche_filter}/{bt_filter}/{id}', [TesauroController::class, 'editTermQuestionsForm'])->name('term_questions.showedit');
    Route::post('/tesauro/term_questions_showedit', [TesauroController::class, 'updateTermQuestionsForm'])->name('term_questions.update');

    Route::get('/tesauro/term_rateios/{niche_filter}/{bt_filter}/{id}/{term_order}', [TesauroController::class, 'createTermRateiosForm'])->name('term_rateios.create');
    Route::post('/tesauro/term_rateios', [TesauroController::class, 'storeTermRateiosForm'])->name('term_rateios.store');

    // Route::get('/usersDataFlex/indebtedUsers/{udf_id}', [UsersDataFlexController::class, 'showIndebtedUsersForm'])->name('usersDataFlex_indebtedUsers.show');
    // Route::get('/usersDataFlex/creditorUsers/{udf_id}', [UsersDataFlexController::class, 'showCreditorUsersForm'])->name('usersDataFlex_creditorUsers.show');
    // Route::get('/usersDataFlex/results/{udf_id}', [UsersDataFlexController::class, 'showResultsForm'])->name('usersDataFlex_results.show');
});
