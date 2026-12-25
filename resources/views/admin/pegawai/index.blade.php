<x-app-layout>
    <x-slot name="header">
        Pegawai
    </x-slot>

    <div class="page-stack">
        @if (session('success'))
            <div class="alert alert--success" role="status">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert--error" role="alert">
                <ul class="alert-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="split-grid-1-2">
            <!-- Form Tambah Pegawai -->
            <div class="col-span-1-lg">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Tambah pegawai baru</h3>
                    </div>
                    <form action="{{ route('admin.pegawai.store') }}" method="POST" enctype="multipart/form-data" class="card-body form-stack">
                        @csrf
                        <div>
                            <label for="pegawai_name" class="form-label">Nama lengkap</label>
                            <input id="pegawai_name" type="text" name="name" required class="form-input">
                        </div>
                        <div>
                            <label for="pegawai_email" class="form-label">Alamat email</label>
                            <input id="pegawai_email" type="email" name="email" required class="form-input" autocomplete="off">
                        </div>
                        <div>
                            <label for="pegawai_password" class="form-label">Kata sandi</label>
                            <input id="pegawai_password" type="password" name="password" required minlength="8" class="form-input" autocomplete="new-password">
                        </div>
                        <div>
                            <label for="pegawai_password_confirmation" class="form-label">Konfirmasi kata sandi</label>
                            <input id="pegawai_password_confirmation" type="password" name="password_confirmation" required minlength="8" class="form-input" autocomplete="new-password">
                        </div>
                        <div>
                            <label for="pegawai_photo" class="form-label">Foto profil <span class="text-muted-light">(opsional)</span></label>
                            <input id="pegawai_photo" type="file" name="profile_photo" accept="image/*" class="form-file">
                        </div>
                        <button type="submit" class="btn btn-dark btn-full mt-2">
                            Simpan pegawai
                        </button>
                    </form>
                </div>
            </div>

            <!-- Daftar Pegawai -->
            <div class="col-span-2-lg">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Daftar pegawai (admin)</h3>
                    </div>

                    <div class="table-scroll">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th scope="col">Pegawai</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Tanggal bergabung</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pegawais as $pegawai)
                                    <tr>
                                        <td>
                                            <div class="flex-gap-2">
                                                @if($pegawai->profile_photo)
                                                    <img class="avatar-sm" src="{{ asset('storage/' . $pegawai->profile_photo) }}" alt="{{ $pegawai->name }}">
                                                @else
                                                    <div class="avatar-sm-fallback" aria-hidden="true">
                                                        {{ substr($pegawai->name, 0, 1) }}
                                                    </div>
                                                @endif
                                                <div class="table-cell-title">{{ $pegawai->name }}</div>
                                            </div>
                                        </td>
                                        <td class="text-muted">{{ $pegawai->email }}</td>
                                        <td class="text-muted font-mono-num whitespace-nowrap">{{ $pegawai->created_at->format('d M Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if($pegawais->isEmpty())
                            <div class="table-empty--sm">Belum ada pegawai yang terdaftar</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
