<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\UsuarioToken;
use App\Models\usuario;
use App\Models\Admin;
use Illuminate\Support\Facades\Cookie;
use Carbon\Carbon;

class LogadoAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario_id = $request->cookie('usuario_id');
        $token = $request->cookie('token');

        if (!$usuario_id || !$token) {
            return $this->redirecionarLogin();
        }

        $token_usuario = UsuarioToken::where('id_usuario', $usuario_id)
            ->where('token', $token)
            ->where('valido_ate', '>', Carbon::now())
            ->first();

        if (!$token_usuario) {
            return $this->redirecionarLogin();
        }

        $usuario_atual = usuario::find($usuario_id);

        if (
            !$usuario_atual ||
            strcasecmp($usuario_atual->situacao ?? '', 'Ativo') !== 0
        ) {
            return $this->redirecionarLogin();
        }

        $admin = Admin::where('id_usuario', $usuario_id)->first();

        if (!$admin) {
            return redirect()->route('home');
        }

        $request->attributes->set('usuario', $usuario_atual);
        $request->attributes->set('admin', $admin);

        return $next($request);
    }

    private function redirecionarLogin()
    {
        Cookie::queue(Cookie::forget('usuario_id'));
        Cookie::queue(Cookie::forget('token'));

        return redirect()->route('login');
    }
}
