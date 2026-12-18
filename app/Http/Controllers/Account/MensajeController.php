<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Mensaje;
use App\Models\MensajeDestinatario;
use App\Models\User;
use App\Services\DestinatariosMensajes;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Buzón de mensajes interno (menú Cuenta). Reglas de a quién se puede escribir: App\Services\DestinatariosMensajes.
 */
class MensajeController extends Controller
{
    private const MAX_ADJUNTO_KB = 10240;

    public function index(Request $request): View
    {
        $user = $request->user();
        $carpeta = $request->query('carpeta') === 'enviados' ? 'enviados' : 'entrada';
        $buscar = trim((string) $request->query('buscar'));

        if ($carpeta === 'entrada') {
            $items = MensajeDestinatario::with('mensaje.remitente')
                ->where('user_id', $user->id)
                ->whereNull('eliminado_at')
                ->when($buscar !== '', fn ($q) => $q->whereHas('mensaje', fn ($m) => $m
                    ->where('asunto', 'like', "%{$buscar}%")
                    ->orWhere('cuerpo', 'like', "%{$buscar}%")
                    ->orWhereHas('remitente', fn ($r) => $r->where('name', 'like', "%{$buscar}%"))))
                ->latest('id')
                ->paginate(20)
                ->withQueryString();
        } else {
            $items = Mensaje::with('usuariosDestinatarios')
                ->where('remitente_id', $user->id)
                ->whereNull('remitente_eliminado_at')
                ->when($buscar !== '', fn ($q) => $q->where(fn ($m) => $m
                    ->where('asunto', 'like', "%{$buscar}%")
                    ->orWhere('cuerpo', 'like', "%{$buscar}%")))
                ->latest('id')
                ->paginate(20)
                ->withQueryString();
        }

        return view('account.mensajes.index', [
            'carpeta' => $carpeta,
            'items' => $items,
            'buscar' => $buscar,
            'noLeidos' => MensajeDestinatario::where('user_id', $user->id)->whereNull('eliminado_at')->whereNull('leido_at')->count(),
        ]);
    }

    public function create(Request $request): View
    {
        $destinatarios = new DestinatariosMensajes($request->user());

        return view('account.mensajes.create', [
            'permitidos' => $destinatarios->permitidos()->groupBy('categoria'),
            'grupales' => $destinatarios->grupales(),
            'preseleccionados' => collect((array) $request->query('para'))->map(fn ($id) => (int) $id)->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'para' => ['array'],
            'para.*' => ['integer'],
            'masivo' => ['array'],
            'masivo.*' => ['string'],
            'asunto' => ['required', 'string', 'max:255'],
            'cuerpo' => ['required', 'string', 'max:20000'],
            'adjunto' => ['nullable', 'file', 'max:'.self::MAX_ADJUNTO_KB],
        ]);

        $ids = (new DestinatariosMensajes($request->user()))
            ->resolver($datos['para'] ?? [], $datos['masivo'] ?? []);

        if ($ids->isEmpty()) {
            throw ValidationException::withMessages(['para' => 'Elige al menos un destinatario.']);
        }

        $mensaje = $this->crear($request->user(), $datos['asunto'], $datos['cuerpo'], $ids, $request->file('adjunto'));

        return redirect()->route('account.mensajes.show', $mensaje)
            ->with('status', $ids->count() === 1 ? 'Mensaje enviado.' : "Mensaje enviado a {$ids->count()} destinatarios.");
    }

    public function show(Request $request, Mensaje $mensaje): View
    {
        $user = $request->user();
        abort_unless($mensaje->participa($user), 403);

        // Conversación: el mensaje original y sus respuestas, solo las que el usuario envió o recibió
        // (en un envío masivo, cada destinatario ve únicamente su propio intercambio con el remitente).
        $raiz = $mensaje->raizId();
        $conversacion = Mensaje::with(['remitente', 'usuariosDestinatarios'])
            ->where(fn ($q) => $q->where('id', $raiz)->orWhere('hilo_id', $raiz))
            ->visiblePara($user)
            ->orderBy('id')
            ->get();

        MensajeDestinatario::where('user_id', $user->id)
            ->whereIn('mensaje_id', $conversacion->pluck('id'))
            ->whereNull('leido_at')
            ->update(['leido_at' => now()]);

        // Responder va al remitente del último mensaje recibido; si el usuario solo envió, a sus destinatarios.
        $ultimoRecibido = $conversacion->where('remitente_id', '!=', $user->id)->last();

        return view('account.mensajes.show', [
            'mensaje' => $mensaje,
            'conversacion' => $conversacion,
            'responderA' => $ultimoRecibido
                ? collect([$ultimoRecibido->remitente])
                : $conversacion->first()->usuariosDestinatarios,
        ]);
    }

