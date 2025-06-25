<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'This is the API for the RAG Helpdesk application.',
        'documentation' => 'Please use the Vue.js frontend to interact with the system.',
        'frontend_url' => 'localhost:5173'
    ]);
});