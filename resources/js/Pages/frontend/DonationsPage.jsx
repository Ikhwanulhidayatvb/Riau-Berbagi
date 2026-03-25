import React, { useEffect, useMemo, useRef } from "react";
import { Head, Link, usePage, router } from "@inertiajs/react";
import NavbarComponent from "@/Components/NavbarComponent";
import FooterComponent from "@/Components/FooterComponent";

export default function DonationsPage() {
    const { categories = [], campaigns = [], selectedCategoryId = null, justPaid } = usePage().props;

    // key memastikan re-render saat collected berubah
    const campaignsKey = useMemo(
        () => campaigns.map((c) => `${c.id}-${c.collected}`).join("|"),
        [campaigns]
    );

    // reload ringan seperti Homepage
    const reloadingRef = useRef(false);
    const reloadCampaigns = () => {
        if (reloadingRef.current) return;
        reloadingRef.current = true;
        router.reload({
            only: ["campaigns"],
            preserveScroll: true,
            preserveState: false,
            onFinish: () => {
                reloadingRef.current = false;
            },
        });
    };

    useEffect(() => {
        if (!campaigns.length) reloadCampaigns();
        if (justPaid) reloadCampaigns();
        const onShow = () => reloadCampaigns();
        window.addEventListener("pageshow", onShow);
        return () => window.removeEventListener("pageshow", onShow);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [justPaid]);

    const rupiah = (n) =>
        new Intl.NumberFormat("id-ID", {
            style: "currency",
            currency: "IDR",
            maximumFractionDigits: 0,
        }).format(Number(n || 0));

    const goCategory = (id) => {
        const params = id ? { category_id: id } : {};
        router.get(route("donations"), params, {
            preserveScroll: true,
            preserveState: true,
            replace: true,
        });
    };

    return (
        <div className="flex flex-col min-h-screen bg-gray-100">
            <Head title="Donasi" />
            <NavbarComponent />

            <main className="flex-grow">
                <div className="relative bg-white border-y">
                    <section className="bg-white/90">
                        <div className="flex flex-wrap gap-3 items-center">
                            {/* Tombol 'Semua' */}
                            <button
                                onClick={() => goCategory(null)}
                                className={`inline-flex items-center gap-3 px-5 py-2.5 rounded-full transition
          ${!selectedCategoryId
                                        ? "bg-blue-600 text-white shadow"
                                        : "bg-white text-gray-800 border hover:bg-blue-50"}`}
                                aria-pressed={!selectedCategoryId}
                            >
                                <span className="inline-grid place-items-center w-6 h-6 rounded-full bg-blue-100">◎</span>
                                <span className="font-medium">Semua</span>
                            </button>

                            {/* Daftar kategori */}
                            {categories.map((c) => (
                                <button
                                    key={c.id}
                                    onClick={() => goCategory(c.id)}
                                    className={`inline-flex items-center gap-3 px-5 py-2.5 rounded-full transition
            ${selectedCategoryId === c.id
                                            ? "bg-blue-600 text-white shadow"
                                            : "bg-white text-gray-800 border hover:bg-blue-50"}`}
                                    aria-pressed={selectedCategoryId === c.id}
                                    title={c.title}
                                >
                                    {c.file && (
                                        <img
                                            src={c.file}
                                            alt={c.title}
                                            className="w-6 h-6 rounded object-cover"
                                            loading="lazy"
                                        />
                                    )}
                                    <span className="font-medium">{c.title}</span>
                                </button>
                            ))}
                        </div>
                    </section>
                </div>

                {/* Hero / header singkat biar mirip homepage */}
                <section className="px-4 py-10 max-w-6xl mx-auto">
                    <div className="mb-6">
                        <h1 className="text-2xl md:text-3xl font-bold text-gray-800">Pilihan Donasi</h1>
                        <p className="text-gray-600 mt-1">
                            Pilih kategori untuk melihat campaign yang relevan.
                        </p>

                        {/* Ajakan dukungan */}
                        <p className="text-gray-700 mt-3">
                            Dukunganmu sekecil apa pun bisa jadi harapan besar bagi mereka yang sedang kesulitan.
                            Jika belum bisa berdonasi, kamu juga bisa <span className="font-semibold">mendoakan</span> dan
                            <span className="font-semibold"> membagikan</span> halaman ini agar lebih banyak orang terbantu.
                        </p>

                        {/* Ucapan terima kasih */}
                        <div className="mt-3 rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-800">
                            Terima kasih atas kebaikan dan kepedulianmu. Setiap bantuan berarti sekali bagi penerima 🙏
                        </div>
                    </div>
                </section>

                {/* Grid campaign */}
                <section className="px-4 py-8 max-w-6xl mx-auto" key={campaignsKey}>
                    {campaigns.length === 0 ? (
                        <div className="text-gray-500">Belum ada campaign untuk kategori ini.</div>
                    ) : (
                        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            {campaigns.map((c) => (
                                <Link
                                    key={c.id}
                                    href={route("detail", { id: c.id })}
                                    className="bg-white border rounded-lg overflow-hidden hover:shadow transition text-black flex flex-col"
                                >
                                    <img
                                        src={c.img}
                                        alt={c.title}
                                        className="w-full h-40 object-cover"
                                        loading="lazy"
                                        onError={(e) => {
                                            // fallback sederhana kalau gambar gagal load
                                            e.currentTarget.src = "https://via.placeholder.com/640x360?text=Campaign";
                                        }}
                                    />
                                    <div className="p-4 flex-1 flex flex-col">
                                        <div className="font-semibold line-clamp-2 min-h-[3.2rem]">{c.title}</div>
                                        <div className="text-sm text-gray-600 mt-2">
                                            Target: {rupiah(c.price)}
                                        </div>
                                        <div className="text-sm text-gray-600">
                                            Terkumpul: {rupiah(c.collected)}
                                        </div>
                                        <progress
                                            className="progress progress-info w-full mt-3"
                                            value={c.progress}
                                            max="100"
                                        />
                                    </div>
                                </Link>
                            ))}
                        </div>
                    )}
                </section>
            </main>

            <FooterComponent />
        </div>
    );
}
