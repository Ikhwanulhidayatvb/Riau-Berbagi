import React from "react";

export default function DonaturComponent({ donatur }) {
    
    const formattedNominal = Number(donatur.nominal).toLocaleString("id-ID");

    const waktuYangLalu = (timestamp) => {
        if (!timestamp) return "Waktu tidak tersedia";

        const date = new Date(timestamp); // langsung parse ISO

        if (isNaN(date.getTime())) return "Waktu tidak tersedia";

        const diff = Math.floor((Date.now() - date.getTime()) / 1000);

        if (diff < 60) return "Baru saja";

        const intervals = [
            { label: "tahun", seconds: 31536000 },
            { label: "bulan", seconds: 2592000 },
            { label: "minggu", seconds: 604800 },
            { label: "hari", seconds: 86400 },
            { label: "jam", seconds: 3600 },
            { label: "menit", seconds: 60 },
        ];

        for (const { label, seconds } of intervals) {
            const count = Math.floor(diff / seconds);
            if (count > 0) return `${count} ${label} yang lalu`;
        }

        return "Baru saja";
    };

    return (
        <div className="footerRaound border mb-2 rounded-2xl p-3">
            <div className="grid grid-cols-4 items-center">
                <div className="col-span-1 flex justify-center items-center">
                    <img
                        src={
                            donatur.avatar ||
                            "https://kitabisa.com/_next/image?url=https%3A%2F%2Fassets.kitabisa.cc%2Fimages%2Ficons%2Ficon_anonymous-user.png&w=64&q=75"
                        }
                        alt={donatur.name}
                        className="w-12 h-12 rounded-full"
                    />
                </div>
                <div className="col-span-3">
                    <p className="font-semibold">{donatur.name}</p>
                    <p className="text-sm">Berdonasi sebesar Rp {formattedNominal}</p>
                    <p className="text-xs text-gray-500">{waktuYangLalu(donatur.created_at)}</p>
                </div>
            </div>
        </div>
    );
}
