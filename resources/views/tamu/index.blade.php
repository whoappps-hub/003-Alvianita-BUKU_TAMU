@extends('layouts.app')

@section('content')

<div class="glass rounded-3xl p-8 shadow-2xl border border-pink-100">

    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-4xl font-bold text-pink-500">
                🌸 Buku Tamu Industri
            </h1>

            <p class="text-pink-400 mt-2">
                Sistem Informasi Kunjungan Industri
            </p>

        </div>

        <a href="{{ route('tamu.create') }}"
           class="bg-pink-400 hover:bg-pink-500 text-white px-6 py-3 rounded-2xl shadow-lg transition duration-300 font-semibold">

            + Tambah Tamu

        </a>

    </div>

    <div class="overflow-x-auto rounded-3xl bg-white/70">

        <table class="w-full">

            <thead class="bg-pink-300 text-pink-900">

                <tr>

                    <th class="p-5">No</th>
                    <th class="p-5">Nama</th>
                    <th class="p-5">Instansi</th>
                    <th class="p-5">Tanggal</th>
                    <th class="p-5">Keperluan</th>
                    <th class="p-5">Kontak</th>
                    <th class="p-5">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @foreach($data as $item)

                <tr class="border-b border-pink-100 hover:bg-pink-50 transition duration-300">

                    <td class="p-5">
                        {{ $loop->iteration }}
                    </td>

                    <td class="p-5 font-semibold">
                        {{ $item->nama_pengunjung }}
                    </td>

                    <td class="p-5">
                        {{ $item->instansi_asal }}
                    </td>

                    <td class="p-5">
                        {{ $item->tanggal_kunjungan }}
                    </td>

                    <td class="p-5">
                        {{ $item->keperluan_kunjungan }}
                    </td>

                    <td class="p-5">
                        {{ $item->nomor_kontak }}
                    </td>

                    <td class="p-5 flex gap-2">

                        <a href="{{ route('tamu.edit', $item->id) }}"
                           class="bg-yellow-300 hover:bg-yellow-400 text-yellow-900 px-4 py-2 rounded-xl">

                            Edit

                        </a>

                        <form action="{{ route('tamu.destroy', $item->id) }}"
                              method="POST">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    onclick="return confirm('Yakin ingin menghapus data?')"
                                    class="bg-rose-400 hover:bg-rose-500 text-white px-4 py-2 rounded-xl">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection