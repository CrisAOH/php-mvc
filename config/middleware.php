<?php

return [
    "message" => \App\Middleware\ChangeResponseExample::class,
    "trim" => \App\Middleware\ChangeRequestExample::class,
    "deny" => \App\Middleware\RedirectExample::class
];

//Se coloca message y trim sólo para hacer referencia a lo que hace el middleware. Esos nombres pueden ser cualquier cosas, no impirta.