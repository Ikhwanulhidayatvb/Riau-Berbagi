import React, { useEffect, useMemo } from "react";
import { Head, Link, usePage, router } from "@inertiajs/react";
import BottomDonasi from "@/Components/BottomDonasi";
import DonaturComponent from "@/Components/DonaturComponent";
import MessageDon from "@/Components/MessageDon";
import NavbarComponent from "@/Components/NavbarComponent";

export default function DetailCampaign() {
    const { props } = usePage();
    const { campaign, donaturs = [], messDonaturs = [], justPaid } = props;

    // reload ringan setelah pembayaran
    useEffect(() => {
        if (justPaid) {
            router.reload({
                only: ["campaign", "donaturs", "messDonaturs"],
                preserveScroll: true,
                preserveState: false,
            });
        }
    }, [justPaid]);

    const formattedPrice = useMemo(
        () => Number(campaign.price).toLocaleString("id-ID"),
        [campaign.price]
    );
    const formattedCollected = useMemo(
        () => Number(campaign.collected).toLocaleString("id-ID"),
        [campaign.collected]
    );

    const presentase = useMemo(() => {
        const price = Number(campaign.price) || 0;
        const coll = Number(campaign.collected) || 0;
        return price > 0 ? Math.min(100, Math.round((coll / price) * 100)) : 0;
    }, [campaign.price, campaign.collected]);

    const formattedTime = useMemo(() => {
        if (!campaign.time) return null;
        const date = new Date(campaign.time);
        return date.toLocaleString("id-ID", {
            day: "2-digit",
            month: "long",
            year: "numeric",
            hour: "2-digit",
            minute: "2-digit",
        });
    }, [campaign.time]);

    const mapsUrl = useMemo(() => {
        if (campaign?.maps_link) return campaign.maps_link;
        if (campaign?.maps_url) return campaign.maps_url;
        if (campaign?.address)
            return (
                "https://www.google.com/maps/search/?api=1&query=" +
                encodeURIComponent(campaign.address)
            );
        return "";
    }, [campaign?.maps_link, campaign?.maps_url, campaign?.address]);

    // urutkan donatur dari terbaru ke lama
    const sortedDonaturs = useMemo(() => {
        return [...donaturs].sort(
            (a, b) => new Date(b.created_at) - new Date(a.created_at)
        );
    }, [donaturs]);

    return (
        <section className="min-h-screen w-full bg-gray-100">
            <NavbarComponent />
            <Head title="Detail Campaign" />

            {/* Gambar Campaign */}
            <div className="max-w-5xl w-full mx-auto px-4 pt-4">
                <img
                    src={campaign.img}
                    className="w-full h-[200px] md:h-[300px] object-cover object-center rounded"
                    alt={campaign.title}
                />
            </div>

            {/* Konten */}
            <div className="px-4 py-6 bg-white text-black max-w-5xl w-full mx-auto rounded shadow">
                <h1 className="text-2xl font-bold mb-2">{campaign.title}</h1>
                {formattedTime && (
                    <p className="text-sm text-gray-600 mb-2">
                        Berakhir pada: <span className="font-semibold">{formattedTime}</span>
                    </p>
                )}

                <p className="text-lg font-semibold text-green-700">Target: Rp {formattedPrice}</p>
                <p className="text-sm mb-2">Sudah terkumpul: Rp {formattedCollected}</p>

                <progress className="progress progress-info w-full mb-4" value={presentase} max="100" />

                <div className="grid grid-cols-2 gap-3 mb-6">
                    <button className="btn btn-primary">
                        <div className="flex flex-col items-center">
                            <i className="bi bi-suit-heart-fill"></i>
                            <p>{donaturs.length}</p>
                            <p>Donasi</p>
                        </div>
                    </button>

                    <Link href={`/rincian/${campaign.id}`} className="btn btn-primary">
                        <div className="flex flex-col items-center">
                            <i className="bi bi-cash-coin"></i>
                            <p>Rincian Dana</p>
                        </div>
                    </Link>
                </div>

                {/* Donasi Langsung (Offline) */}
                {(campaign.address || mapsUrl) && (
                    <div className="mb-6 p-4 rounded bg-blue-50 border border-blue-100">
                        <h2 className="text-lg font-semibold mb-2">
                            Jika ingin donasi berupa barang dan pangan, silakan datang langsung ke lokasi:
                        </h2>

                        {campaign.address && <p className="mb-3 whitespace-pre-wrap">{campaign.address}</p>}

                        <div className="flex flex-wrap gap-2">
                            {mapsUrl && (
                                <a
                                    href={mapsUrl}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="btn btn-sm btn-primary"
                                >
                                    Buka di Google Maps
                                </a>
                            )}

                            {campaign.address && (
                                <button
                                    type="button"
                                    className="btn btn-sm"
                                    onClick={() =>
                                        navigator.clipboard
                                            ?.writeText(campaign.address)
                                            .then(() => alert("Alamat disalin"))
                                            .catch(() => { })
                                    }
                                    title="Salin alamat ke clipboard"
                                >
                                    Salin Alamat
                                </button>
                            )}
                        </div>
                    </div>
                )}

                {/* Kisah Penggalang Dana */}
                <div className="mb-6">
                    <h2 className="text-xl font-semibold mb-2">Kisah Penggalang Dana</h2>
                    <div
                        className="campaign-description text-justify"
                        dangerouslySetInnerHTML={{ __html: campaign.description }}
                    />
                </div>

                {/* Daftar Donatur */}
                <div className="mb-6">
                    <h2 className="text-xl font-semibold mb-2">Para Donatur</h2>
                    {sortedDonaturs.slice(0, 10).map((d) => (
                        <DonaturComponent donatur={d} key={d.id} />
                    ))}
                </div>

                {/* Pesan / Doa */}
                <div className="mb-6">
                    <h2 className="text-xl font-semibold mb-2">Do'a dan pesan</h2>
                    {messDonaturs.map((m) => (
                        <MessageDon message={m} key={m.id} />
                    ))}
                </div>

                <div className="h-24" />
            </div>

            <BottomDonasi campaign={campaign} />
        </section>
    );
}