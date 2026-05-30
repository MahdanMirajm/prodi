<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pegawai;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $pegawai = [
            [
                'nama_pegawai' => 'Fachruddin Azwari, ST., M.Si',
                'nip' => '197505212008121001',
                'gambar_pegawai' => 'Fachruddin-Azwari,-ST.,-M.-Si.jpg',
                'jabatan_id' => 2, // sesuaikan dengan ID jabatan 'Dosen'
            ],
            [
                'nama_pegawai' => 'Kemala Hadidjah, S.T, M.Si',
                'nip' => '198307182010122004',
                'gambar_pegawai' => 'Kemala-Hadidjah,-S.T,-M.Si.JPG',
                'jabatan_id' => 2, 
            ],
            [
                'nama_pegawai' => 'Adi Supriadi, S.Hut, M.Si',
                'nip' => '197510072008121001',
                'gambar_pegawai' => 'Adi-Supriadi,-S.-Hut,-M.Si.JPG',
                'jabatan_id' => 2,
            ],
            [
                'nama_pegawai' => 'Taufiq Rinda Alkas, S.Si, M.Pd',
                'nip' => '197805172009121002',
                'gambar_pegawai' => 'Taufiq-Rinda-Alkas,-S.Si,-M.Pd.jpg',
                'jabatan_id' => 2,
            ],
            [
                'nama_pegawai' => 'Haryatie Sarie, SP, MP',
                'nip' => '197810132009122001',
                'gambar_pegawai' => 'Haryatie-Sarie,-SP,-MP.JPG',
                'jabatan_id' => 2,
            ],
            [
                'nama_pegawai' => 'Martha Eka Wati, S.Hut, MP',
                'nip' => '197211072003122001',
                'gambar_pegawai' => 'Martha-Eka-Wati,-S.Hut,-MP.jpg',
                'jabatan_id' => 2,
            ],
            [
                'nama_pegawai' => 'Furqaan Hamsyani, S. Hut, M. Si',
                'nip' => '197901042010121002',
                'gambar_pegawai' => 'Furqaan-Hamsyani,-S.-Hut,-M.Si.JPG',
                'jabatan_id' => 2,
            ],
            [
                'nama_pegawai' => 'Arini Rajab, S.Si, M.Si',
                'nip' => '198812092014042001',
                'gambar_pegawai' => 'Arini-Rajab,-S.Si,-M.Si.JPG',
                'jabatan_id' => 2,
            ],
            [
                'nama_pegawai' => 'Nuzula Elfa Rahma, SP, M.Sc',
                'nip' => '198207132014042001',
                'gambar_pegawai' => 'Nuzula-Elfa-Rahma,-SP,-M.Sc.jpg',
                'jabatan_id' => 2,
            ],
            [
                'nama_pegawai' => 'Fiqriah Hanum Khumairah, SP, MP',
                'nip' => '199410252020122008',
                'gambar_pegawai' => 'Fiqriah-Hanum-Khumairah,-SP,-MP.JPG',
                'jabatan_id' => 2,
            ],
            [
                'nama_pegawai' => 'Chistine Benedicta, S.Hut, M.Ling',
                'nip' => '-',
                'gambar_pegawai' => 'Chistine-Benedicta,-S.Hut,-M.-Ling.jpg',
                'jabatan_id' => 2,
            ],
            [
                'nama_pegawai' => 'Wardatul Hidayah, S.Si., M.Si',
                'nip' => '-',
                'gambar_pegawai' => 'Wardatul-Hidayah,-S.Si.,-M.Si.png',
                'jabatan_id' => 2,
            ],
            [
                'nama_pegawai' => 'Joko Triyono, S.Kel',
                'nip' => '198110102014041001',
                'gambar_pegawai' => 'Joko-Triyono,-S.-Kel.JPG',
                'jabatan_id' => 4, //PLP
            ],
            [
                'nama_pegawai' => 'Rusli Wahyuni, A.Md',
                'nip' => '198205102010121005',
                'gambar_pegawai' => 'Rusli-Wahyuni,-A.-Md.JPG',
                'jabatan_id' => 4,
            ],
            [
                'nama_pegawai' => 'Estu Pangaribowo, A.Md',
                'nip' => '198201232010121003',
                'gambar_pegawai' => 'Estu-Pangaribowo,-A.-Md.JPG',
                'jabatan_id' => 4,
            ],
            [
                'nama_pegawai' => 'Elly Lismawati, S.H',
                'nip' => '197203312005012002',
                'gambar_pegawai' => 'Elly-Lismawati,-S.H-.JPG',
                'jabatan_id' => 3, //Admin
            ],
            [
                'nama_pegawai' => 'Annisa Aulia Rahman, S.Kom',
                'nip' => '-',
                'gambar_pegawai' => 'Annisa-Aulia-Rahman,-S.-Kom.JPG',
                'jabatan_id' => 3,
            ],

        ];

        foreach ($pegawai as $data) {
            Pegawai::create($data);
        }
        
    }
}