    public function responder(Request $request, Mensaje $mensaje): RedirectResponse
    {
        $user = $request->user();
        abort_unless($mensaje->participa($user), 403);

        $datos = $request->validate([
            'cuerpo' => ['required', 'string', 'max:20000'],
            'adjunto' => ['nullable', 'file', 'max:'.self::MAX_ADJUNTO_KB],
        ]);

        $raiz = Mensaje::findOrFail($mensaje->raizId());
        $conversacion = Mensaje::where(fn ($q) => $q->where('id', $raiz->id)->orWhere('hilo_id', $raiz->id))
            ->visiblePara($user)->orderBy('id')->get();
        $ultimoRecibido = $conversacion->where('remitente_id', '!=', $user->id)->last();

        $ids = $ultimoRecibido
            ? collect([$ultimoRecibido->remitente_id])
            : $raiz->destinatarios()->pluck('user_id');

        $asunto = str_starts_with($raiz->asunto, 'Re: ') ? $raiz->asunto : 'Re: '.$raiz->asunto;
        $respuesta = $this->crear($user, $asunto, $datos['cuerpo'], $ids, $request->file('adjunto'), $raiz->id);

        return redirect()->route('account.mensajes.show', $respuesta)->with('status', 'Respuesta enviada.');
    }

    public function destroy(Request $request, Mensaje $mensaje): RedirectResponse
    {
        $user = $request->user();
        abort_unless($mensaje->participa($user), 403);

        $carpeta = 'entrada';
        if ($request->input('carpeta') === 'enviados' && $mensaje->remitente_id === $user->id) {
            $mensaje->update(['remitente_eliminado_at' => now()]);
            $carpeta = 'enviados';
        } else {
            MensajeDestinatario::where('mensaje_id', $mensaje->id)->where('user_id', $user->id)
                ->update(['eliminado_at' => now()]);
        }

        return redirect()->route('account.mensajes.index', $carpeta === 'enviados' ? ['carpeta' => 'enviados'] : [])
            ->with('status', 'Mensaje eliminado.');
    }

    public function marcarNoLeido(Request $request, Mensaje $mensaje): RedirectResponse
    {
        MensajeDestinatario::where('mensaje_id', $mensaje->id)->where('user_id', $request->user()->id)
            ->update(['leido_at' => null]);

        return redirect()->route('account.mensajes.index')->with('status', 'Mensaje marcado como no leído.');
    }

    public function adjunto(Request $request, Mensaje $mensaje): StreamedResponse
    {
        abort_unless($mensaje->participa($request->user()) && $mensaje->adjunto_path, 404);

        return Storage::disk('local')->download($mensaje->adjunto_path, $mensaje->adjunto_nombre);
    }

    private function crear(User $remitente, string $asunto, string $cuerpo, $ids, ?UploadedFile $adjunto, ?int $hiloId = null): Mensaje
    {
        return DB::transaction(function () use ($remitente, $asunto, $cuerpo, $ids, $adjunto, $hiloId) {
            $mensaje = Mensaje::create([
                'remitente_id' => $remitente->id,
                'hilo_id' => $hiloId,
                'asunto' => $asunto,
                'cuerpo' => $cuerpo,
                // Disco privado: el archivo solo se descarga a través de adjunto(), que verifica permisos.
                'adjunto_path' => $adjunto?->store('mensajes', 'local'),
                'adjunto_nombre' => $adjunto?->getClientOriginalName(),
            ]);

            $ahora = now();
            MensajeDestinatario::insert($ids->map(fn ($id) => [
                'mensaje_id' => $mensaje->id,
                'user_id' => $id,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ])->all());

            return $mensaje;
        });
    }
}
