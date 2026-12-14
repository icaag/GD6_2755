import { useEffect, useState } from 'react'; // DIUBAH: useEffect ditambahkan
import KonserCard from '../components/KonserCard';
import Pemberitahuan from '../components/Pemberitahuan'; // BARU
import { getDaftarKonser } from '../services/api'; // BARU

// DIUBAH: DATA_CONTOH dihapus. Data sekarang datang dari API.

export default function DaftarKonser() {
    const [daftar, setDaftar] = useState([]); // BARU
    const [memuat, setMemuat] = useState(true); // BARU
    const [error, setError] = useState(''); // BARU
    const [kataKunci, setKataKunci] = useState('');

    // BARU: mengambil data sekali, saat komponen pertama kali tampil.
    useEffect(() => {
        let abaikan = false;
        getDaftarKonser()
        .then((data) => {
        if (!abaikan) setDaftar(data);
        })
        .catch((err) => {
        if (!abaikan) setError(err.message);
        })
        .finally(() => {
        if (!abaikan) setMemuat(false);
        });
        return () => {
        abaikan = true;
        };
    }, [ ]);

    const tampil = daftar.filter((konser) => // DIUBAH: DATA_CONTOH menjadi daftar
        konser.nama.toLowerCase().includes(kataKunci.toLowerCase()),
    );

    if (memuat) return <Pemberitahuan>Memuat daftar konser...</Pemberitahuan>; // BARU
    if (error) return <Pemberitahuan jenis="error">{error}</Pemberitahuan>; // BARU

    return (
        <section>
            <h1>Daftar Konser</h1>
            <input
                type="search"
                className="cari"
                placeholder="Cari nama konser"
                value={kataKunci}
                onChange={(e) => setKataKunci(e.target.value)}
            />

            {tampil.length === 0 ? ( // DIUBAH
            <Pemberitahuan>Tidak ada konser yang cocok.</Pemberitahuan>
            ) : (
                <div className="grid">
                    {tampil.map((konser) => (
                    <KonserCard key={konser.id} konser={konser} />
                    ))}
                </div>
            )}
        </section>
    );
}