<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\QuotaService;
use App\Services\ExtensionPolicy;
use App\Services\ZipScanner;
use App\Models\File;
use Symfony\Component\HttpFoundation\StreamedResponse;


class UploadController extends Controller
{
    public function __construct(
        private QuotaService $quota,
        private ExtensionPolicy $exts,
        private ZipScanner $zipper
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();
        if (!$user) return response()->json(['ok' => false, 'error' => 'UNAUTHENTICATED'], 401);

        $files = File::where('user_id', $user->id)
            ->latest('id')
            ->get(['id', 'original_name', 'size_bytes', 'mime', 'created_at']);

        $used = $this->quota->usedBytes($user);
        $quotaMb = $this->quota->effectiveQuotaMb($user);

        return response()->json([
            'ok' => true,
            'data' => $files,
            'usage' => [
                'used_bytes' => $used,
                'quota_mb'   => $quotaMb,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user) return response()->json(['ok' => false, 'error' => 'UNAUTHENTICATED'], 401);

        $request->validate([
            'file' => ['required', 'file', 'max:51200'], // 50MB tope por seguridad
            'group_id' => ['nullable', 'integer', 'exists:groups,id'],
        ]);

        $uploaded = $request->file('file');
        $original = $uploaded->getClientOriginalName();
        $size     = $uploaded->getSize() ?? 0;
        $ext      = strtolower($uploaded->getClientOriginalExtension());
        $mime     = $uploaded->getMimeType();

        // 1) cuota
        if (!$this->quota->canStore($user, $size)) {
            $quotaMb = $this->quota->effectiveQuotaMb($user);
            return response()->json([
                'ok' => false,
                'error' => "Error: Cuota de almacenamiento ({$quotaMb} MB) excedida"
            ], 422);
        }

        // 2) extensión prohibida
        if ($ext && $this->exts->isForbidden($ext)) {
            return response()->json([
                'ok' => false,
                'error' => "Error: El tipo de archivo '.{$ext}' no está permitido"
            ], 422);
        }

        // 3) si es zip, inspeccionar contenido
        $isZip = ($ext === 'zip');
        if ($isZip) {
            $tmp = $uploaded->getRealPath();
            $bad = $this->zipper->hasForbiddenEntry($tmp, fn($e) => $this->exts->isForbidden($e));
            if ($bad) {
                return response()->json([
                    'ok' => false,
                    'error' => "Error: El archivo '{$bad}' dentro del .zip no está permitido"
                ], 422);
            }
        }

        // 4) almacenar en disk privado
        $path = Storage::disk('vaultx')->putFile('', $uploaded);

        // 5) registrar metadata
        $file = File::create([
            'user_id'       => $user->id,
            'group_id'      => $request->integer('group_id') ?: null,
            'original_name' => $original,
            'stored_path'   => $path,
            'size_bytes'    => $size,
            'mime'          => $mime,
            'is_zip'        => $isZip,
        ]);

        return response()->json([
            'ok' => true,
            'file' => [
                'id' => $file->id,
                'name' => $original,
                'size_bytes' => $size,
                'mime' => $mime,
            ]
        ], 201);
    }

    public function destroy(Request $request, int $id)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['ok' => false, 'error' => 'UNAUTHENTICATED'], 401);
        }

        $file = File::findOrFail($id);

        // Permisos: dueño o admin
        if (!$user->isAdmin() && $file->user_id !== $user->id) {
            return response()->json(['ok' => false, 'error' => 'FORBIDDEN'], 403);
        }

        // Borrar físico (si no existe, seguimos igual)
        try {
            Storage::disk('vaultx')->delete($file->stored_path);
        } catch (\Throwable $e) {
            // no rompemos por errores de FS
        }

        $file->delete();

        return response()->json(['ok' => true]);
    }

    public function download(Request $request, int $id): StreamedResponse
{
    $user = $request->user();
    if (!$user) {
        abort(401, 'UNAUTHENTICATED');
    }

    $file = \App\Models\File::findOrFail($id);

    // Permisos: dueño o admin
    if (!$user->isAdmin() && $file->user_id !== $user->id) {
        abort(403, 'FORBIDDEN');
    }

    $disk = \Storage::disk('vaultx');
    if (!$disk->exists($file->stored_path)) {
        abort(404, 'FILE NOT FOUND');
    }

    $headers = [
        'Content-Type' => $file->mime ?? 'application/octet-stream',
        'Content-Disposition' => 'attachment; filename="'.$file->original_name.'"',
    ];

    return $disk->download($file->stored_path, $file->original_name, $headers);
}
}
