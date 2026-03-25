import { Head, usePage, router, Link } from "@inertiajs/react";
import { useEffect, useRef, useMemo, useState } from "react";
import NavbarComponent from "@/Components/NavbarComponent";
import FooterComponent from "@/Components/FooterComponent";
import HeroComponent from "@/Components/HeroComponent";
import HorizontalCampaign from "@/Components/HorizontalCampaign";

export default function Homepage() {
    const { data, campaigns = [], justPaid } = usePage().props;
    const reloadingRef = useRef(false);

    // reveal-on-scroll
    const [revealInfo, setRevealInfo] = useState(false);
    const infoRef = useRef(null);

    const campaignsKey = useMemo(
        () => campaigns.map((c) => `${c.id}-${c.collected}`).join("|"),
        [campaigns]
    );

    const reloadCampaigns = () => {
        if (reloadingRef.current) return;
        reloadingRef.current = true;
        router.reload({
            only: ["campaigns"],
            preserveScroll: true,
            preserveState: false,
            onFinish: () => (reloadingRef.current = false),
        });
    };

    useEffect(() => {
        if (!campaigns.length) reloadCampaigns();
        if (justPaid) reloadCampaigns();

        const onShow = () => reloadCampaigns();
        window.addEventListener("pageshow", onShow);

        const io = new IntersectionObserver(
            (entries) => entries.forEach((e) => e.isIntersecting && setRevealInfo(true)),
            { rootMargin: "0px 0px -10% 0px", threshold: 0.1 }
        );
        if (infoRef.current) io.observe(infoRef.current);

        return () => {
            window.removeEventListener("pageshow", onShow);
            io.disconnect();
        };
    }, [justPaid]);

    const categories = [
        {
            key: "bencana",
            title: "Bencana & Kebakaran",
            desc: "Bantu pemulihan lebih cepat",
            ring: "ring-red-200/60",
            bg: "bg-red-100",
            text: "text-red-600",
            icon: (
                <path d="M12 2s4 3 4 7c0 2.21-1.79 4-4 4s-4-1.79-4-4c0-4 4-7 4-7zm0 20c-4.42 0-8-3.58-8-8 0-2.61 1.27-4.92 3.22-6.35C7.08 10.07 9.3 12 12 12s4.92-1.93 4.78-4.35C18.73 11.08 20 13.39 20 16c0 4.42-3.58 8-8 8z" />
            ),
        },
        {
            key: "pendidikan",
            title: "Pendidikan",
            desc: "Dukung masa depan mereka",
            ring: "ring-blue-200/60",
            bg: "bg-blue-100",
            text: "text-blue-600",
            icon: (
                <>
                    <path d="M6 4a2 2 0 00-2 2v13a3 3 0 013-3h13V6a2 2 0 00-2-2H6z" />
                    <path d="M7 18a1 1 0 011-1h12v2H8a1 1 0 01-1-1z" />
                </>
            ),
        },
        {
            key: "panti",
            title: "Panti Asuhan",
            desc: "Hangatkan hari-hari mereka",
            ring: "ring-emerald-200/60",
            bg: "bg-emerald-100",
            text: "text-emerald-600",
            icon: <path d="M12 3l9 7h-3v8a2 2 0 01-2 2h-3v-6H11v6H8a2 2 0 01-2-2v-8H3l9-7z" />,
        },
        {
            key: "kesehatan",
            title: "Kesehatan",
            desc: "Ringankan biaya berobat",
            ring: "ring-purple-200/60",
            bg: "bg-purple-100",
            text: "text-purple-600",
            icon: (
                <>
                    <path d="M10 2h4v4h4v4h-4v4h-4v-4H6V6h4V2z" />
                    <path d="M5 14h14v6a2 2 0 01-2 2H7a2 2 0 01-2-2v-6z" />
                </>
            ),
        },
    ];

    return (
        // overflow-x-clip mencegah scroll horizontal
        <div className="flex flex-col min-h-screen bg-gray-50 overflow-x-clip">
            <Head title="Home" />
            <NavbarComponent />

            <main className="flex-grow">
                {/* HERO */}
                <div className="flex justify-center py-6 md:py-10 px-4">
                    <HeroComponent data={data} />
                </div>

                {/* Ajakan Donasi – full width background, konten center */}
                <section ref={infoRef} className="w-full">
                    <div
                        className={[
                            "bg-gradient-to-br from-white to-emerald-50/60 border-y border-emerald-100 shadow-xl",
                            "transition-all duration-700",
                            revealInfo ? "opacity-100 translate-y-0" : "opacity-0 translate-y-3",
                        ].join(" ")}
                    >
                        <div className="mx-auto max-w-6xl px-4 md:px-10 py-6 md:py-10">
                            <div className="grid md:grid-cols-[1.25fr_1fr] gap-8 items-center">
                                {/* Teks persuasif */}
                                <div>
                                    <h2 className="text-2xl md:text-3xl font-extrabold text-gray-900 leading-snug">
                                        Ayo berbagi hari ini kebaikan kecilmu bisa jadi harapan besar bagi mereka yang membutuhkan.
                                    </h2>
                                    <p className="mt-3 text-gray-700 leading-relaxed">
                                        Di luar sana, ada keluarga yang menunda makan agar anaknya tetap sekolah, lansia yang menahan sakit
                                        karena obat tak terbeli, korban bencana yang malam ini masih mencari selimut hangat.{" "}
                                        <span className="font-semibold">Kesusahan mereka nyata</span>, sering terjadi diam diam tanpa
                                        sorotan kamera.
                                        <br />
                                        <br />
                                        Setiap rupiah yang kamu salurkan bisa jadi napas lega bagi mereka yang membutuhkan, membantu pengobatan, meringankan biaya korban bencana,
                                        memenuhi kebutuhan panti asuhan, hingga menyokong pendidikan anak anak yang penuh mimpi. Mulai dari
                                        <span className="font-semibold"> Rp 1.000</span>, kamu ikut mengubah cerita seseorang dari “bertahan”
                                        menjadi “berdaya”. Bersama <span className="font-semibold">Riau Berbagi</span>, donasi jadi mudah,
                                        transparan, dan tepat sasaran. Lengkap dengan update penyaluran agar kamu tahu persis ke mana
                                        kebaikanmu pergi.
                                    </p>

                                    <div className="mt-5 flex flex-wrap gap-3">
                                        <Link
                                            href={route("donations")}
                                            className="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-semibold shadow-lg transition-transform hover:-translate-y-0.5"
                                            aria-label="Donasi sekarang"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.198 3 12.93 3 10.5 3 8.015 5.014 6 7.5 6c1.338 0 2.63.52 3.572 1.462L12 8.39l.928-.927A5.04 5.04 0 0116.5 6C18.986 6 21 8.015 21 10.5c0 2.43-1.688 4.699-3.989 6.997a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.218l-.022.012-.007.003a.75.75 0 01-.66 0z" />
                                            </svg>
                                            Donasi Sekarang
                                        </Link>

                                        <a
                                            href="#donasi-terbaru"
                                            className="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white text-emerald-700 font-semibold border border-emerald-200 hover:border-emerald-300 shadow-sm transition hover:-translate-y-0.5"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M13.5 4.5a.75.75 0 011.5 0v11.69l3.72-3.72a.75.75 0 111.06 1.06l-5 5a.75.75 0 01-1.06 0l-5-5a.75.75 0 111.06-1.06l3.72 3.72V4.5z" />
                                            </svg>
                                            Lihat Donasi Terbaru
                                        </a>
                                    </div>
                                </div>

                                {/* Kartu kategori */}
                                <ul className="grid grid-cols-2 gap-4">
                                    {categories.map((c, i) => (
                                        <li
                                            key={c.key}
                                            className={[
                                                "bg-white/70 backdrop-blur rounded-2xl p-4 border shadow-sm",
                                                "hover:shadow-md hover:-translate-y-0.5 transition-all",
                                                "ring-1", c.ring,
                                                "opacity-0 translate-y-3",
                                                revealInfo ? "animate-[fadeUp_600ms_ease_forwards]" : "",
                                            ].join(" ")}
                                            style={{ animationDelay: `${150 * i}ms` }}
                                        >
                                            <div className="flex items-center gap-3">
                                                <div className={["p-3 rounded-full", c.bg, c.text].join(" ")}>
                                                    <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                                        {c.icon}
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p className="font-semibold text-gray-900">{c.title}</p>
                                                    <p className="text-xs text-gray-500">{c.desc}</p>
                                                </div>
                                            </div>
                                        </li>
                                    ))}
                                </ul>
                            </div>

                            {/* garis pemisah */}
                            <div className="mx-auto max-w-6xl px-4 md:px-10">
                                <div className="mt-8 h-px bg-gradient-to-r from-transparent via-emerald-200 to-transparent" />
                            </div>
                        </div>
                    </div>
                </section>

                {/* Donasi Terbaru */}
                <section id="donasi-terbaru" className="max-w-6xl mx-auto px-4 mt-8 scroll-mt-24">
                    <div className="flex items-end justify-between">
                        <div>
                            <h3 className="text-xl md:text-2xl font-bold text-gray-900 tracking-tight">Donasi Terbaru</h3>
                            <p className="text-gray-600 text-sm mt-1">Yuk intip campaign yang lagi berjalan sekarang.</p>
                        </div>
                        <Link
                            href={route("donations")}
                            className="hidden md:inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-white border text-gray-700 hover:bg-gray-50 shadow-sm"
                        >
                            Jelajahi Kategori
                            <svg xmlns="http://www.w3.org/2000/svg" className="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" />
                            </svg>
                        </Link>
                    </div>
                </section>

                {/* List horizontal */}
                <div className="mt-3" key={campaignsKey}>
                    <HorizontalCampaign campaigns={campaigns} />
                </div>
            </main>

            <FooterComponent />

            {/* keyframes kecil */}
            <style>{`
        @keyframes fadeUp {
          from { opacity: 0; transform: translateY(12px); }
          to   { opacity: 1; transform: translateY(0); }
        }
      `}</style>
        </div>
    );
}
