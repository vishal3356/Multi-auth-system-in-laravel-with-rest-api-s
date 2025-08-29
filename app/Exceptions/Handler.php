<?php

function unauthenticated($request, \Illuminate\Auth\AuthenticationException $exception)
{
    return $request->expectsJson()
        ? response()->json(['message' => 'Unauthenticated.'], 401)
        : redirect()->guest(route('admin.login'));
}