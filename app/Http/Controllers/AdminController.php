<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {

        abort_unless(optional(auth()->user())->isAdmin(), 403);

        $defaultQuota = DB::table('settings')->where('key', 'default_quota_mb')->value('value') ?? 10;
        $groups = DB::table('groups')->select('id','name','storage_quota_mb')->orderBy('name')->get();
        $users = DB::table('users')->select('id','name','email','role','storage_quota_mb')->orderBy('name')->get();
        $extensions = DB::table('forbidden_extensions')->pluck('ext')->toArray();

        // miembros por grupo
        $pivot = DB::table('group_user')->get(['group_id','user_id']);
        $userById = $users->keyBy('id');
        $members = [];
        foreach ($pivot as $p) {
            $members[$p->group_id][] = $userById[$p->user_id] ?? null;
        }

        return view('admin', compact('defaultQuota','groups','users','extensions','members'));
    }

    public function updateSettings(Request $r)
    {
        abort_unless(optional(auth()->user())->isAdmin(), 403);
        $r->validate(['default_quota_mb' => 'required|integer|min:1|max:500']);
        DB::table('settings')->updateOrInsert(
            ['key' => 'default_quota_mb'],
            ['value' => $r->default_quota_mb, 'updated_at' => now(), 'created_at' => now()]
        );
        return back()->with('msg', 'Configuración actualizada');
    }

    public function updateExtensions(Request $r)
    {
        abort_unless(optional(auth()->user())->isAdmin(), 403);
        $r->validate(['extensions' => 'nullable|string']);
        $list = collect(explode(',', $r->extensions))
            ->map(fn($e)=> strtolower(trim(ltrim($e, '.'))))
            ->filter()
            ->unique()
            ->values();

        DB::table('forbidden_extensions')->truncate();
        foreach ($list as $ext) {
            DB::table('forbidden_extensions')->insert(['ext'=>$ext,'created_at'=>now(),'updated_at'=>now()]);
        }
        return back()->with('msg', 'Lista de extensiones actualizada');
    }

    // ---- GRUPOS ----
    public function storeGroup(Request $r)
    {
        abort_unless(optional(auth()->user())->isAdmin(), 403);
        $data = $r->validate([
            'name' => 'required|string|max:100|unique:groups,name',
            'storage_quota_mb' => 'nullable|integer|min:1|max:500',
        ]);
        DB::table('groups')->insert([
            'name'=>$data['name'],
            'storage_quota_mb'=>$data['storage_quota_mb'] ?? null,
            'created_at'=>now(),'updated_at'=>now(),
        ]);
        return back()->with('msg', 'Grupo creado');
    }

    public function updateGroup(Request $r, int $id)
    {
        abort_unless(optional(auth()->user())->isAdmin(), 403);
        $data = $r->validate([
            'name' => 'required|string|max:100|unique:groups,name,'.$id,
            'storage_quota_mb' => 'nullable|integer|min:1|max:500',
        ]);
        DB::table('groups')->where('id',$id)->update([
            'name'=>$data['name'],
            'storage_quota_mb'=>$data['storage_quota_mb'] ?? null,
            'updated_at'=>now(),
        ]);
        return back()->with('msg', 'Grupo actualizado');
    }

    public function destroyGroup(int $id)
    {
        abort_unless(optional(auth()->user())->isAdmin(), 403);
        DB::table('groups')->where('id',$id)->delete(); // pivot se elimina por FK cascade
        return back()->with('msg', 'Grupo eliminado');
    }

    // ---- ASIGNACIONES ----
    public function attachUser(Request $r, int $groupId)
    {
        abort_unless(optional(auth()->user())->isAdmin(), 403);
        $data = $r->validate(['user_id'=>'required|integer|exists:users,id']);
        DB::table('group_user')->updateOrInsert(
            ['group_id'=>$groupId, 'user_id'=>$data['user_id']],
            []
        );
        return back()->with('msg', 'Usuario asignado al grupo');
    }

    public function detachUser(Request $r, int $groupId)
    {
        abort_unless(optional(auth()->user())->isAdmin(), 403);
        $data = $r->validate(['user_id'=>'required|integer|exists:users,id']);
        DB::table('group_user')->where(['group_id'=>$groupId,'user_id'=>$data['user_id']])->delete();
        return back()->with('msg', 'Usuario removido del grupo');
    }

    // ---- CUOTA POR USUARIO ----
    public function updateUserQuota(Request $r, int $userId)
    {
        abort_unless(optional(auth()->user())->isAdmin(), 403);
        $r->validate(['storage_quota_mb' => 'nullable|integer|min:1|max:500']);
        DB::table('users')->where('id',$userId)->update([
            'storage_quota_mb' => $r->filled('storage_quota_mb') ? (int)$r->storage_quota_mb : null,
            'updated_at'=>now()
        ]);
        return back()->with('msg', 'Cuota del usuario actualizada');
    }
}
