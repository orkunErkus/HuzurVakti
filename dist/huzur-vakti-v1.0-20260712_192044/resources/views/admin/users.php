<?php
/**
 * Kullanic Yonetimi Sayfasi
 * @var array $users
 * @var int $totalUsers
 * @var int $currentPage
 * @var int $totalPages
 */
?>

<?php $__env->startSection('title', 'Kullanici Yonetimi'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-100 dark:bg-gray-900" x-data="usersApp()" x-init="init()">

    <!-- Top Bar -->
    <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <h1 class="text-lg font-bold text-gray-800 dark:text-white">Kullanici Yonetimi</h1>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-6">

        <!-- Search & Filters -->
        <div class="flex flex-col sm:flex-row gap-3 mb-6">
            <div class="relative flex-1">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    type="text"
                    x-model="searchQuery"
                    @input.debounce.300ms="searchUsers()"
                    placeholder="Kullanici ara..."
                    class="w-full bg-white dark:bg-gray-800 text-gray-800 dark:text-white rounded-xl pl-10 pr-4 py-3 text-sm border border-gray-200 dark:border-gray-700 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                />
            </div>
            <select
                x-model="filterRole"
                @change="searchUsers()"
                class="bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-xl px-4 py-3 text-sm border border-gray-200 dark:border-gray-700 focus:ring-2 focus:ring-emerald-500"
            >
                <option value="">Tum Roller</option>
                <option value="user">Kullanici</option>
                <option value="admin">Admin</option>
                <option value="moderator">Moderator</option>
            </select>
            <select
                x-model="filterStatus"
                @change="searchUsers()"
                class="bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-xl px-4 py-3 text-sm border border-gray-200 dark:border-gray-700 focus:ring-2 focus:ring-emerald-500"
            >
                <option value="">Tum Durumlar</option>
                <option value="active">Aktif</option>
                <option value="inactive">Pasif</option>
                <option value="blocked">Engelli</option>
            </select>
        </div>

        <!-- Bulk Actions -->
        <div x-show="selectedUsers.length > 0" class="bg-emerald-50 dark:bg-emerald-900/20 rounded-xl p-3 mb-4 flex items-center justify-between">
            <span class="text-sm text-emerald-700 dark:text-emerald-400 font-semibold" x-text="`${selectedUsers.length} kullanici secildi`"></span>
            <div class="flex gap-2">
                <button @click="bulkAction('activate')" class="px-3 py-1.5 bg-emerald-600 text-white rounded-lg text-xs font-semibold hover:bg-emerald-700">Aktiflesdir</button>
                <button @click="bulkAction('deactivate')" class="px-3 py-1.5 bg-yellow-600 text-white rounded-lg text-xs font-semibold hover:bg-yellow-700">Pasiflesdir</button>
                <button @click="bulkAction('block')" class="px-3 py-1.5 bg-red-600 text-white rounded-lg text-xs font-semibold hover:bg-red-700">Engelle</button>
            </div>
        </div>

        <!-- Users Table -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-750 border-b border-gray-200 dark:border-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-left">
                                <input type="checkbox" @change="toggleAll($event)" class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"/>
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase">Kullanici</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase hidden md:table-cell">Telefon</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase">Durum</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase hidden lg:table-cell">Rol</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase hidden lg:table-cell">Son Giris</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase">Islemler</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        <?php foreach($users ?? [] as $u): ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                                <td class="px-4 py-3">
                                    <input type="checkbox" value="<?php echo e($u['id']); ?>" class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"/>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <?php if(!empty($u['avatar'])): ?>
                                            <img src="<?php echo e($u['avatar']); ?>" class="w-9 h-9 rounded-full object-cover"/>
                                        <?php else: ?>
                                            <div class="w-9 h-9 bg-emerald-100 dark:bg-emerald-900/30 rounded-full flex items-center justify-center">
                                                <span class="text-sm font-bold text-emerald-600 dark:text-emerald-400"><?php echo e(mb_substr($u['name'] ?? 'K', 0, 1)); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="font-semibold text-gray-800 dark:text-white text-sm"><?php echo e($u['name'] ?? ''); ?></div>
                                            <div class="text-gray-400 text-xs"><?php echo e($u['email'] ?? ''); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400 hidden md:table-cell"><?php echo e($u['phone'] ?? '-'); ?></td>
                                <td class="px-4 py-3">
                                    <?php
                                    $statusClasses = [
                                        'active' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                                        'inactive' => 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400',
                                        'blocked' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                                    ];
                                    $statusLabels = [
                                        'active' => 'Aktif',
                                        'inactive' => 'Pasif',
                                        'blocked' => 'Engelli',
                                    ];
                                    ?>
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold <?php echo e($statusClasses[$u['status']] ?? $statusClasses['active']); ?>">
                                        <?php echo e($statusLabels[$u['status']] ?? $u['status']); ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400 hidden lg:table-cell">
                                    <?php echo e(ucfirst($u['role'] ?? 'user')); ?>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-400 hidden lg:table-cell"><?php echo e($u['last_login'] ?? '-'); ?></td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-1">
                                        <button @click="editUser(<?php echo e($u['id']); ?>)" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700" title="Duzenle">
                                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <button @click="toggleUserStatus(<?php echo e($u['id']; ?>, '<?php echo e($u['status']); ?>')" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700" title="Durum Degistir">
                                            <svg class="w-4 h-4 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                        </button>
                                        <button @click="resetPassword(<?php echo e($u['id']); ?>)" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700" title="Sifre Sifirla">
                                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                        </button>
                                        <button @click="changeRole(<?php echo e($u['id']); ?>, '<?php echo e($u['role']); ?>')" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700" title="Rol Degistir">
                                            <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="flex items-center justify-between mt-6">
            <div class="text-sm text-gray-500 dark:text-gray-400">
                Toplam <?php echo e($totalUsers ?? 0); ?> kullanici
            </div>
            <div class="flex items-center gap-2">
                <?php if(($currentPage ?? 1) > 1): ?>
                    <a href="?page=<?php echo e($currentPage - 1); ?>" class="px-3 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg text-sm text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-750">Onceki</a>
                <?php endif; ?>
                <?php for($p = 1; $p <= ($totalPages ?? 1); $p++): ?>
                    <a href="?page=<?php echo e($p); ?>" class="w-9 h-9 flex items-center justify-center rounded-lg text-sm font-semibold <?php echo e($p == ($currentPage ?? 1) ? 'bg-emerald-600 text-white' : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400'); ?>"><?php echo e($p); ?></a>
                <?php endfor; ?>
                <?php if(($currentPage ?? 1) < ($totalPages ?? 1)): ?>
                    <a href="?page=<?php echo e($currentPage + 1); ?>" class="px-3 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg text-sm text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-750">Sonraki</a>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- Edit User Modal -->
    <div x-show="showEditModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="fixed inset-0 bg-black/50" @click="showEditModal = false"></div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl w-full max-w-md p-6 relative z-10">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Kullanici Duzenle</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Ad</label>
                    <input x-model="editForm.name" type="text" class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500"/>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">E-posta</label>
                    <input x-model="editForm.email" type="email" class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500"/>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Rol</label>
                    <select x-model="editForm.role" class="w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-xl px-4 py-3 text-sm border-0 focus:ring-2 focus:ring-emerald-500">
                        <option value="user">Kullanici</option>
                        <option value="admin">Admin</option>
                        <option value="moderator">Moderator</option>
                    </select>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button @click="showEditModal = false" class="flex-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-3 rounded-xl font-semibold text-sm">Iptal</button>
                <button @click="saveUser()" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white py-3 rounded-xl font-semibold text-sm transition-colors">Kaydet</button>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function usersApp() {
    return {
        searchQuery: '<?php echo e($search ?? ""); ?>',
        filterRole: '',
        filterStatus: '',
        selectedUsers: [],
        showEditModal: false,
        editForm: { id: null, name: '', email: '', role: 'user' },
        init() {},
        searchUsers() {
            window.location.href = `/admin/users?search=${this.searchQuery}&role=${this.filterRole}&status=${this.filterStatus}`;
        },
        toggleAll(e) {
            if (e.target.checked) {
                this.selectedUsers = document.querySelectorAll('tbody input[type="checkbox"]').values().map(cb => cb.value).toArray();
            } else {
                this.selectedUsers = [];
            }
        },
        editUser(id) {
            // Fetch user data and open modal
            fetch(`/api/admin/users/${id}`)
                .then(r => r.json())
                .then(data => {
                    this.editForm = data.user;
                    this.showEditModal = true;
                });
        },
        saveUser() {
            fetch(`/api/admin/users/${this.editForm.id}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify(this.editForm)
            }).then(() => { this.showEditModal = false; location.reload(); });
        },
        toggleUserStatus(id, currentStatus) {
            const newStatus = currentStatus === 'active' ? 'blocked' : 'active';
            if (confirm(`Kullaniciyi ${newStatus === 'active' ? 'aktiflesdirmek' : 'engellemek'} istediginize emin misiniz?`)) {
                fetch(`/api/admin/users/${id}/status`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ status: newStatus })
                }).then(() => location.reload());
            }
        },
        resetPassword(id) {
            if (confirm('Kullanicinin sifresini sifirlamak istediginize emin misiniz?')) {
                fetch(`/api/admin/users/${id}/reset-password`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                }).then(() => alert('Sifre sifirlandi.'));
            }
        },
        changeRole(id, currentRole) {
            const roles = ['user', 'admin', 'moderator'];
            const newRole = prompt('Yeni rol girin (user, admin, moderator):', currentRole);
            if (newRole && roles.includes(newRole)) {
                fetch(`/api/admin/users/${id}/role`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ role: newRole })
                }).then(() => location.reload());
            }
        },
        bulkAction(action) {
            if (!confirm(`Secili kullanicilar uzerinde ${action} islemi yapilacak. Emin misiniz?`)) return;
            fetch('/api/admin/users/bulk', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ action: action, ids: this.selectedUsers })
            }).then(() => location.reload());
        }
    };
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_except(get_defined_vars(), array('__data', '__path')))->render(); ?>
