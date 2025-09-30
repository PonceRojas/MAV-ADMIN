<?php

namespace App\Http\Middleware;

use App\Models\Permission;
use Auth;
use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\Exceptions\UnauthorizedException;

class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next, $permission = null, $routes = null)
    {

        if (!auth()->check()) {
            // User is not authenticated, redirect to login or handle as needed.
            return redirect()->route('login');
        }

        $user = auth()->user();
        $role_has_permissions = Permission::where('role_id', $user->role_id)->pluck('permission')->toArray();

        $role_has_permissions = array_unique($role_has_permissions);
        
        // normalize to compare safely (trim and lowercase)
        $normalizedPermissions = array_map(function($p){ return strtolower(trim((string)$p)); }, $role_has_permissions);
        $targetPermission = strtolower(trim((string)$permission));

        if (in_array($targetPermission, $normalizedPermissions)) {

            $permission_has_routes = Permission::where('role_id', $user->role_id)->where('permission', $permission)->pluck('routes')->toArray();

            // if no route key required, allow
            if ($routes === null) {
                return $next($request);
            }

            $targetRoute = strtolower(trim((string)$routes));
            $normalizedRoutes = array_map(function($r){ return strtolower(trim((string)$r)); }, $permission_has_routes);
            // also compare current route name and path
            $currentRouteName = strtolower(trim((string) optional($request->route())->getName()));
            $currentPath = strtolower(trim((string) $request->path()));

            // allow if route matches OR if routes are empty in DB for this permission (treat as wildcard)
            if (
                in_array($targetRoute, $normalizedRoutes) ||
                in_array($currentRouteName, $normalizedRoutes) ||
                in_array($currentPath, $normalizedRoutes) ||
                count(array_filter($normalizedRoutes)) === 0
            ) {
                return $next($request);
            }

            abort(403, 'unauthorized access');

        } else {
            abort(403, 'unauthorized access');

        }

        return $next($request);
    }
}