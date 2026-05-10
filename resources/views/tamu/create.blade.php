@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="glass rounded-3xl p-10 shadow-2xl">

        <div class="mb-8">

            <h1 class="text-4xl font-bold text-pink-500">
                🌸 Tambah Tamu
            </h1>

            <p class="text-pink-400 mt-2">
                Input data kunjungan industri
            </p>

        </div>

        <form action="{{ route('tamu.store') }}"
              method="POST"
              class="space-y-6">

            @csrf

            <div>

                <label class="block mb-2 font-semibold text-pink-700">
                    Nama Pengunjung
                </label>

                <input type="text"
                       name="nama_pengunjung"
                       class="w-full p-4 rounded-2xl border border-pink-200 focus:outline-none focus:ring-2 focus:ring-pink-300">

            </div>

            <div>

                <label class="block mb-2 font-semibold text-pink-700">
                    Instansi Asal
                </label>

                <input type="text"
                       name="instansi_asal"
                       class="w-full p-4 rounded-2xl border border-pink-200 focus:outline-none focus:ring-2 focus:ring-pink-300">

            </div>

            <div>

                <label class="block mb-2 font-semibold text-pink-700">
                    Tanggal Kunjungan
                </label>

                <input type="date"
                       name="tanggal_kunjungan"
                       class="w-full p-4 rounded-2xl border border-pink-200 focus:outline-none focus:ring-2 focus:ring-pink-300">

            </div>

            <div>

                <label class="block mb-2 font-semibold text-pink-700">
                    Keperluan Kunjungan
                </label>

                <input type="text"
                       name="keperluan_kunjungan"
                       class="w-full p-4 rounded-2xl border border-pink-200 focus:outline-none focus:ring-2 focus:ring-pink-300">

            </div>

            <div>

                <label class="block mb-2 font-semibold text-pink-700">
                    Nomor Kontak
                </label>

                <input type="text"
                       name="nomor_kontak"
                       class="w-full p-4 rounded-2xl border border-pink-200 focus:outline-none focus:ring-2 focus:ring-pink-300">

            </div>

            <div class="flex gap-4">

                <button type="submit"
                        class="bg-pink-400 hover:bg-pink-500 text-white px-8 py-4 rounded-2xl shadow-lg">

                    Simpan

                </button>

                <a href="{{ route('tamu.index') }}"
                   class="bg-slate-300 hover:bg-slate-400 px-8 py-4 rounded-2xl">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

@endsection