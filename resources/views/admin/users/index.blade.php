@extends('layouts.app')

@section('title', 'Kelola Pengguna')
@section('header', 'Manajemen Pengguna Sistem')

@section('content')
<div class="space-y-6">
    <!-- Form Tambah Pengguna -->
    <section aria-label="Tambah Pengguna Baru" class="bg-white p-5 sm:p-6 rounded-2xl border border-[#D8D5CB]">
        <h2 class="font-display font-bold text-base text-[#1A1D1B] mb-4">Tambah Pengguna Baru</h2>
        <form action="{{ route('admin.users.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end" onsubmit="setSubmittingState(this, 'Menyimpan...')">
            @csrf
            <div class="lg:col-span-3">
                <label for="user_nama" class="block text-xs font-semibold text-[#484D48] mb-1">Nama Lengkap</label>
                <input id="user_nama" type="text" name="nama" value="{{ old('nama') }}" required
                    class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
            </div>
            <div class="lg:col-span-3">
                <label for="user_email" class="block text-xs font-semibold text-[#484D48] mb-1">Email</label>
                <input id="user_email" type="email" name="email" value="{{ old('email') }}" required
                    class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
            </div>
            <div class="lg:col-span-2">
                <label for="user_password" class="block text-xs font-semibold text-[#484D48] mb-1">Password</label>
                <input id="user_password" type="password" name="password" required minlength="6"
                    class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
            </div>
            <div class="lg:col-span-2">
                <label for="user_role" class="block text-xs font-semibold text-[#484D48] mb-1">Hak Akses (Role)</label>
                <select id="user_role" name="role" required
                    class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
                    <option value="kasir">Kasir</option>
                    <option value="owner">Owner</option>
                    @if($isSuperAdmin)
                        <option value="admin">Admin</option>
                    @endif
                </select>
            </div>
            <div class="lg:col-span-2">
                <button type="submit"
                    class="w-full min-h-[44px] bg-[#2D5A3F] hover:bg-[#21442F] text-white font-semibold py-2.5 px-4 rounded-lg text-sm transition-colors">
                    Simpan Pengguna
                </button>
            </div>
        </form>
    </section>

    <!-- Tabel Daftar Pengguna -->
    <section aria-label="Daftar Akun Staf & Pemilik" class="bg-white rounded-2xl border border-[#D8D5CB] overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-[#D8D5CB] flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-display font-bold text-base text-[#1A1D1B]">Daftar Akun Staf &amp; Pemilik</h2>
            @if(!$isSuperAdmin)
                <span class="text-xs text-[#484D48]">Mode Admin: tambah akun, ubah nama, dan ganti password</span>
            @endif
        </div>
        <div class="overflow-x-auto pb-28 -mb-28">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#EAE8E1] text-[#484D48] border-b border-[#D8D5CB]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama</th>
                        <th class="px-5 py-3 font-semibold">Email</th>
                        <th class="px-5 py-3 font-semibold">Role</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D8D5CB]">
                    @forelse($users as $user)
                        <tr class="hover:bg-[#F2F1ED]/50">
                            <td class="px-5 py-3.5 font-semibold text-[#1A1D1B]">{{ $user->nama }}</td>
                            <td class="px-5 py-3.5 text-[#484D48]">{{ $user->email }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-semibold uppercase
                                    {{ $user->role === 'super_admin' ? 'bg-[#1E221F] text-white' : ($user->role === 'admin' ? 'bg-[#2D5A3F] text-white' : ($user->role === 'owner' ? 'bg-[#FEFCE8] text-[#A16207] border border-[#FDE68A]' : 'bg-[#F2F1ED] text-[#1A1D1B] border border-[#D8D5CB]')) }}">
                                    {{ str_replace('_', ' ', $user->role) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                @if($user->status_aktif)
                                    <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-semibold bg-[#ECFDF5] text-[#166534] border border-[#A7F3D0]">Aktif</span>
                                @else
                                    <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-semibold bg-[#FEF2F2] text-[#B91C1C] border border-[#FECACA]">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                @if($isSuperAdmin || $user->role !== 'super_admin')
                                    <div class="relative inline-block text-left action-menu-wrapper">
                                        <button type="button" onclick="toggleActionMenu(this)" aria-haspopup="menu" aria-expanded="false" aria-label="Pengaturan aksi {{ $user->nama }}"
                                            class="action-menu-trigger min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/60 hover:bg-[#EAE8E1] text-[#1A1D1B] transition-colors">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            </svg>
                                        </button>
                                        <div role="menu" class="action-menu-dropdown hidden absolute right-0 mt-1.5 w-44 rounded-xl bg-white border border-[#D8D5CB] shadow-xl z-30 py-1.5 text-left">
                                            <button type="button" role="menuitem"
                                                onclick="closeAllActionMenus(); openEditModal({{ $user->id_pengguna }}, '{{ addslashes($user->nama) }}', '{{ $user->email }}', '{{ $user->role }}', this)"
                                                class="w-full text-left px-4 min-h-[40px] text-xs font-semibold text-[#A16207] hover:bg-[#FEFCE8]">
                                                Edit
                                            </button>
                                            @if($isSuperAdmin && $user->role !== 'super_admin' && $user->id_pengguna !== auth()->id())
                                                <form action="{{ route('admin.users.toggle', $user->id_pengguna) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" role="menuitem"
                                                        class="w-full text-left px-4 min-h-[40px] text-xs font-semibold {{ $user->status_aktif ? 'text-[#484D48] hover:bg-[#F2F1ED]' : 'text-[#166534] hover:bg-[#ECFDF5]' }}">
                                                        {{ $user->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>
                                            @endif
                                            @if($user->role !== 'super_admin' && $user->id_pengguna !== auth()->id() && ($isSuperAdmin || $user->role !== 'admin'))
                                                <form action="{{ route('admin.users.destroy', $user->id_pengguna) }}" method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus permanen akun {{ addslashes($user->nama) }}? Tindakan ini tidak dapat dibatalkan.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" role="menuitem"
                                                        class="w-full text-left px-4 min-h-[40px] text-xs font-semibold text-[#B91C1C] hover:bg-[#FEF2F2]">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <span class="text-xs text-[#606660]">Terlindungi</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <p class="text-sm font-semibold text-[#1A1D1B]">Belum ada akun pengguna terdaftar.</p>
                                <p class="text-xs text-[#484D48] mt-1">Buat akun kasir atau owner melalui formulir di atas.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-[#D8D5CB] relative z-10 bg-white">
            {{ $users->links() }}
        </div>
    </section>
</div>

<!-- Modal Edit Pengguna -->
<div id="editModal" role="dialog" aria-modal="true" aria-labelledby="editUserModalTitle"
    onclick="if(event.target===this) closeEditModal()"
    class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-[#D8D5CB]">
        <h3 id="editUserModalTitle" class="font-display font-bold text-lg text-[#1A1D1B] mb-4">Edit Data Pengguna</h3>
        <form id="editForm" method="POST" class="space-y-4" onsubmit="setSubmittingState(this, 'Menyimpan...')">
            @csrf
            @method('PUT')
            <div>
                <label for="edit_nama" class="block text-sm font-medium text-[#1A1D1B] mb-1">Nama Lengkap</label>
                <input type="text" id="edit_nama" name="nama" required
                    class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
            </div>

            @if($isSuperAdmin)
                <div>
                    <label for="edit_email" class="block text-sm font-medium text-[#1A1D1B] mb-1">Email</label>
                    <input type="email" id="edit_email" name="email" required
                        class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
                </div>
                <div id="edit_role_group">
                    <label for="edit_role" class="block text-sm font-medium text-[#1A1D1B] mb-1">Role</label>
                    <select id="edit_role" name="role" required
                        class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
                        <option value="kasir">Kasir</option>
                        <option value="owner">Owner</option>
                        <option value="admin">Admin</option>
                        <option value="super_admin">Super Admin</option>
                    </select>
                </div>
                <div>
                    <label for="edit_password" class="block text-sm font-medium text-[#1A1D1B] mb-1">Password Baru <span class="text-xs text-[#484D48]">(Kosongkan jika tidak diubah)</span></label>
                    <input id="edit_password" type="password" name="password" minlength="6"
                        class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
                </div>
            @else
                <div>
                    <label for="edit_password_lama" class="block text-sm font-medium text-[#1A1D1B] mb-1">Password Lama <span class="text-xs text-[#484D48]">(Wajib jika ganti password)</span></label>
                    <input id="edit_password_lama" type="password" name="password_lama"
                        class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
                </div>
                <div>
                    <label for="edit_password" class="block text-sm font-medium text-[#1A1D1B] mb-1">Password Baru <span class="text-xs text-[#484D48]">(Kosongkan jika tidak diubah)</span></label>
                    <input id="edit_password" type="password" name="password" minlength="6"
                        class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-[#D8D5CB] bg-[#F2F1ED]/50 text-sm text-[#1A1D1B]">
                </div>
            @endif

            <div class="flex justify-end gap-2 pt-3 border-t border-[#D8D5CB]">
                <button type="button" onclick="closeEditModal()" class="min-h-[44px] px-4 py-2 text-sm text-[#484D48] hover:bg-[#EAE8E1] rounded-lg">Batal</button>
                <button type="submit" class="min-h-[44px] px-4 py-2 text-sm bg-[#2D5A3F] hover:bg-[#21442F] text-white font-semibold rounded-lg">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    let lastUserTrigger = null;
    const isSuperAdmin = @json($isSuperAdmin);

    function openEditModal(id, nama, email, role, triggerEl) {
        lastUserTrigger = triggerEl || document.activeElement;
        document.getElementById('editForm').action = `/admin/users/${id}`;
        document.getElementById('edit_nama').value = nama;

        if (isSuperAdmin) {
            document.getElementById('edit_email').value = email;
            const roleSelect = document.getElementById('edit_role');
            const superOption = roleSelect.querySelector('option[value="super_admin"]');
            if (role === 'super_admin') {
                if (superOption) superOption.hidden = false;
                roleSelect.value = 'super_admin';
                roleSelect.disabled = true;
                // Ensure role is submitted even when disabled
                let hiddenRole = document.getElementById('hidden_edit_role');
                if (!hiddenRole) {
                    hiddenRole = document.createElement('input');
                    hiddenRole.type = 'hidden';
                    hiddenRole.id = 'hidden_edit_role';
                    hiddenRole.name = 'role';
                    document.getElementById('editForm').appendChild(hiddenRole);
                }
                hiddenRole.value = 'super_admin';
            } else {
                if (superOption) superOption.hidden = true;
                roleSelect.disabled = false;
                roleSelect.value = role;
                const hiddenRole = document.getElementById('hidden_edit_role');
                if (hiddenRole) hiddenRole.remove();
            }
        } else {
            const oldPw = document.getElementById('edit_password_lama');
            if (oldPw) oldPw.value = '';
        }

        document.getElementById('edit_password').value = '';
        document.getElementById('editModal').classList.remove('hidden');
        document.getElementById('editModal').classList.add('flex');
        document.getElementById('edit_nama').focus();
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
        document.getElementById('editModal').classList.remove('flex');
        if (lastUserTrigger) lastUserTrigger.focus();
    }

    window.closeActiveModals = function () {
        if (!document.getElementById('editModal').classList.contains('hidden')) closeEditModal();
    };
</script>
@endsection
