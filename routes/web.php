<?php

use App\Http\Controllers\BattleController;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuestController;
use App\Http\Controllers\RewardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/stats', [HomeController::class, 'stats'])->name('stats');
Route::get('/kalender', [HomeController::class, 'calendar'])->name('calendar');
Route::get('/persona', [HomeController::class, 'personas'])->name('personas');
Route::get('/midnight', [HomeController::class, 'midnight'])->name('midnight');

Route::get('/quest', [QuestController::class, 'index'])->name('quests');
Route::post('/quest', [QuestController::class, 'store'])->name('quests.store');
Route::post('/quest/{quest}/toggle', [QuestController::class, 'toggle'])->name('quests.toggle');
Route::delete('/quest/{quest}', [QuestController::class, 'destroy'])->name('quests.destroy');
Route::post('/dungeon', [QuestController::class, 'storeDungeon'])->name('dungeons.store');
Route::post('/dungeon/{dungeon}/naik', [QuestController::class, 'advanceDungeon'])->name('dungeons.advance');
Route::delete('/dungeon/{dungeon}', [QuestController::class, 'destroyDungeon'])->name('dungeons.destroy');

Route::get('/battle', [BattleController::class, 'show'])->name('battle');
Route::post('/battle/selesai', [BattleController::class, 'finish'])->name('battle.finish');
Route::get('/shuffle', [BattleController::class, 'shuffle'])->name('shuffle');
Route::post('/shuffle/pilih', [BattleController::class, 'draw'])->name('shuffle.draw');

Route::get('/teman', [FriendController::class, 'index'])->name('friends');
Route::post('/teman', [FriendController::class, 'store'])->name('friends.store');
Route::post('/teman/{friend}/temui', [FriendController::class, 'meet'])->name('friends.meet');
Route::delete('/teman/{friend}', [FriendController::class, 'destroy'])->name('friends.destroy');

Route::get('/toko', [RewardController::class, 'index'])->name('shop');
Route::post('/toko', [RewardController::class, 'store'])->name('shop.store');
Route::post('/toko/{reward}/tukar', [RewardController::class, 'buy'])->name('shop.buy');
Route::delete('/toko/{reward}', [RewardController::class, 'destroy'])->name('shop.destroy');
