import React, { memo } from "react";
import { Link, router } from "@inertiajs/react";

const idr = new Intl.NumberFormat("id-ID");

export default function HorizontalCampaign({ campaigns = [] }) {
    const safeCampaigns = Array.isArray(campaigns) ? campaigns : [];

    if (!safeCampaigns.length) {
        return (
            <section id="donasi-terbaru" className="px-4 md:px-6 my-6">
                <h2 className="text-xl font-semibold text-gray-800">
                    Donasi Terbaru
                </h2>
                <div className="p-4 text-sm text-gray-500">
                    Belum ada campaign aktif.
                </div>
            </section>
        );
    }

    return (
        <section id="donasi-terbaru" className="px-4 md:px-6 my-6">
            <div className="overflow-x-auto pb-2">
                <div className="flex gap-3 snap-x snap-mandatory">
                    {safeCampaigns.map((c) => (
                        <CampaignCard
                            key={`${c.id}-${Number(c.collected) || 0}`}
                            campaign={c}
                        />
                    ))}
                </div>
            </div>
        </section>
    );
}

const CampaignCard = memo(function CampaignCard({ campaign }) {
    const collected = Number(campaign.collected) || 0;
    const goal = Math.max(1, Number(campaign.price) || 1);
    const percentage = Math.min(
        100,
        Math.max(0, Math.round((collected / goal) * 100))
    );
    const cat = campaign.category ?? null;

    const onImgError = (e) => {
        e.currentTarget.onerror = null;
        e.currentTarget.src =
            "https://placehold.co/480x240?text=Riau+Berbagi";
    };

    return (
        <div className="snap-start flex-none w-[240px] relative">
            {/* LINK UTAMA */}
            <Link
                href={`/donasi/campaign/${campaign.id}/detail`}
                className="block bg-white text-gray-800 shadow-md rounded-xl transform transition-all duration-300 ease-in-out hover:scale-105 hover:shadow-xl"
            >
                <img
                    src={campaign.img}
                    alt={campaign.title}
                    className="w-[240px] h-[120px] object-cover rounded-t-xl"
                    loading="lazy"
                    onError={onImgError}
                />

                <div className="p-3">
                    <p className="font-semibold leading-snug line-clamp-2">
                        {campaign.title}
                    </p>

                    <p className="text-[13px] text-gray-600 mt-1">
                        Terkumpul{" "}
                        <span className="font-medium">
                            Rp {idr.format(collected)}
                        </span>
                    </p>

                    <progress
                        className="progress progress-info w-full mt-2"
                        value={percentage}
                        max="100"
                    />

                    <p className="text-[11px] mt-1 text-gray-600">
                        {percentage}% dari Rp {idr.format(goal)}
                    </p>
                </div>
            </Link>

            {/* BADGE KATEGORI — IOS SAFE */}
            {cat?.title && (
                <button
                    type="button"
                    onClick={() =>
                        router.visit(`/donasi/kategori/${cat.id}`)
                    }
                    className="absolute top-2 left-2 z-10 inline-flex items-center gap-1
                               px-2 py-1 rounded-full
                               bg-white text-gray-800
                               text-[11px] font-medium
                               shadow border border-gray-200"
                    aria-label={`Lihat kategori ${cat.title}`}
                >
                    {cat.icon && (
                        <img
                            src={cat.icon}
                            alt={cat.title}
                            className="w-4 h-4 rounded-full object-cover"
                        />
                    )}
                    <span className="truncate max-w-[120px]">
                        {cat.title}
                    </span>
                </button>
            )}
        </div>
    );
});
