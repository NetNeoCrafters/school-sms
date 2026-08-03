<?php
 
namespace App\Http\Middleware;
 
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
 
class EnsureUserHasRole
{
    /**
     * Usage in routes: ->middleware('role:super_admin,it_admin,head_teacher')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
 
        if (! $user || ! $user->role || ! in_array($user->role->name, $roles, true)) {
            abort(403, 'You do not have permission to access this page.');
        }
 
        return $next($request);
    }
}
 
