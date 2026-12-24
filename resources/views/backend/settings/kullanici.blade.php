@extends('backend.settings.layout')
@section('settings_title', 'Kullanıcı & Yönetici Ayarları')
@section('settings_content')

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('settings.update', 'kullanici') }}" method="POST" class="mb-4">
    @csrf
    <h5 class="text-primary mb-3"><i data-feather="settings" class="me-2"></i>Kullanıcı Politikaları</h5>
    <div class="row gx-3">
        <div class="col-md-6">
            <label class="small mb-1">Yeni kullanıcı için varsayılan rol</label>
            <select class="form-select" name="user_default_role">
                <option value="editor" @selected(($settings['user_default_role'] ?? 'editor') === 'editor')>Editör (Kısıtlı Yetki)</option>
                <option value="admin" @selected(($settings['user_default_role'] ?? '') === 'admin')>Yönetici (Admin)</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="small mb-1">Davetiye (Invite) Sistemi</label>
            <select class="form-select" name="user_invite_active">
                <option value="1" @selected(($settings['user_invite_active'] ?? '') === '1')>Aktif</option>
                <option value="0" @selected(($settings['user_invite_active'] ?? '') === '0')>Pasif</option>
            </select>
        </div>
        <div class="col-md-12 mt-3">
            <label class="small mb-1">Yöneticiler için 2FA zorunluluğu</label>
            <select class="form-select" name="user_require_2fa">
                <option value="0" @selected(($settings['user_require_2fa'] ?? '') === '0')>İsteğe Bağlı</option>
                <option value="1" @selected(($settings['user_require_2fa'] ?? '') === '1')>Zorunlu</option>
            </select>
        </div>
    </div>
    <button class="btn btn-primary mt-3" type="submit">Politikaları Kaydet</button>
</form>

<hr>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="text-primary mb-1"><i data-feather="users" class="me-2"></i>Kullanıcılar</h5>
        <p class="text-muted small mb-0">Panel erişimi olan kullanıcıları buradan yönetin.</p>
    </div>
    <button class="btn btn-success" type="button" data-bs-toggle="modal" data-bs-target="#createUserModal">
        <i data-feather="user-plus" class="me-1"></i> Kullanıcı Ekle
    </button>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle border">
        <thead class="table-light">
            <tr>
                <th>Kullanıcı</th>
                <th>Rol</th>
                <th>Durum</th>
                <th>Kayıt tarihi</th>
                <th class="text-end">İşlemler</th>
            </tr>
        </thead>
        <tbody>
        @forelse($users as $user)
            <tr>
                <td>
                    <div class="fw-semibold">{{ $user->name }}</div>
                    <div class="small text-muted">{{ $user->email }}</div>
                </td>
                <td><span class="badge {{ $user->isAdmin() ? 'bg-primary' : 'bg-secondary' }}">{{ $user->roleLabel() }}</span></td>
                <td><span class="badge {{ $user->is_active ? 'bg-success' : 'bg-danger' }}">{{ $user->is_active ? 'Aktif' : 'Pasif' }}</span></td>
                <td>{{ $user->created_at?->format('d.m.Y H:i') }}</td>
                <td class="text-end text-nowrap">
                    <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#editUser{{ $user->id }}">Düzenle</button>
                    @if(!$user->is(auth()->user()))
                        <form action="{{ route('admin.users.toggle', $user) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm {{ $user->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}" type="submit">{{ $user->is_active ? 'Pasif Yap' : 'Aktif Yap' }}</button>
                        </form>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Bu kullanıcı kalıcı olarak silinsin mi?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit">Sil</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Henüz kullanıcı bulunmuyor.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="modal-header"><h5 class="modal-title">Yeni Kullanıcı Ekle</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <label class="form-label">Ad Soyad</label><input class="form-control mb-3" name="name" required>
                <label class="form-label">E-posta</label><input class="form-control mb-3" type="email" name="email" required>
                <label class="form-label">Rol</label><select class="form-select mb-3" name="role"><option value="editor">Editör</option><option value="admin">Yönetici</option></select>
                <label class="form-label">Şifre</label><input class="form-control mb-3" type="password" name="password" minlength="8" required>
                <label class="form-label">Şifre Tekrar</label><input class="form-control" type="password" name="password_confirmation" minlength="8" required>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Vazgeç</button><button class="btn btn-primary">Kaydet</button></div>
        </form>
    </div></div>
</div>

@foreach($users as $user)
<div class="modal fade" id="editUser{{ $user->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content">
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf @method('PATCH')
            <div class="modal-header"><h5 class="modal-title">Kullanıcıyı Düzenle</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <label class="form-label">Ad Soyad</label><input class="form-control mb-3" name="name" value="{{ $user->name }}" required>
                <label class="form-label">E-posta</label><input class="form-control mb-3" type="email" name="email" value="{{ $user->email }}" required>
                <label class="form-label">Rol</label><select class="form-select mb-3" name="role"><option value="editor" @selected($user->role === 'editor')>Editör</option><option value="admin" @selected($user->role === 'admin')>Yönetici</option></select>
                <label class="form-label">Durum</label><select class="form-select mb-3" name="is_active"><option value="1" @selected($user->is_active)>Aktif</option><option value="0" @selected(!$user->is_active)>Pasif</option></select>
                <label class="form-label">Yeni şifre <span class="text-muted">(değiştirmeyecekseniz boş bırakın)</span></label><input class="form-control mb-3" type="password" name="password" minlength="8">
                <label class="form-label">Yeni şifre tekrar</label><input class="form-control" type="password" name="password_confirmation" minlength="8">
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Vazgeç</button><button class="btn btn-primary">Güncelle</button></div>
        </form>
    </div></div>
</div>
@endforeach
@endsection
