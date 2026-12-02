<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\UsuarioToken;
use App\Models\Admin;
use App\Models\usuario;
use Carbon\Carbon;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario_id = $request->cookie('usuario_id');
        $token = $request->cookie('token');

        if (!$usuario_id || !$token) {
            return response()->json([
                'message' => 'Autenticação necessária.'
            ], 401);
        }

        $token_usuario = UsuarioToken::where('id_usuario', $usuario_id)
            ->where('token', $token)
            ->where('valido_ate', '>', Carbon::now())
            ->first();

        if (!$token_usuario) {
            return response()->json([
                'message' => 'Token inválido ou expirado.'
            ], 401);
        }

        $usuario_atual = usuario::find($usuario_id);

        if (
            !$usuario_atual ||
            strcasecmp($usuario_atual->situacao ?? '', 'Ativo') !== 0
        ) {
            return response()->json([
                'message' => 'Usuário inativo ou não encontrado.'
            ], 403);
        }

        $admin = Admin::where('id_usuario', $usuario_id)->first();

        if (!$admin) {
            return response()->json([
                'message' => 'Acesso restrito aos gestores.'
            ], 403);
        }

        $request->attributes->set('usuario', $usuario_atual);
        $request->attributes->set('admin', $admin);

        return $next($request);
    }
}
