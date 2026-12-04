<section class="space-y-4">
    <header>
        <h2 class="text-base font-extrabold text-gray-800">
            Hapus Akun
        </h2>
        <p class="mt-1 text-xs text-gray-500">
            Setelah akunmu dihapus, seluruh riwayat siklus dan data pribadimu di cloud akan dihapus secara permanen.
        </p>
    </header>

    <button type="button" onclick="openDeleteAccountModal()" style="background: #e11d48; box-shadow: 0 4px 12px rgba(225, 29, 72, 0.28);" class="text-xs font-extrabold text-white px-5 py-2.5 rounded-2xl hover:opacity-95 transition">
        Hapus Akun Saya
    </button>

    <!-- Pop-up Modal Konfirmasi Hapus Akun (Seragam dengan Pop-up Hapus Dashboard) -->
    <div id="delete-account-modal" onclick="closeDeleteAccountModal()" style="background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(4px); padding: 20px;" class="fixed inset-0 {{ $errors->userDeletion->isNotEmpty() ? 'flex' : 'hidden' }} items-center justify-center z-50">
        <div onclick="event.stopPropagation()" style="max-width: 390px; width: 100%; background: #ffffff; border: 2px solid #fb7185; border-radius: 28px; padding: 26px;" class="shadow-2xl mx-auto text-center">
            
            <!-- Ikon Lingkaran Pink -->
            <div style="width: 56px; height: 56px; background: #ffe4e6; color: #e11d48;" class="rounded-full flex items-center justify-center mx-auto mb-4">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="3 6 5 6 21 6"></polyline>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    <line x1="10" y1="11" x2="10" y2="17"></line>
                    <line x1="14" y1="11" x2="14" y2="17"></line>
                </svg>
            </div>

            <h3 class="text-lg font-extrabold text-gray-900">Yakin ingin menghapus akunmu?</h3>
            <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">
                Seluruh catatan siklus dan data pribadimu akan dihapus permanen dari cloud. Masukkan kata sandi untuk melanjutkan.
            </p>

            <form method="post" action="{{ route('profile.destroy') }}" class="mt-4">
                @csrf
                @method('delete')

                <div>
                    <input type="password" name="password" placeholder="Masukkan kata sandimu..." required class="w-full rounded-2xl border-rose-200 text-sm text-center focus:border-rose-500 focus:ring-rose-500">
                    @if($errors->userDeletion->get('password'))
                        <p class="text-xs text-rose-600 font-bold mt-1.5">{{ $errors->userDeletion->first('password') }}</p>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-3 mt-5">
                    <button type="button" onclick="closeDeleteAccountModal()" style="background: #fff1f2 !important; color: #e11d48 !important; border: 1.5px solid #fecdd3 !important; box-shadow: none !important;" class="py-2.5 rounded-2xl text-xs font-extrabold hover:bg-rose-100 transition">
                        Batal
                    </button>
                    <button type="submit" style="background: #fb7185 !important; color: #ffffff !important; box-shadow: 0 4px 12px rgba(251, 113, 133, 0.35) !important;" class="py-2.5 rounded-2xl text-xs font-extrabold hover:opacity-95 transition">
                        Ya, Hapus Akun
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openDeleteAccountModal() {
            const modal = document.getElementById('delete-account-modal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }
        function closeDeleteAccountModal() {
            const modal = document.getElementById('delete-account-modal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }
    </script>
</section>
