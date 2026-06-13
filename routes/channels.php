<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('admin-panel', function ($user) {
    if (!$user) {
        \Log::error('BROADCAST ERROR: El usuario no fue autenticado por Sanctum.');
        return false;
    }
    
    \Log::info('Usuario intentando acceder: ' . $user->email . ' | Rol en DB: ' . $user->rol);
    
    return $user->rol === 'admin';
});