import NavbarComponent from "@/Components/NavbarComponent";
import { Head, router } from "@inertiajs/react";
import React from "react";

export default function RincianPage({ campaign, nominalsCount, feeRate = 0.05 }) {
    const collected = Number(campaign?.collected) || 0;
    const withdrawn = Number(nominalsCount) || 0;

    // Satu sumber kebenaran untuk fee
    const FEE = (Number(feeRate) >= 0 && Number(feeRate) <= 1) ? Number(feeRate) : 0.05;
    const NET = 1 - FEE;

    // Hitung sekali, hindari selisih pembulatan dobel
    const biayaKelola = Math.floor(collected * FEE);
    const danaPenggalang = collected - biayaKelola;
    const sisaDana = Math.max(0, danaPenggalang - withdrawn);

    // Label persen dinamis → tidak hardcode 20/80
    const pctFee = Math.round(FEE * 100);
    const pctNet = Math.round(NET * 100);

    const rupiah = (n) =>
        new Intl.NumberFormat("id-ID", {
            style: "currency",
            currency: "IDR",
            maximumFractionDigits: 0,
        }).format(Number(n || 0));

    return (
        <section className="min-h-screen w-full bg-gray-100">
            <NavbarComponent />
            <Head title="Rincian" />

            <div className="max-w-5xl w-full mx-auto px-4 py-6 bg-gray-100 rounded shadow mt-6 mb-12">
                {/* Tombol kembali */}
                <div className="flex items-center justify-between mb-6">
                    <button
                        type="button"
                        onClick={() => {
                            if (typeof window !== "undefined" && window.history.length > 1) {
                                window.history.back();
                            } else {
                                router.get("/"); // fallback
                            }
                        }}
                        className="btn btn-outline btn-sm gap-2 bg-black text-white"
                        aria-label="Kembali ke halaman sebelumnya"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.5" d="M10.5 19.5L3 12l7.5-7.5M3 12h18" />
                        </svg>
                        Kembali
                    </button>

                    <h1 className="text-2xl font-bold text-center text-black flex-1 -ml-10">Rincian Dana</h1>
                    <span className="w-[72px]" /> {/* spacer */}
                </div>

                <div className="overflow-x-auto text-black">
                    <table className="table w-full">
                        <thead>
                            <tr>
                                <th className="text-left text-black" scope="col">%</th>
                                <th className="text-left text-black" scope="col">Keterangan</th>
                                <th className="text-right text-black" scope="col">Rp</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">100%</th>
                                <td>Dana Terkumpul</td>
                                <td className="text-right">{rupiah(collected)}</td>
                            </tr>
                            <tr>
                                <th scope="row">{pctFee}%</th>
                                <td>Biaya Pengelolaan</td>
                                <td className="text-right">{rupiah(biayaKelola)}</td>
                            </tr>
                            <tr>
                                <th scope="row">{pctNet}%</th>
                                <td>Dana Penggalang</td>
                                <td className="text-right">{rupiah(danaPenggalang)}</td>
                            </tr>
                            <tr>
                                <th scope="row">…</th>
                                <td>Sudah Dicairkan</td>
                                <td className="text-right">{rupiah(withdrawn)}</td>
                            </tr>
                            <tr>
                                <th scope="row">…</th>
                                <td>Sisa Dana</td>
                                <td className="text-right">{rupiah(sisaDana)}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div className="bg-base-200 rounded-lg text-justify p-4 mt-8">
                    <p>
                        Dana pengelolaan digunakan untuk pengembangan dan operasional “Riau Berbagi”, informasi berkaitan dengan pengelolaan dana tersebut dapat dilihat pada Peraturan Menteri Keuangan Nomor 29 tahun 1980, dengan ketentuan sebagai berikut.
                    </p>
                    <a
                        href="https://peraturan.bpk.go.id/Details/66625/pp-no-29-tahun-1980"
                        target="_blank"
                        rel="noopener noreferrer"
                        className="btn btn-warning mt-4"
                    >
                        Lihat Peraturan
                    </a>
                </div>
                <div className="bg-blue-500 rounded-lg text-justify p-4 mt-8">
                    <p>
                        laporan mengenai dana yang telah terkumpul, jika ada pertanyaan lebih lanjut dapat menanyakan kepada kami melalu fitur kontak di atas, terima kasih
                    </p>
                </div>
            </div>
        </section>
    );
}
