<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{PublicController,AuthController,AdminController,ContentController,PortalController};
use App\Models\Content;
Route::get('/',[PublicController::class,'home'])->name('home');
Route::get('/servicos',[PublicController::class,'services'])->name('services');
Route::redirect('/servicos/servicos-para-meia', '/servicos/servicos-para-mei', 301);
Route::get('/servicos/{slug}',fn($slug)=>app(PublicController::class)->show('service',$slug));
Route::get('/blog',fn()=>app(PublicController::class)->listing('post'));
Route::get('/blog/{slug}',fn($slug)=>app(PublicController::class)->show('post',$slug));
Route::redirect('/calculadoras', '/calculadora-de-custo-para-tirar-cnpj', 301);
Route::get('/calculadora-de-custo-para-tirar-cnpj',[PublicController::class,'calculadoraCnpj'])->name('calc.cnpj');
Route::get('/calculadora-clt-pj',[PublicController::class,'calculadoraCltPj'])->name('calc.clt-pj');
Route::get('/calculadora-fator-r',[PublicController::class,'calculadoraFatorR'])->name('calc.fator-r');
Route::get('/calculadora-rpa-autonomo',[PublicController::class,'calculadoraRpa'])->name('calc.rpa');
Route::get('/calculadora-reforma-tributaria',[PublicController::class,'calculadoraReforma'])->name('calc.reforma');
Route::get('/cursos',[PublicController::class,'courses'])->name('courses');
Route::get('/trocar-de-contador',[PublicController::class,'switchAccountant'])->name('switch.accountant');
Route::get('/consulta-cnae',[PublicController::class,'cnaeLookup'])->name('cnae.lookup');
Route::get('/calendario-fiscal',[PublicController::class,'taxCalendar'])->name('tax.calendar');
Route::get('/pagina/{slug}',fn($slug)=>app(PublicController::class)->show('page',$slug));
Route::get('/orcamento',[PublicController::class,'quote']);
Route::post('/orcamento',[PublicController::class,'store'])->middleware('throttle:5,1');
Route::get('/sitemap.xml',fn()=>response()->view('public.sitemap',['items'=>Content::published()->whereIn('type',['service','post','page'])->get()])->header('Content-Type','application/xml'));
Route::get('/robots.txt',fn()=>response("User-agent: *\nAllow: /\nDisallow: /admin\nSitemap: ".url('/sitemap.xml'))->header('Content-Type','text/plain'));
Route::middleware('guest')->group(function(){
 Route::view('/login','auth.login')->name('login'); Route::post('/login',[AuthController::class,'login'])->middleware('throttle:5,1');
 Route::view('/forgot-password','auth.forgot')->name('password.request'); Route::post('/forgot-password',[AuthController::class,'forgot'])->middleware('throttle:3,1')->name('password.email');
 Route::get('/reset-password/{token}',fn($token)=>view('auth.reset',['token'=>$token]))->name('password.reset'); Route::post('/reset-password',[AuthController::class,'reset'])->middleware('throttle:5,1')->name('password.update');
});
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth');
Route::prefix('portal')->middleware('auth')->group(function(){
 Route::get('/',[PortalController::class,'index'])->name('portal');
 Route::get('/documentos/{document}',[PortalController::class,'download']);
});
Route::prefix('admin')->middleware('auth')->group(function(){
 Route::get('/',function(){ return auth()->user()->role==='editor' ? redirect('/admin/conteudos') : (auth()->user()->role==='client' ? redirect('/portal') : app(AdminController::class)->dashboard(request())); });
 Route::get('/leads',[AdminController::class,'leads']); Route::get('/kanban',[AdminController::class,'kanban']);
 Route::get('/leads/{lead}',[AdminController::class,'lead']); Route::patch('/leads/{lead}',[AdminController::class,'updateLead']); Route::delete('/leads/{lead}',[AdminController::class,'deleteLead']);
 Route::post('/leads/{lead}/interactions',[AdminController::class,'note']); Route::post('/leads/{lead}/convert',[AdminController::class,'convert']); Route::get('/media/{id}',[AdminController::class,'download']);
 Route::get('/clientes',[AdminController::class,'customers']); Route::post('/clientes',[AdminController::class,'customerStore']); Route::post('/clientes/{customer}/documentos',[AdminController::class,'customerDocumentStore']); Route::post('/clientes/{customer}/portal',[AdminController::class,'customerPortalAccess']); Route::get('/clientes/{customer}/contrato',[AdminController::class,'customerContract']);
 Route::get('/solicitacoes',[AdminController::class,'requests']); Route::patch('/solicitacoes/{id}',[AdminController::class,'requestUpdate']);
 Route::get('/conteudos',[ContentController::class,'index']); Route::post('/conteudos/sincronizar',[ContentController::class,'sync']); Route::get('/conteudos/novo',[ContentController::class,'edit']); Route::post('/conteudos',[ContentController::class,'save']); Route::get('/conteudos/{content}/editar',[ContentController::class,'edit']); Route::put('/conteudos/{content}',[ContentController::class,'save']); Route::delete('/conteudos/{content}',[ContentController::class,'delete']);
 Route::get('/configuracoes',[AdminController::class,'settings']); Route::post('/configuracoes',[AdminController::class,'saveSettings']); Route::post('/usuarios',[AdminController::class,'userStore']); Route::post('/usuarios/{user}/senha',[AdminController::class,'userPassword']); Route::post('/etapas',[AdminController::class,'stageStore']);
});
